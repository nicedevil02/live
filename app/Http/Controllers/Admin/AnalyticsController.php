<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsSetting;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index(Request $request, AnalyticsService $analytics)
    {
        $range = (string) $request->query('range', '7d');
        $scope = (string) $request->query('scope', 'public');

        $data = $analytics->buildDashboardData($range, $scope);
        $setting = AnalyticsSetting::current();

        return view('admin.analytics.index', compact('data', 'setting'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'clarity_project_id' => ['nullable', 'string', 'max:32', 'regex:/^[a-zA-Z0-9]{6,20}$/'],
            'retention_days'     => ['required', 'integer', 'min:14', 'max:180'],
        ], [
            'clarity_project_id.regex' => 'شناسه پروژه Microsoft Clarity باید ۶ تا ۲۰ کاراکتر حروف انگلیسی یا عدد باشد.',
        ]);

        $setting = AnalyticsSetting::current() ?: new AnalyticsSetting();
        $setting->clarity_project_id = !empty($validated['clarity_project_id']) ? trim($validated['clarity_project_id']) : null;
        $setting->clarity_enabled = $request->boolean('clarity_enabled') && !empty($setting->clarity_project_id);
        $setting->clarity_on_boards = $request->boolean('clarity_on_boards');
        $setting->retention_days = (int) $validated['retention_days'];
        $setting->save();

        AnalyticsSetting::clearCache();

        return redirect()->route('admin.analytics.index', $request->only(['range', 'scope']))
            ->with('success', 'تنظیمات آمارگیر و Microsoft Clarity با موفقیت ذخیره شد.');
    }

    public function pruneNow(AnalyticsService $analytics)
    {
        $stats = $analytics->rollupAndPrune();

        return redirect()->route('admin.analytics.index')
            ->with('success', "پاکسازی انجام شد: {$stats['summarized_days']} روز خلاصه‌سازی و {$stats['deleted_views']} رکورد قدیمی‌تر از {$stats['retention_days']} روز حذف گردید.");
    }
}
