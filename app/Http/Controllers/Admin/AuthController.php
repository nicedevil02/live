<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    protected const OTP_MAX_ATTEMPTS = 5;
    protected const OTP_LOCK_SECONDS = 300;

    public static function normalizeOtpDigits(?string $value): string
    {
        if (!$value) {
            return '';
        }
        $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $converted = str_replace($fa, $en, trim($value));
        return preg_replace('/[^\d]/', '', $converted);
    }

    protected function otpAttemptCacheKey(string $phone): string
    {
        return 'otp_attempts_' . md5($phone);
    }

    protected function isOtpLocked(string $phone): bool
    {
        return (int) \Illuminate\Support\Facades\Cache::get($this->otpAttemptCacheKey($phone), 0) >= self::OTP_MAX_ATTEMPTS;
    }

    protected function hitOtpAttemptFailure(string $phone): bool
    {
        $key = $this->otpAttemptCacheKey($phone);
        \Illuminate\Support\Facades\Cache::add($key, 0, now()->addSeconds(self::OTP_LOCK_SECONDS));
        $attempts = \Illuminate\Support\Facades\Cache::increment($key);
        if ($attempts === false) {
            $attempts = (int) \Illuminate\Support\Facades\Cache::get($key, 0) + 1;
            \Illuminate\Support\Facades\Cache::put($key, $attempts, now()->addSeconds(self::OTP_LOCK_SECONDS));
        }

        if ((int) $attempts >= self::OTP_MAX_ATTEMPTS) {
            if (\Illuminate\Support\Facades\Schema::hasTable('otp_verifications')) {
                DB::table('otp_verifications')->where('phone', $phone)->delete();
            }
            return true;
        }

        return false;
    }

    protected function clearOtpAttempts(string $phone): void
    {
        \Illuminate\Support\Facades\Cache::forget($this->otpAttemptCacheKey($phone));
    }

    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        $initialTab = request('tab') === 'register' ? 'register' : 'login';
        return response()
            ->view('admin.auth', compact('initialTab'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function login(Request $request)
    {
        $input = $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginValue = trim($input['email']);
        $password   = $input['password'];

        // ۱. بررسی آیا ورودی شماره موبایل است؟
        $normalizedPhone = SmsService::normalizeMobile($loginValue);
        $isPhone = preg_match('/^09[0-9]{9}$/', $normalizedPhone);
        $isEmail = filter_var($loginValue, FILTER_VALIDATE_EMAIL);

        $user = null;
        if ($isPhone) {
            $user = \App\Models\User::where('phone', $normalizedPhone)->first();
        } elseif ($isEmail) {
            $user = \App\Models\User::where('email', $loginValue)->first();
        } else {
            $user = \App\Models\User::where('username', $loginValue)->first();
        }

        // جستجوی تکمیلی در صورت عدم تطابق دقیق
        if (!$user) {
            $user = \App\Models\User::where('username', $loginValue)
                ->orWhere('email', $loginValue)
                ->orWhere('phone', $loginValue)
                ->first();
        }

        if ($user && Hash::check($password, $user->password)) {
            if (!$user->isAdmin()) {
                return back()->withInput($request->only('email'))->withErrors(['email' => 'این حساب کاربری دسترسی به پنل مدیریت ندارد.']);
            }

            // بررسی تایید بودن اکانت
            if (!$user->is_approved && !$user->is_super_admin) {
                return back()->withInput($request->only('email'))->withErrors(['email' => 'حساب کاربری شما در انتظار تأیید است. جهت فعال‌سازی فوری با پشتیبانی فنی طلالایو تماس بگیرید: ۰۹۰۰۱۱۱۴۰۲۵']);
            }

            $remember = $request->has('remember') ? $request->boolean('remember') : true;
            Auth::login($user, $remember);
            $request->session()->regenerate();

            // اگر اشتراک منقضی شده باشد، مستقیم به صفحه تمدید هدایت شود تا امکان خرید آنلاین فراهم باشد
            if ($user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin) {
                return redirect()->route('admin.subscription.index')
                    ->with('error', 'اعتبار اشتراک حساب کاربری شما به پایان رسیده است. لطفاً جهت فعال‌سازی مجدد، بسته اشتراک خود را تمدید نمایید.');
            }

            if ($this->handlePendingPairing($user)) {
                return redirect()->route('admin.dashboard')->with('success_pair', 'ورود با موفقیت انجام شد و تلویزیون مغازه شما با موفقیت متصل گردید! 🎉');
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => 'اطلاعات ورود (شماره موبایل، نام کاربری یا رمز عبور) اشتباه است.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    /**
     * ارسال کد تأیید ۵ رقمی پیامکی برای ورود سریع طلافروش به پنل
     */
    public function sendLoginOtp(Request $request, SmsService $smsService)
    {
        $inputPhone = $request->input('phone');
        if (!$inputPhone) {
            return response()->json(['success' => false, 'message' => 'لطفاً شماره موبایل خود را وارد نمایید.'], 422);
        }

        $phone = SmsService::normalizeMobile($inputPhone);
        if (!preg_match('/^09[0-9]{9}$/', $phone)) {
            return response()->json(['success' => false, 'message' => 'شماره موبایل نامعتبر است. فرمت صحیح: ۰۹xxxxxxxxx'], 422);
        }

        // بررسی وجود کاربر با این شماره
        $user = \App\Models\User::where('phone', $phone)->first();
        if (!$user) {
            return response()->json([
                'success'        => false,
                'message'        => 'این شماره موبایل در سامانه ثبت نشده است. لطفاً ابتدا از بخش ثبت‌نام، حساب گالری خود را بسازید.',
                'not_registered' => true
            ], 404);
        }

        if (!$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'این حساب کاربری دسترسی به پنل مدیریت ندارد.'], 403);
        }

        if (!$user->is_approved && !$user->is_super_admin) {
            return response()->json(['success' => false, 'message' => 'حساب شما در انتظار تأیید است. جهت فعال‌سازی فوری با پشتیبانی فنی طلالایو تماس بگیرید: ۰۹۰۰۱۱۱۴۰۲۵'], 403);
        }

        // ایجاد جدول otp_verifications در صورت عدم اجرا
        if (!\Illuminate\Support\Facades\Schema::hasTable('otp_verifications')) {
            \Illuminate\Support\Facades\Schema::create('otp_verifications', function ($table) {
                $table->id();
                $table->string('phone', 20)->index();
                $table->string('code', 10);
                $table->timestamp('expires_at')->index();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }

        if ($this->isOtpLocked($phone)) {
            return response()->json(['success' => false, 'message' => 'به دلیل تلاش‌های ناموفق متعدد، دریافت کد جدید به مدت ۵ دقیقه مسدود شده است.'], 429);
        }

        // محدودیت ۶۰ ثانیه‌ای
        $recentOtp = DB::table('otp_verifications')
            ->where('phone', $phone)
            ->where('created_at', '>', now()->subSeconds(60))
            ->first();

        if ($recentOtp) {
            $secondsLeft = 60 - now()->diffInSeconds(\Illuminate\Support\Carbon::parse($recentOtp->created_at));
            return response()->json(['success' => false, 'message' => "لطفاً {$secondsLeft} ثانیه دیگر مجدداً تلاش نمایید."], 429);
        }

        $channel = $request->input('channel') === 'call' ? 'call' : 'sms';
        $code = (string) random_int(10000, 99999);

        $otpRowId = DB::table('otp_verifications')->insertGetId([
            'phone'      => $phone,
            'code'       => $code,
            'expires_at' => now()->addMinutes(3),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $smsResult = $smsService->sendOtp($phone, $code, $channel);

        if (empty($smsResult['success'])) {
            DB::table('otp_verifications')->where('id', $otpRowId)->delete();
            $msg = $smsResult['message'] ?? 'خطا در ارسال کد تأیید از طریق درگاه.';
            \Log::warning("Login OTP ({$channel}) failed for {$phone}: " . $msg);
            return response()->json(['success' => false, 'message' => $msg], 400);
        }

        $usedChannel = $smsResult['channel'] ?? $channel;
        $successMessage = $smsResult['message'] ?? ($usedChannel === 'call'
            ? 'درخواست تماس صوتی ثبت شد؛ هم‌اکنون کد ۵ رقمی بازیابی به شماره شما اعلام می‌شود.'
            : 'کد تأیید ۵ رقمی بازیابی رمز عبور با موفقیت به موبایل شما پیامک شد.');

        return response()->json([
            'success' => true,
            'channel' => $usedChannel,
            'message' => $successMessage,
            'ttl'     => 120,
        ]);
    }

    /**
     * بازیابی و تنظیم رمز عبور جدید از طریق کد پیامکی OTP و ورود به پنل
     */
    public function loginWithOtp(Request $request)
    {
        $inputPhone = $request->input('phone');
        $code = self::normalizeOtpDigits($request->input('otp', ''));
        $newPassword = $request->input('password');

        $phone = SmsService::normalizeMobile((string) $inputPhone);
        $request->merge([
            'phone' => $phone,
            'otp'   => $code,
        ]);

        $request->validate([
            'phone'    => ['required', 'string'],
            'otp'      => ['required', 'string', 'size:5'],
            'password' => ['required', 'string', 'min:4'],
        ], [
            'phone.required'    => 'شماره موبایل الزامی است.',
            'otp.required'      => 'کد تأیید پیامک‌شده را وارد نمایید.',
            'otp.size'          => 'کد تأیید باید ۵ رقم باشد.',
            'password.required' => 'وارد کردن رمز عبور جدید الزامی است.',
            'password.min'      => 'رمز عبور جدید باید حداقل ۴ رقم یا کاراکتر باشد.',
        ]);

        $user = \App\Models\User::where('phone', $phone)->first();
        if (!$user) {
            return back()->withInput()->withErrors(['phone' => 'حساب کاربری با این شماره موبایل یافت نشد.']);
        }

        if (!$user->isAdmin()) {
            return back()->withErrors(['phone' => 'این حساب کاربری دسترسی به پنل مدیریت ندارد.']);
        }

        if (!$user->is_approved && !$user->is_super_admin) {
            return back()->withErrors(['phone' => 'حساب کاربری شما در انتظار تأیید است. تماس با پشتیبانی فنی طلالایو: ۰۹۰۰۱۱۱۴۰۲۵']);
        }

        if ($this->isOtpLocked($phone)) {
            $lockMsg = 'تعداد تلاش‌های ناموفق بیش از حد مجاز است. لطفاً ۵ دقیقه دیگر مجدداً کد جدید دریافت نمایید.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $lockMsg], 429);
            }
            return back()->withInput()->withErrors(['otp' => $lockMsg]);
        }

        // بررسی کد پیامکی
        $validOtp = DB::table('otp_verifications')
            ->where('phone', $phone)
            ->where('code', $code)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$validOtp) {
            if ($this->hitOtpAttemptFailure($phone)) {
                $lockMsg = 'تعداد تلاش‌های ناموفق بیش از حد مجاز است و کد تأیید باطل شد. لطفاً ۵ دقیقه دیگر مجدداً تلاش نمایید.';
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $lockMsg], 429);
                }
                return back()->withInput()->withErrors(['otp' => $lockMsg]);
            }
            return back()->withInput()->withErrors(['otp' => 'کد تأیید پیامک‌شده اشتباه است یا زمان آن منقضی شده است.']);
        }

        $this->clearOtpAttempts($phone);

        // تغییر رمز عبور کاربر به رمز عبور جدید
        $user->password = Hash::make($newPassword);
        $user->save();

        // ثبت لاگ امنیتی
        \App\Models\AuditLog::create([
            'id'          => 'log-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => $user->name ?? $user->phone ?? 'کاربر',
            'action'      => 'reset_password_via_otp',
            'entity_type' => 'user',
            'entity_id'   => (string) $user->id,
            'payload'     => ['ip' => $request->ip()],
            'created_at'  => now(),
        ]);

        // حذف کدهای مصرف‌شده
        DB::table('otp_verifications')->where('phone', $phone)->delete();

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin) {
            return redirect()->route('admin.subscription.index')
                ->with('error', 'رمز عبور جدید ثبت شد. اعتبار اشتراک شما به پایان رسیده است؛ برای فعال‌سازی مجدد اشتراک را تمدید نمایید.');
        }

        if ($this->handlePendingPairing($user)) {
            return redirect()->route('admin.dashboard')->with('success_pair', 'ورود با موفقیت انجام شد و تلویزیون مغازه شما با موفقیت متصل گردید! 🎉');
        }

        return redirect()->intended(route('admin.dashboard'))->with('success', 'رمز عبور جدید شما با موفقیت ثبت شد و وارد پنل شدید.');
    }

    /**
     * نمایش فرم تنظیمات امنیتی
     */
    public function editSecurity()
    {
        return view('admin.security.index');
    }

    /**
     * به‌روزرسانی نام کاربری و رمز عبور ادمین
     */
    public function updateSecurity(Request $request)
    {
        $validated = $request->validate([
            'currentPassword' => 'required|string',
            'newUsername'     => 'nullable|string|min:3',
            'newPassword'     => 'nullable|string|min:4|confirmed',
        ]);

        $user = auth()->user();

        // بررسی رمز عبور فعلی
        if (!\Hash::check($validated['currentPassword'], $user->password)) {
            return response()->json(['message' => 'رمز عبور فعلی اشتباه است.'], 401);
        }

        // تغییر نام کاربری واقعی و شناسه تابلوی کاربر
        if (!empty($validated['newUsername'])) {
            $newUsername = strtolower(trim($validated['newUsername']));
            if (!preg_match('/^[a-z0-9_-]{3,30}$/', $newUsername)) {
                return response()->json(['message' => 'نام کاربری باید بین ۳ تا ۳۰ کاراکتر و فقط شامل حروف انگلیسی، اعداد، - و _ باشد.'], 422);
            }
            $exists = \App\Models\User::where('username', $newUsername)->where('id', '!=', $user->id)->exists();
            if ($exists) {
                return response()->json(['message' => 'این نام کاربری قبلاً توسط طلافروشی دیگری ثبت شده است.'], 422);
            }
            $user->username = $newUsername;
            $user->name = $newUsername;
        }

        // تغییر رمز عبور
        if (!empty($validated['newPassword'])) {
            $user->password = \Hash::make($validated['newPassword']);
        }

        $user->save();

        // لاگ
        \App\Models\AuditLog::create([
            'id'          => 'log-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => $user->name ?? 'admin',
            'action'      => 'update',
            'entity_type' => 'security_settings',
            'entity_id'   => (string) $user->id,
            'payload'     => ['ip' => $request->ip()],
            'created_at'  => now(),
        ]);

        return response()->json(['message' => 'اطلاعات با موفقیت ذخیره شد.']);
    }

    /**
     * نمایش فرم ثبت نام
     */
    public function showRegisterForm()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        $initialTab = request('tab') === 'login' ? 'login' : 'register';
        return response()
            ->view('admin.auth', compact('initialTab'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    /**
     * ارسال کد تأیید ۵ رقمی پیامکی به شماره موبایل طلافروش
     */
    public function sendRegisterOtp(Request $request, SmsService $smsService)
    {
        $inputPhone = $request->input('phone');
        if (!$inputPhone) {
            return response()->json(['success' => false, 'message' => 'لطفاً شماره موبایل را وارد نمایید.'], 422);
        }

        $phone = SmsService::normalizeMobile($inputPhone);
        if (!preg_match('/^09[0-9]{9}$/', $phone)) {
            return response()->json(['success' => false, 'message' => 'شماره موبایل نامعتبر است. فرمت صحیح: ۰۹xxxxxxxxx'], 422);
        }

        // بررسی یکتایی شماره
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'phone')) {
            if (\App\Models\User::where('phone', $phone)->exists()) {
                return response()->json([
                    'success'            => false,
                    'already_registered' => true,
                    'phone'              => $phone,
                    'message'            => 'این شماره موبایل قبلاً در سامانه ثبت شده است. لطفاً وارد پنل شوید.',
                ], 422);
            }
        }

        // ایجاد خودکار جدول کدهای تایید در صورت اجرا نشدن مایگریشن
        if (!\Illuminate\Support\Facades\Schema::hasTable('otp_verifications')) {
            \Illuminate\Support\Facades\Schema::create('otp_verifications', function ($table) {
                $table->id();
                $table->string('phone', 20)->index();
                $table->string('code', 10);
                $table->timestamp('expires_at')->index();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }

        if ($this->isOtpLocked($phone)) {
            return response()->json(['success' => false, 'message' => 'به دلیل تلاش‌های ناموفق متعدد، دریافت کد جدید به مدت ۵ دقیقه مسدود شده است.'], 429);
        }

        // محدودیت ارسال مجدد: ۶۰ ثانیه
        $recentOtp = DB::table('otp_verifications')
            ->where('phone', $phone)
            ->where('created_at', '>', now()->subSeconds(60))
            ->first();

        if ($recentOtp) {
            $secondsLeft = 60 - now()->diffInSeconds(\Illuminate\Support\Carbon::parse($recentOtp->created_at));
            return response()->json(['success' => false, 'message' => "لطفاً {$secondsLeft} ثانیه دیگر مجدداً تلاش نمایید."], 429);
        }

        $channel = $request->input('channel') === 'call' ? 'call' : 'sms';
        $code = (string) random_int(10000, 99999);

        $otpRowId = DB::table('otp_verifications')->insertGetId([
            'phone'      => $phone,
            'code'       => $code,
            'expires_at' => now()->addMinutes(3),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $smsResult = $smsService->sendOtp($phone, $code, $channel);

        if (empty($smsResult['success'])) {
            DB::table('otp_verifications')->where('id', $otpRowId)->delete();
            $msg = $smsResult['message'] ?? 'خطا در ارسال کد تأیید از طریق درگاه.';
            \Log::warning("Register OTP ({$channel}) failed for {$phone}: " . $msg);

            return response()->json([
                'success' => false,
                'message' => $msg,
            ], 400);
        }

        $usedChannel = $smsResult['channel'] ?? $channel;
        $successMessage = $smsResult['message'] ?? ($usedChannel === 'call'
            ? 'درخواست تماس صوتی ثبت شد؛ هم‌اکنون کد ۵ رقمی به شماره شما اعلام می‌شود.'
            : 'کد تأیید ۵ رقمی به شماره شما پیامک شد.');

        return response()->json([
            'success' => true,
            'channel' => $usedChannel,
            'message' => $successMessage,
            'ttl'     => 120,
        ]);
    }

    /**
     * اعتبارسنجی کد ۵ رقمی در گام اول ثبت‌نام دو مرحله‌ای (بدون مصرف نهایی تا زمان ثبت گالری)
     */
    public function verifyRegisterOtp(Request $request)
    {
        $phone = SmsService::normalizeMobile((string) $request->input('phone', ''));
        $code  = self::normalizeOtpDigits($request->input('otp', ''));

        if (!preg_match('/^09[0-9]{9}$/', $phone)) {
            return response()->json([
                'success' => false,
                'message' => 'شماره موبایل نامعتبر است.',
            ], 422);
        }

        if (strlen($code) !== 5) {
            return response()->json([
                'success' => false,
                'message' => 'کد تأیید باید ۵ رقم باشد.',
            ], 422);
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'phone')) {
            if (\App\Models\User::where('phone', $phone)->exists()) {
                return response()->json([
                    'success'            => false,
                    'already_registered' => true,
                    'phone'              => $phone,
                    'message'            => 'این شماره موبایل قبلاً در سامانه ثبت شده است. لطفاً وارد پنل شوید.',
                ], 422);
            }
        }

        if (!\Illuminate\Support\Facades\Schema::hasTable('otp_verifications')) {
            return response()->json([
                'success' => false,
                'message' => 'کد تأیید یافت نشد. لطفاً مجدداً درخواست کد دهید.',
            ], 422);
        }

        if ($this->isOtpLocked($phone)) {
            return response()->json([
                'success' => false,
                'message' => 'تعداد تلاش‌های ناموفق بیش از حد مجاز است. لطفاً ۵ دقیقه دیگر مجدداً کد جدید دریافت نمایید.',
            ], 429);
        }

        $validOtp = DB::table('otp_verifications')
            ->where('phone', $phone)
            ->where('code', $code)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$validOtp) {
            if ($this->hitOtpAttemptFailure($phone)) {
                return response()->json([
                    'success' => false,
                    'message' => 'تعداد تلاش‌های ناموفق بیش از حد مجاز است و کد تأیید باطل شد. لطفاً ۵ دقیقه دیگر مجدداً تلاش نمایید.',
                ], 429);
            }
            return response()->json([
                'success' => false,
                'message' => 'کد تأیید واردشده اشتباه است یا زمان آن منقضی شده است.',
            ], 422);
        }

        $this->clearOtpAttempts($phone);

        // تمدید فرصت تکمیل گام دوم (نام گالری، شهر و رمز عبور) به مدت ۱۵ دقیقه
        DB::table('otp_verifications')
            ->where('id', $validOtp->id)
            ->update([
                'expires_at' => now()->addMinutes(15),
                'updated_at' => now(),
            ]);

        session(['verified_register_phone' => $phone]);

        return response()->json([
            'success' => true,
            'phone'   => $phone,
            'message' => 'شماره موبایل شما با موفقیت تأیید شد.',
        ]);
    }

    /**
     * تولید خودکار شناسه انگلیسی یکتا برای آدرس تلویزیون از روی نام مغازه یا شماره موبایل
     */
    public static function generateUniqueSlug(string $shopName, string $phone): string
    {
        $map = [
            'آ' => 'a', 'ا' => 'a', 'ب' => 'b', 'پ' => 'p', 'ت' => 't', 'ث' => 's', 'ج' => 'j', 'چ' => 'ch', 'ح' => 'h', 'خ' => 'kh',
            'د' => 'd', 'ذ' => 'z', 'ر' => 'r', 'ز' => 'z', 'ژ' => 'zh', 'س' => 's', 'ش' => 'sh', 'ص' => 's', 'ض' => 'z', 'ط' => 't',
            'ظ' => 'z', 'ع' => 'a', 'غ' => 'gh', 'ف' => 'f', 'ق' => 'gh', 'ک' => 'k', 'گ' => 'g', 'ل' => 'l', 'م' => 'm', 'ن' => 'n',
            'و' => 'u', 'ه' => 'h', 'ی' => 'y', 'ي' => 'y', 'ك' => 'k', 'ئ' => 'y', 'ء' => '', 'أ' => 'a', 'إ' => 'e', 'ؤ' => 'o',
            'ة' => 'h', ' ' => '-', '‌' => '-'
        ];

        $chars = preg_split('//u', mb_strtolower(trim($shopName), 'UTF-8'), -1, PREG_SPLIT_NO_EMPTY);
        $transliterated = '';
        foreach ($chars as $ch) {
            if (isset($map[$ch])) {
                $transliterated .= $map[$ch];
            } elseif (preg_match('/[a-z0-9\-]/', $ch)) {
                $transliterated .= $ch;
            }
        }

        $slug = preg_replace('/-+/', '-', $transliterated);
        $slug = trim($slug, '-');

        if (strlen($slug) < 3) {
            $lastDigits = substr(preg_replace('/[^\d]/', '', $phone), -4);
            $slug = 'gold-' . ($lastDigits ?: random_int(1000, 9999));
        }

        if (strlen($slug) > 25) {
            $slug = substr($slug, 0, 25);
            $slug = rtrim($slug, '-');
        }

        // بررسی یکتایی در جدول users
        $originalSlug = $slug;
        $counter = 2;
        while (\App\Models\User::where('username', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * ثبت نام طلافروشی جدید با شماره موبایل و فعال‌سازی فوری تست ۱۴ روزه
     */
    public function register(Request $request, SmsService $smsService)
    {
        $normalizedPhone = SmsService::normalizeMobile($request->input('phone', ''));
        $shopName = trim($request->input('name', ''));
        $inputSlug = trim($request->input('slug') ?: $request->input('username', ''));

        // اگر اسلاگ دستی وارد نشده باشد، خودکار و بدون نیاز به تفکر طلافروش ساخته می‌شود
        if (empty($inputSlug)) {
            $slug = self::generateUniqueSlug($shopName, $normalizedPhone);
        } else {
            $slug = strtolower(preg_replace('/[^a-z0-9_-]/', '', $inputSlug));
            if (strlen($slug) < 3) {
                $slug = self::generateUniqueSlug($shopName, $normalizedPhone);
            }
        }

        // رمز عبور: در صورت خالی بودن، رمز پیش‌فرض ۴ رقمی تولید می‌شود
        $password = $request->input('password');
        if (empty($password)) {
            $password = substr($normalizedPhone, -4) ?: '1234';
        }

        $normalizedOtp = self::normalizeOtpDigits($request->input('otp', ''));

        $request->merge([
            'phone'    => $normalizedPhone,
            'otp'      => $normalizedOtp,
            'username' => $slug,
            'password' => $password,
        ]);

        // ایجاد خودکار ستون‌های شماره و شهر در صورت اجرا نشدن مایگریشن
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'phone')) {
            \Illuminate\Support\Facades\Schema::table('users', function ($table) {
                $table->string('phone', 20)->nullable()->unique()->after('email');
                $table->timestamp('phone_verified_at')->nullable()->after('phone');
            });
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'city_slug')) {
            \Illuminate\Support\Facades\Schema::table('users', function ($table) {
                $table->string('city_slug', 50)->nullable()->after('display_token');
                $table->string('city_name', 100)->nullable()->after('city_slug');
            });
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'city'     => 'nullable|string|max:50',
            'phone'    => ['required', 'string', 'regex:/^09[0-9]{9}$/', 'unique:users,phone'],
            'otp'      => 'required|string|size:5',
            'password' => 'nullable|string|min:4',
            'email'    => 'nullable|string|email|max:255|unique:users,email',
        ], [
            'name.required' => 'نام گالری / طلافروشی الزامی است.',
            'phone.regex'   => 'فرمت شماره موبایل نامعتبر است (مثال: 09001114025).',
            'phone.unique'  => 'این شماره موبایل قبلاً در سامانه ثبت شده است. لطفاً وارد شوید.',
            'otp.required'  => 'کد تأیید ۵ رقمی پیامک‌شده را وارد کنید.',
            'otp.size'      => 'کد تأیید باید ۵ رقم باشد.',
            'password.min'  => 'رمز عبور باید حداقل ۴ کاراکتر باشد.',
        ]);

        if ($this->isOtpLocked($validated['phone'])) {
            $lockMsg = 'تعداد تلاش‌های ناموفق بیش از حد مجاز است. لطفاً ۵ دقیقه دیگر مجدداً کد جدید دریافت نمایید.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $lockMsg], 429);
            }
            return back()->withInput()->withErrors(['otp' => $lockMsg]);
        }

        // اعتبارسنجی کد پیامکی
        $validOtp = DB::table('otp_verifications')
            ->where('phone', $validated['phone'])
            ->where('code', $validated['otp'])
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$validOtp) {
            if ($this->hitOtpAttemptFailure($validated['phone'])) {
                $lockMsg = 'تعداد تلاش‌های ناموفق بیش از حد مجاز است و کد تأیید باطل شد. لطفاً ۵ دقیقه دیگر مجدداً تلاش نمایید.';
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $lockMsg], 429);
                }
                return back()->withInput()->withErrors(['otp' => $lockMsg]);
            }
            return back()->withInput()->withErrors(['otp' => 'کد تأیید پیامک‌شده اشتباه است یا زمان آن منقضی شده است.']);
        }

        $this->clearOtpAttempts($validated['phone']);

        // حذف کدهای مصرف‌شده
        DB::table('otp_verifications')->where('phone', $validated['phone'])->delete();

        // تشخیص نام و اسلاگ شهر طلافروشی جهت سئوی منطقه‌ای و تابلوی زنده
        $cityInput = $request->input('city', 'tehran');
        $citiesConfig = config('cities', []);
        if (isset($citiesConfig[$cityInput])) {
            $citySlug = $cityInput;
            $cityName = $citiesConfig[$cityInput]['name'];
        } elseif ($cityInput === 'other') {
            $citySlug = 'iran';
            $cityName = 'ایران';
        } else {
            $citySlug = 'tehran';
            $cityName = 'تهران';
        }

        // ایجاد کاربر جدید با نقش ادمین، فعال فوری و دارای ۱۴ روز دوره تست رایگان
        $user = \App\Models\User::create([
            'name'              => $validated['name'],
            'username'          => $slug,
            'phone'             => $validated['phone'],
            'phone_verified_at' => now(),
            'email'             => !empty($validated['email']) ? $validated['email'] : ($slug . '@talalive.ir'),
            'password'          => Hash::make($password),
            'city_slug'         => $citySlug,
            'city_name'         => $cityName,
            'is_admin'          => true,
            'is_super_admin'    => false,
            'is_approved'       => true, // فعال فوری جهت تست بدون اصطکاک!
            'expires_at'        => now()->addDays(14), // دوره تست رایگان ۱۴ روزه
            'display_token'     => 'dt_' . Str::random(16),
        ]);

        // ایجاد تنظیمات پیش‌فرض برای مغازه جدید
        \App\Models\DisplaySetting::create([
            'user_id'             => $user->id,
            'theme_mode'          => 'light-modern',
            'slider_interval_sec' => 8,
            'show_weight'         => true,
            'show_labor'          => true,
            'show_profit'         => true,
            'shop_name'           => $validated['name'],
            'phone'               => $validated['phone'],
            'instagram'           => '',
            'rubika'              => '',
        ]);

        // ایجاد فرمول پیش‌فرض برای مغازه جدید
        \App\Models\FormulaConfig::create([
            'user_id'          => $user->id,
            'buy_multiplier_a' => 740,
            'buy_divisor_b'    => 750,
        ]);

        // ایجاد آیتم‌های تابلوی پیش‌فرض برای مغازه جدید
        $items = [
            ['key' => 'gold18',         'label' => 'طلای ۱۸ عیار',        'order' => 1],
            ['key' => 'buy_gold',       'label' => 'گرم خرید ۱۸ عیار',    'order' => 2],
            ['key' => 'gold24',         'label' => 'طلای ۲۴ عیار',        'order' => 3],
            ['key' => 'coin_emami',     'label' => 'سکه امامی',          'order' => 4],
            ['key' => 'coin_bahar',     'label' => 'سکه بهار آزادی',      'order' => 5],
            ['key' => 'coin_nim',       'label' => 'نیم سکه',            'order' => 6],
            ['key' => 'coin_rob',       'label' => 'ربع سکه',            'order' => 7],
            ['key' => 'usdt',           'label' => 'تتر (دلار دیجیتال)', 'order' => 8],
            ['key' => 'mesghal17',      'label' => 'آبشده',              'order' => 9],
            ['key' => 'ounce',          'label' => 'انس جهانی طلا',      'order' => 10],
            ['key' => 'coin_gerami',    'label' => 'سکه گرمی',           'order' => 11],
            ['key' => 'global_mesghal', 'label' => 'مظنه جهانی طلا',     'order' => 12],
            ['key' => 'silver_ounce',   'label' => 'انس جهانی نقره',     'order' => 13],
            ['key' => 'oil_brent',      'label' => 'نفت برنت',           'order' => 14],
            ['key' => 'bitcoin',        'label' => 'بیت کوین',           'order' => 15],
        ];

        foreach ($items as $item) {
            \App\Models\DisplayItem::create([
                'user_id'        => $user->id,
                'key'            => $item['key'],
                'label'          => $item['label'],
                'enabled'        => true,
                'order'          => $item['order'],
                'is_highlighted' => ($item['key'] === 'gold18'),
            ]);
        }

        // اطلاع‌رسانی پیامکی آنی به مدیریت
        $smsService->notifyAdminNewRegistration($user->name, $user->phone);

        // اطلاع‌رسانی فوری از طریق ربات بله و تلگرام (غیرمسدودکننده و ایمن)
        app(\App\Services\AdminBotNotificationService::class)->dispatchNewRegistrationNotification($user);

        // صدور لینک کوتاه یکبار مصرف اتصال تلویزیون (۷۲ ساعته) و ارسال در پیامک خوش‌آمدگویی
        $welcomeLinkPath = $user->username;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('tv_connect_links')) {
                $issued = \App\Models\TvConnectLink::issueForUser($user, 'welcome_sms', 72);
                $welcomeLinkPath = $issued['path'];
            }
        } catch (\Throwable $e) {
            \Log::warning('Failed to issue welcome TV connect link: ' . $e->getMessage());
        }
        $smsService->sendWelcomeSms($user->phone, $user->name, $welcomeLinkPath);

        // لاگ ثبت‌نام
        \App\Models\AuditLog::create([
            'id'          => 'log-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => $user->name,
            'action'      => 'register_instant_trial',
            'entity_type' => 'user',
            'entity_id'   => (string) $user->id,
            'payload'     => ['ip' => $request->ip(), 'phone' => $user->phone],
            'created_at'  => now(),
        ]);

        // ورود خودکار طلافروش به پنل بدون معطلی
        session()->forget('verified_register_phone');
        Auth::login($user, true);
        $request->session()->regenerate();

        if ($this->handlePendingPairing($user)) {
            return redirect()->route('admin.dashboard')
                ->with('show_onboarding_tour', true)
                ->with('success_pair', 'ثبت‌نام با موفقیت انجام شد و تلویزیون مغازه شما متصل گردید!');
        }

        // ذخیره پایدار در سشن تا نمایش تابلوی زنده باعث سوختن پیام در ریدایرکت اول نشود
        session([
            'pending_onboarding_tour' => true,
            'pending_welcome_notice'  => 'به سامانه طلالایو خوش آمدید! دوره آزمایشی ۱۴ روزه گالری شما با موفقیت فعال شد.',
        ]);

        return redirect()->route('display.live', [
            'username' => $user->username,
            'welcome'  => 1,
        ]);
    }

    /**
     * اتصال خودکار تلویزیون در صورت وجود سشن معلق (از طریق لینک کوتاه /p/{code} یا /admin/pair/{session_code})
     */
    protected function handlePendingPairing($user): bool
    {
        try {
            $sessionCode = null;
            $cleanCode = null;

            $pendingCode = session()->pull('pending_pair_code');
            if ($pendingCode) {
                $cleanCode = \App\Http\Controllers\PublicDisplayController::normalizeDigits((string) $pendingCode);

                try {
                    $dbSession = \Illuminate\Support\Facades\DB::table('tv_sessions')
                        ->where('activation_code', $cleanCode)
                        ->where('expires_at', '>', now())
                        ->latest('id')
                        ->first();
                    if ($dbSession) {
                        $sessionCode = $dbSession->session_code;
                    }
                } catch (\Throwable $e) {}

                if (!$sessionCode) {
                    $sessionCode = \Illuminate\Support\Facades\Cache::get('tv_session_' . $cleanCode);
                }
            }

            // پشتیبانی از اسکن لینک مستقیم /admin/pair/{session_code} پیش از لاگین یا ثبت‌نام
            if (!$sessionCode) {
                $intendedUrl = (string) session('url.intended', '');
                if (preg_match('#/admin/pair/(sess-[a-zA-Z0-9_\-]+)#i', $intendedUrl, $matches)) {
                    $candidateSession = $matches[1];
                    $isValidSession = false;

                    try {
                        $row = \Illuminate\Support\Facades\DB::table('tv_sessions')
                            ->where('session_code', $candidateSession)
                            ->where('expires_at', '>', now())
                            ->first();
                        if ($row) {
                            $isValidSession = true;
                            $cleanCode = $row->activation_code;
                        }
                    } catch (\Throwable $e) {}

                    if (!$isValidSession && \Illuminate\Support\Facades\Cache::has('tv_code_for_' . $candidateSession)) {
                        $isValidSession = true;
                        $cleanCode = \Illuminate\Support\Facades\Cache::get('tv_code_for_' . $candidateSession);
                    }

                    if ($isValidSession) {
                        session()->forget('url.intended');
                        $sessionCode = $candidateSession;
                    }
                }
            }

            if ($sessionCode) {
                if (empty($user->display_token)) {
                    $user->display_token = \Illuminate\Support\Str::random(32);
                    $user->save();
                }

                $device = \App\Models\TvDevice::create([
                    'device_token' => bin2hex(random_bytes(24)),
                    'user_id'      => $user->id,
                    'username'     => $user->username,
                    'label'        => null,
                    'last_seen_at' => now(),
                ]);
                \App\Models\TvDevice::enforceDeviceLimit($user->id);

                try {
                    \Illuminate\Support\Facades\DB::table('tv_sessions')
                        ->where('session_code', $sessionCode)
                        ->update([
                            'is_paired'       => true,
                            'paired_user_id'  => $user->id,
                            'paired_username' => $user->username,
                            'paired_token'    => $device->device_token,
                            'updated_at'      => now(),
                        ]);
                } catch (\Throwable $e) {}

                \Illuminate\Support\Facades\Cache::put('pairing_' . $sessionCode, [
                    'paired'        => true,
                    'user_id'       => $user->id,
                    'username'      => $user->username,
                    'device_token'  => $device->device_token,
                    'token'         => $device->device_token,
                    'display_token' => $user->display_token ?: $device->device_token,
                ], 7200);

                if ($cleanCode) {
                    \Illuminate\Support\Facades\Cache::forget('tv_session_' . $cleanCode);
                }
                return true;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('handlePendingPairing error: ' . $e->getMessage());
        }

        return false;
    }
}
