<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\TvConnectLink;
use App\Models\TvDevice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TvDeviceController extends Controller
{
    /**
     * نمایش فهرست تلویزیون‌های متصل کاربر
     */
    public function index()
    {
        $user = auth()->user();
        $activeLinksCount = 0;
        try {
            TvDevice::enforceDeviceLimit($user->id);
            $devices = TvDevice::where('user_id', $user->id)
                ->latest('last_seen_at')
                ->get();
            if (Schema::hasTable('tv_connect_links')) {
                $activeLinksCount = TvConnectLink::where('user_id', $user->id)->active()->count();
            }
        } catch (\Throwable $e) {
            \Log::error('TvDevice index error: ' . $e->getMessage());
            $devices = collect();
        }

        return view('admin.devices.index', compact('devices', 'activeLinksCount'));
    }

    /**
     * صدور لینک کوتاه یکبار مصرف ۶ رقمی اتصال تلویزیون (اعتبار ۷۲ ساعت)
     */
    public function generateConnectLink()
    {
        $user = auth()->user();
        if (!Schema::hasTable('tv_connect_links')) {
            return redirect()->route('admin.devices.index')
                ->with('error', 'جدول لینک‌های اتصال هنوز آماده نیست. لطفاً چند لحظه دیگر مجدداً تلاش کنید.');
        }

        $issued = TvConnectLink::issueForUser($user, 'panel', 72);

        try {
            AuditLog::create([
                'id'          => 'tvlc-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
                'actor'       => $user->name,
                'action'      => 'tv_connect_link_created',
                'entity_type' => 'tv_connect_link',
                'entity_id'   => (string) $issued['link']->id,
                'payload'     => [
                    'source'     => 'panel',
                    'expires_at' => $issued['link']->expires_at->toIso8601String(),
                ],
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            // عدم توقف عملیات در صورت خطای لاگ
        }

        return redirect()->route('admin.devices.index')
            ->with('new_connect_link', [
                'url'            => $issued['url'],
                'display_url'    => preg_replace('#^https?://#i', '', $issued['url']),
                'code'           => $issued['code'],
                'expires_jalali' => User::toJalali($issued['link']->expires_at),
            ]);
    }

    /**
     * بررسی دسترسی کاربر به دستگاه (مالک یا سوپرادمین)
     */
    private function authorizeDevice(TvDevice $device): void
    {
        $user = auth()->user();
        $isOwner = (int) $device->user_id === (int) $user->id;
        $isSuperAdmin = (bool) ($user->is_super_admin ?? false);

        if (!$isOwner && !$isSuperAdmin) {
            abort(403, 'شما دسترسی مجاز به این دستگاه ندارید.');
        }
    }

    /**
     * ویرایش نام/برچسب دستگاه تلویزیون
     */
    public function update(Request $request, TvDevice $device)
    {
        $this->authorizeDevice($device);

        $validated = $request->validate([
            'label' => 'nullable|string|max:100',
        ]);

        $device->update([
            'label' => $validated['label'] ?: null,
        ]);

        return redirect()->route('admin.devices.index')
            ->with('success', 'نام دستگاه با موفقیت به‌روزرسانی شد.');
    }

    /**
     * ابطال و قطع اتصال دستگاه
     */
    public function destroy(TvDevice $device)
    {
        $this->authorizeDevice($device);

        $device->update([
            'revoked_at' => now(),
        ]);

        return redirect()->route('admin.devices.index')
            ->with('success', 'اتصال تلویزیون با موفقیت لغو شد.');
    }

    /**
     * فعال‌سازی مجدد اتصال دستگاه
     */
    public function restore(TvDevice $device)
    {
        $this->authorizeDevice($device);

        $device->update([
            'revoked_at' => null,
            'last_seen_at' => now(),
        ]);

        $revokedCount = TvDevice::enforceDeviceLimit((int) $device->user_id);
        $maxDevices = (int) config('tv.max_active_devices', 2);
        $msg = 'دستگاه تلویزیون مجدداً فعال شد.';
        if ($revokedCount > 0) {
            $msg .= " (با توجه به سقف {$maxDevices} نمایشگر هم‌زمان، قدیمی‌ترین نمایشگر غیرفعال شد.)";
        }

        return redirect()->route('admin.devices.index')
            ->with('success', $msg);
    }

    /**
     * حذف دائمی و کامل دستگاه از دیتابیس
     */
    public function forceDelete(TvDevice $device)
    {
        $this->authorizeDevice($device);

        $label = $device->label ?: ('دستگاه #' . $device->id);
        $device->delete();

        return redirect()->route('admin.devices.index')
            ->with('success', 'دستگاه «' . $label . '» با موفقیت از سیستم حذف شد.');
    }
}
