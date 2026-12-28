<?php

return [
    'latest_version'      => env('TV_LATEST_VERSION', '1.2.0'),
    'latest_version_code' => (int) env('TV_LATEST_VERSION_CODE', 12),
    'min_version_code'    => (int) env('TV_MIN_VERSION_CODE', 2),
    'apk_url'             => env('TV_APK_URL', 'https://talalive.ir/downloads/talalive-tv.apk'),
    'file_size'           => '47.3 MB',
    'legacy_version'      => '1.0.0',
    'legacy_apk_url'      => env('TV_LEGACY_APK_URL', 'https://talalive.ir/downloads/talalive-tv-legacy.apk'),
    'legacy_file_size'    => '0.24 MB',
    'base_urls'           => [
        'https://talalive.ir',
        'https://www.talalive.ir',
    ],
    'heartbeat_interval_seconds' => (int) env('TV_HEARTBEAT_INTERVAL', 30),
    'max_active_devices'         => (int) env('TV_MAX_ACTIVE_DEVICES', 2),
    // Default false until deployed Flutter v1.2.0 / Legacy v1.0.0 APKs send X-Device-Token on snapshot/chart calls
    'require_display_token'      => (bool) env('TV_REQUIRE_DISPLAY_TOKEN', false),
    'render_mode'                => env('TV_RENDER_MODE', 'web'), // web | native | auto
];

