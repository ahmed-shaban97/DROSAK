<?php

return [
    'enabled' => env('ACTIVITY_LOG_ENABLED', true),

    'default_log_name' => 'default',

    'table_name' => 'activity_logs',   // ← غيّر هنا لاسم جدولك القديم

    'default_log_table' => 'activity_logs',

    'log_fillable' => true,
    'log_attributes' => true,
    'log_only_changed_attributes' => true,

    'causer_model' => App\Models\User::class,
];