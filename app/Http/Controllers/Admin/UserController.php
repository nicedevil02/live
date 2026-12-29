<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * دسته‌بندی کاربران بر اساس وضعیت واقعی اشتراک فعال
     *
     * @return array<string, array{users: \Illuminate\Support\Collection, phones: array<int, string>}>
     */
    private function buildPhoneGroups(\Illuminate\Support\Collection $users): array
    {
        $nonSuper = $users->filter(fn (User $u) => !$u->is_super_admin);

        $isActiveSub = fn (User $u): bool => $u->isSubscribed() && !$u->isExpired();

        $buckets = [
            'no_active_sub' => $nonSuper->reject($isActiveSub)->values(),
            'expired'       => $nonSuper->filter(fn (User $u) => $u->isExpired())->values(),
            'trial'         => $nonSuper->filter(fn (User $u) => $u->isTrial() && !$u->isExpired())->values(),
            'active_sub'    => $nonSuper->filter($isActiveSub)->values(),
        ];

        $result = [];
        foreach ($buckets as $key => $list) {
            $phones = [];
            foreach ($list as $u) {
                $raw = trim((string) ($u->phone ?? ''));
                if ($raw === '') {
                    continue;
                }
                $norm = SmsService::normalizeMobile($raw);
                if (preg_match('/^09\d{9}$/', $norm) && !in_array($norm, $phones, true)) {
                    $phones[] = $norm;
                }
            }
            $result[$key] = [
                'users'  => $list,
                'phones' => $phones,
            ];
        }

        return $result;
    }

    /**
     * نمایش لیست کاربران
     */
    public function index()
    {
        // نمایش تمام طلافروشان به جز خود سوپرادمین
        $users = User::with('payments:id,user_id,status')
            ->where('id', '!=', auth()->id())
            ->latest()
            ->get();

        $phoneGroups = $this->buildPhoneGroups($users);

        return view('admin.users.index', compact('users', 'phoneGroups'));
    }

    /**
     * دانلود فهرست شماره‌های موبایل کاربران بر اساس وضعیت اشتراک (مخصوص سوپرادمین)
     */
    public function exportPhones(Request $request)
    {
        $group = (string) $request->query('group', 'no_active_sub');
        $format = strtolower((string) $request->query('format', 'txt')) === 'csv' ? 'csv' : 'txt';

        $users = User::with('payments:id,user_id,status')
            ->where('id', '!=', auth()->id())
            ->latest()
            ->get();

        $groups = $this->buildPhoneGroups($users);
        if (!isset($groups[$group])) {
            $group = 'no_active_sub';
        }

        $selected = $groups[$group];
        $filename = "talalive-users-{$group}-" . now()->format('Y-m-d') . ".{$format}";

        if ($format === 'txt') {
            $content = implode("\n", $selected['phones']) . ($selected['phones'] ? "\n" : '');
            return response($content, 200, [
                'Content-Type'        => 'text/plain; charset=utf-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                'Cache-Control'       => 'no-store, no-cache, must-revalidate, max-age=0',
                'X-Robots-Tag'        => 'noindex, nofollow',
            ]);
        }

        $safeCell = function (?string $val): string {
            $s = (string) ($val ?? '');
            if ($s !== '' && in_array($s[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                $s = "'" . $s;
            }
            return '"' . str_replace('"', '""', $s) . '"';
        };

        $lines = ["\xEF\xBB\xBF" . '"نام گالری","شماره موبایل","نام کاربری","وضعیت اشتراک","تاریخ انقضا"'];
        foreach ($selected['users'] as $u) {
            $phone = SmsService::normalizeMobile((string) ($u->phone ?? ''));
            if (!preg_match('/^09\d{9}$/', $phone)) {
                continue;
            }
            if ($u->expires_at === null) {
                $status = 'دائمی فعال';
                $expiry = 'نامحدود';
            } elseif ($u->isExpired()) {
                $status = 'منقضی‌شده';
                $expiry = User::toJalali($u->expires_at, false);
            } elseif ($u->isSubscribed()) {
                $status = 'اشتراک فعال';
                $expiry = User::toJalali($u->expires_at, false);
            } else {
                $status = 'تست رایگان';
                $expiry = User::toJalali($u->expires_at, false);
            }
            $lines[] = implode(',', [
                $safeCell($u->name),
                $safeCell($phone),
                $safeCell($u->username),
                $safeCell($status),
                $safeCell($expiry),
            ]);
        }

        return response(implode("\r\n", $lines) . "\r\n", 200, [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'no-store, no-cache, must-revalidate, max-age=0',
            'X-Robots-Tag'        => 'noindex, nofollow',
        ]);
    }

    /**
     * تأیید حساب کاربری
     */
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_approved' => true]);

        AuditLog::create([
            'id'          => 'log-' . now()->timestamp . rand(100, 999),
            'actor'       => auth()->user()->name,
            'action'      => 'approve_user',
            'entity_type' => 'user',
            'entity_id'   => (string) $user->id,
            'payload'     => ['username' => $user->username],
            'created_at'  => now(),
        ]);

        return back()->with('success', 'حساب کاربری ' . $user->name . ' با موفقیت تایید و فعال شد.');
    }

    /**
     * تغییر وضعیت فعال / معلق (لغو تأیید موقت یا فعال‌سازی مجدد)
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_approved = !$user->is_approved;
        $user->save();

        AuditLog::create([
            'id'          => 'log-' . now()->timestamp . rand(100, 999),
            'actor'       => auth()->user()->name,
            'action'      => $user->is_approved ? 'activate_user' : 'suspend_user',
            'entity_type' => 'user',
            'entity_id'   => (string) $user->id,
            'payload'     => ['username' => $user->username, 'is_approved' => $user->is_approved],
            'created_at'  => now(),
        ]);

        $statusMessage = $user->is_approved ? 'فعال و تایید شد' : 'به حالت تعلیق (غیرفعال) درآمد';
        return back()->with('success', "حساب کاربری {$user->name} با موفقیت {$statusMessage}.");
    }

    /**
     * مدیریت و تمدید انعطاف‌پذیر اعتبار زمانی کاربر (روزانه، ماهانه، تاریخ دلخواه و دسترسی نامحدود)
     */
    public function updateSubscription(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $actionType = $request->input('action_type', 'add_months');
        $note = '';

        // نقطه مبنای تمدید: اگر تاریخ قبلی در آینده است از همان ادامه دهد، وگرنه از زمان حال
        $baseDate = ($user->expires_at && $user->expires_at->isFuture()) 
            ? $user->expires_at->copy() 
            : now();

        $newExpire = null;

        switch ($actionType) {
            case 'set_days':
                $days = (int) $request->input('days', 14);
                $days = max(1, min(5000, $days));
                $newExpire = now()->addDays($days);
                $note = "تنظیم مدت زمان باقیمانده به {$days} روز";
                break;

            case 'add_days':
                $days = (int) $request->input('days', 14);
                $days = max(1, min(5000, $days));
                $newExpire = $baseDate->copy()->addDays($days);
                $note = "افزودن {$days} روز به اعتبار اشتراک";
                break;

            case 'add_months':
                $months = (int) $request->input('months', 1);
                $months = max(1, min(120, $months));
                $newExpire = $baseDate->addMonths($months);
                $note = "تمدید به مدت {$months} ماه";
                break;

            case 'exact_date':
                $dateStr = $request->input('exact_date');
                if (!$dateStr) {
                    return back()->withErrors(['exact_date' => 'لطفاً تاریخ انقضای معتبر انتخاب فرمایید.']);
                }
                try {
                    $newExpire = Carbon::parse($dateStr)->endOfDay();
                    $note = "تنظیم تاریخ انقضا تا پایان روز " . $newExpire->toDateString();
                } catch (\Exception $e) {
                    return back()->withErrors(['exact_date' => 'فرمت تاریخ انقضا نامعتبر است.']);
                }
                break;

            case 'lifetime':
                $newExpire = null; // دسترسی دائمی بدون محدودیت
                $note = "اعطای دسترسی دائمی و نامحدود (Lifetime)";
                break;

            case 'expire_now':
                $newExpire = now()->subMinute(); // منقضی کردن فوری
                $note = "منقضی کردن فوری اشتراک";
                break;

            default:
                return back()->withErrors(['action_type' => 'نوع عملیات تمدید نامعتبر است.']);
        }

        // در حالت expire_now وضعیت is_approved تغییر نمی‌کند تا کاربر بتواند وارد صفحه تمدید شود و آنلاین پرداخت کند
        $updateData = ['expires_at' => $newExpire];
        if ($actionType !== 'expire_now') {
            $updateData['is_approved'] = true;
        }
        $user->update($updateData);

        AuditLog::create([
            'id'          => 'log-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => auth()->user()->name,
            'action'      => 'update_subscription',
            'entity_type' => 'user',
            'entity_id'   => (string) $user->id,
            'payload'     => [
                'action_type'    => $actionType,
                'note'           => $note,
                'new_expires_at' => $newExpire ? $newExpire->toISOString() : 'lifetime',
            ],
            'created_at'  => now(),
        ]);

        return back()->with('success', "اعتبار حساب کاربری {$user->name} با موفقیت تغییر یافت ({$note}).");
    }

    /**
     * تمدید و تنظیم مدت زمان باقیمانده اشتراک
     */
    public function extend(Request $request, $id)
    {
        if ($request->has('days')) {
            $request->merge(['action_type' => 'set_days']);
        } elseif ($request->has('months')) {
            $request->merge(['action_type' => 'add_months']);
        }
        return $this->updateSubscription($request, $id);
    }

    /**
     * ورود مستقیم سوپرادمین به پنل طلافروش جهت تست و پشتیبانی (Impersonation)
     */
    public function impersonate($id)
    {
        $targetUser = User::findOrFail($id);

        if ($targetUser->id === auth()->id()) {
            return back()->with('error', 'شما هم‌اکنون با این حساب کاربری لاگین هستید.');
        }

        if ($targetUser->is_super_admin) {
            return back()->with('error', 'امکان ورود به حساب سایر مدیران کل وجود ندارد.');
        }

        // ذخیره مشخصات سوپرادمین اصلی در نشست (Session)
        session()->put('impersonator_id', auth()->id());
        session()->put('impersonator_name', auth()->user()->name);

        // ورود موقت به عنوان طلافروش
        \Illuminate\Support\Facades\Auth::login($targetUser);

        AuditLog::create([
            'id'          => 'log-' . now()->timestamp . rand(100, 999),
            'actor'       => session('impersonator_name'),
            'action'      => 'impersonate_user',
            'entity_type' => 'user',
            'entity_id'   => (string) $targetUser->id,
            'payload'     => ['target_username' => $targetUser->username],
            'created_at'  => now(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', "شما با موفقیت به عنوان همکار «{$targetUser->name}» وارد پنل کاربری شدید.");
    }

    /**
     * بازگشت از حساب طلافروش به پنل سوپرادمین
     */
    public function leaveImpersonate()
    {
        $impersonatorId = session()->pull('impersonator_id');
        $impersonatorName = session()->pull('impersonator_name');

        if ($impersonatorId) {
            $superAdmin = User::find($impersonatorId);
            if ($superAdmin) {
                \Illuminate\Support\Facades\Auth::login($superAdmin);

                AuditLog::create([
                    'id'          => 'log-' . now()->timestamp . rand(100, 999),
                    'actor'       => $superAdmin->name,
                    'action'      => 'leave_impersonate',
                    'entity_type' => 'user',
                    'entity_id'   => (string) $superAdmin->id,
                    'payload'     => ['restored_admin' => $superAdmin->username],
                    'created_at'  => now(),
                ]);

                return redirect()->route('admin.users.index')->with('success', 'به پنل مدیریت کل (سوپرادمین) بازگشتید.');
            }
        }

        return redirect()->route('admin.login');
    }

    /**
     * تغییر پسورد کاربر توسط سوپرادمین
     */
    public function changePassword(Request $request, $id)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:4|confirmed',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'password' => \Hash::make($validated['password'])
        ]);

        AuditLog::create([
            'id'          => 'log-' . now()->timestamp . rand(100, 999),
            'actor'       => auth()->user()->name,
            'action'      => 'change_user_password',
            'entity_type' => 'user',
            'entity_id'   => (string) $user->id,
            'payload'     => ['username' => $user->username],
            'created_at'  => now(),
        ]);

        return back()->with('success', 'رمز عبور کاربر ' . $user->name . ' با موفقیت تغییر یافت.');
    }

    /**
     * حذف کامل کاربر طلافروشی
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $name = $user->name;
        $user->delete();

        AuditLog::create([
            'id'          => 'log-' . now()->timestamp . rand(100, 999),
            'actor'       => auth()->user()->name,
            'action'      => 'delete_user',
            'entity_type' => 'user',
            'entity_id'   => (string) $id,
            'payload'     => ['name' => $name],
            'created_at'  => now(),
        ]);

        return back()->with('success', 'حساب کاربری ' . $name . ' با موفقیت از سیستم حذف گردید.');
    }
}
