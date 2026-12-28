<?php

return [
    'enabled'            => filter_var(env('ANALYTICS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'clarity_project_id' => trim((string) env('CLARITY_PROJECT_ID', '100ca4pd4wj')),
    'retention_days'     => max(14, min(180, (int) env('ANALYTICS_RETENTION_DAYS', 60))),
    'max_duration_sec'   => 1800,
    'timezone'           => 'Asia/Tehran',
];
