<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DisplayItem;
use Illuminate\Http\Request;

class DisplayItemController extends Controller
{
    /**
     * نمایش لیست آیتم‌ها
     */
    public function index()
    {
        DisplaySettingController::ensureHighlightColumnsExist();
        $items = DisplayItem::where('user_id', auth()->id())->orderBy('order')->get();

        if (request()->expectsJson()) {
            return response()->json($items);
        }

        return view('admin.display-items.index', compact('items'));
    }

    /**
     * به‌روزرسانی ترتیب، وضعیت و برجسته‌سازی کاشی‌ها
     */
    public function update(Request $request)
    {
        DisplaySettingController::ensureHighlightColumnsExist();

        $data = $request->validate([
            'items'                    => 'required|array',
            'items.*.key'              => 'required|string',
            'items.*.enabled'          => 'required|boolean',
            'items.*.order'            => 'required|integer',
            'items.*.label'            => 'sometimes|string',
            'items.*.is_highlighted'   => 'sometimes|boolean',
        ]);

        $userId = auth()->id();
        $existingItems = DisplayItem::where('user_id', $userId)->get()->keyBy('key');

        $finalHighlighted = [];
        foreach ($existingItems as $key => $row) {
            $finalHighlighted[$key] = (bool) $row->is_highlighted;
        }
        foreach ($data['items'] as $item) {
            if (!isset($finalHighlighted[$item['key']])) {
                continue;
            }
            if (array_key_exists('is_highlighted', $item)) {
                $finalHighlighted[$item['key']] = (bool) $item['is_highlighted'];
            }
        }

        $highlightedCount = count(array_filter($finalHighlighted));
        if ($highlightedCount > DisplayItem::MAX_HIGHLIGHTED_ITEMS) {
            return response()->json([
                'message' => 'حداکثر ' . DisplayItem::MAX_HIGHLIGHTED_ITEMS . ' کاشی قیمت را می‌توانید به‌صورت هم‌زمان برجسته کنید.',
            ], 422);
        }

        foreach ($data['items'] as $item) {
            $payload = [
                'enabled' => $item['enabled'],
                'order'   => $item['order'],
            ];
            if (array_key_exists('is_highlighted', $item)) {
                $payload['is_highlighted'] = (bool) $item['is_highlighted'];
            }
            DisplayItem::where('user_id', $userId)->where('key', $item['key'])->update($payload);
        }

        return response()->json(DisplayItem::where('user_id', $userId)->orderBy('order')->get());
    }
}