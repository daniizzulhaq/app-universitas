<?php

use App\Services\SettingService;

if (! function_exists('setting')) {
    /** Ambil nilai pengaturan situs (dengan fallback default). */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SettingService::class)->get($key, $default);
    }
}
