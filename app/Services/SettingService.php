<?php

namespace App\Services;

use App\Models\Setting;
use App\Support\Media;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Throwable;

class SettingService
{
    public const CACHE_KEY = 'site.settings';

    private ?array $values = null;

    /** Semua definisi field, diratakan menjadi key => definisi. */
    public function definitions(): array
    {
        return collect(config('settings.groups'))
            ->flatMap(fn (array $group) => $group['fields'])
            ->all();
    }

    public function all(): array
    {
        if ($this->values !== null) {
            return $this->values;
        }

        $stored = [];

        try {
            $stored = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::query()->pluck('value', 'key')->all());
        } catch (Throwable) {
            // Database belum siap (mis. saat instalasi): pakai default saja.
        }

        $defaults = Arr::map($this->definitions(), fn (array $def) => $def['default'] ?? null);

        // Nilai kosong ('' atau null) jatuh ke default supaya tampilan tetap rapi.
        $merged = $defaults;
        foreach ($stored as $key => $value) {
            if (! blank($value)) {
                $merged[$key] = $value;
            }
        }

        return $this->values = $merged;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->all()[$key] ?? null;

        return blank($value) ? $default : $value;
    }

    /** URL publik untuk setting bertipe file (logo, favicon, dsb.). */
    public function asset(string $key): ?string
    {
        return Media::url($this->get($key));
    }

    public function bool(string $key): bool
    {
        return filter_var($this->get($key, false), FILTER_VALIDATE_BOOLEAN);
    }

    public function date(string $key): ?Carbon
    {
        $value = $this->get($key);

        try {
            return $value ? Carbon::parse($value) : null;
        } catch (Throwable) {
            return null;
        }
    }

    public function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->flush();
    }

    /** Nilai mentah dari DB (tanpa fallback) untuk form admin. */
    public function stored(): array
    {
        return Setting::query()->pluck('value', 'key')->all();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(NavigationService::CACHE_KEY);
        $this->values = null;
    }

    /**
     * Status PMB dihitung dari toggle + rentang tanggal.
     *
     * @return array{open: bool, start: ?Carbon, end: ?Carbon, label: string}
     */
    public function pmb(): array
    {
        $start = $this->date('pmb_start_date');
        $end = $this->date('pmb_end_date');
        $open = $this->bool('pmb_open');

        if ($open && $end && today()->gt($end)) {
            $open = false;
        }

        if ($open && $start && today()->lt($start)) {
            $open = false;
        }

        $label = $open ? 'Pendaftaran Dibuka' : ($start && today()->lt($start) ? 'Segera Dibuka' : 'Pendaftaran Ditutup');

        return compact('open', 'start', 'end', 'label');
    }

    /** CSS variable warna brand untuk <style> di layout. Nilai sudah tervalidasi hex. */
    public function brandCss(): string
    {
        $primary = $this->hexOr('color_primary', '#123d32');
        $accent = $this->hexOr('color_accent', '#d6ee9a');

        return sprintf(
            ':root{--brand-primary:%s;--brand-accent:%s;--brand-on-primary:%s;--brand-on-accent:%s}',
            $primary, $accent, self::readableOn($primary), self::readableOn($accent)
        );
    }

    private function hexOr(string $key, string $fallback): string
    {
        $value = (string) $this->get($key);

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? strtolower($value) : $fallback;
    }

    /** Warna teks (putih/gelap) yang terbaca di atas warna latar tertentu. */
    public static function readableOn(string $hex): string
    {
        [$r, $g, $b] = array_map(fn ($c) => hexdec($c) / 255, str_split(ltrim($hex, '#'), 2));
        $lin = fn ($c) => $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        $luminance = 0.2126 * $lin($r) + 0.7152 * $lin($g) + 0.0722 * $lin($b);

        return $luminance > 0.4 ? '#14110a' : '#ffffff';
    }

    /** Inisial untuk logo fallback, mis. "Universitas Nusantara" => "UN". */
    public function initials(): string
    {
        $short = $this->get('site_short_name');

        if ($short && mb_strlen($short) <= 4) {
            return mb_strtoupper($short);
        }

        $words = preg_split('/\s+/', (string) $this->get('site_name', 'Nama Universitas'));

        return mb_strtoupper(collect($words)->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    }

    /** Ambil URL embed Google Maps yang aman dari input iframe/URL. */
    public function mapsEmbedUrl(): ?string
    {
        return self::extractMapsUrl($this->get('maps_embed'));
    }

    public static function extractMapsUrl(?string $input): ?string
    {
        if (blank($input)) {
            return null;
        }

        if (preg_match('/src=["\']([^"\']+)["\']/i', $input, $m)) {
            $input = $m[1];
        }

        $url = html_entity_decode(trim($input));
        $host = parse_url($url, PHP_URL_HOST);
        $scheme = parse_url($url, PHP_URL_SCHEME);

        if ($scheme !== 'https' || ! $host || ! preg_match('/(^|\.)google\.[a-z.]+$/i', $host)) {
            return null;
        }

        return str_contains($url, '/maps') ? $url : null;
    }

    public static function whatsappLink(?string $number, ?string $text = null): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits.($text ? '?text='.rawurlencode($text) : '');
    }
}
