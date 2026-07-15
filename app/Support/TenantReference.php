<?php

namespace App\Support;

use App\Models\Tenant;
use Illuminate\Support\Str;

class TenantReference
{
    public static function code(Tenant|string|null $tenant = null): string
    {
        $tenant = is_string($tenant) ? Tenant::find($tenant) : ($tenant ?: auth()->user()?->tenant);
        $settingsCode = data_get($tenant?->settings, 'reference_code');

        if (filled($settingsCode)) {
            return self::clean($settingsCode);
        }

        $source = $tenant?->subdomain ?: $tenant?->name ?: $tenant?->id ?: 'TF';
        $words = preg_split('/[^A-Za-z0-9]+/', (string) $source, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($words) > 1) {
            $code = collect($words)
                ->map(fn ($word) => Str::substr($word, 0, 1))
                ->take(4)
                ->implode('');
        } else {
            $code = Str::substr(preg_replace('/[^A-Za-z0-9]/', '', (string) $source) ?: 'TF', 0, 4);
        }

        return self::clean($code);
    }

    public static function make(string $prefix, int $sequence, Tenant|string|null $tenant = null, ?string $dateFormat = 'Ymd', int $pad = 3): string
    {
        $parts = [
            strtoupper($prefix),
            self::code($tenant),
        ];

        if ($dateFormat) {
            $parts[] = now()->format($dateFormat);
        }

        $parts[] = str_pad((string) $sequence, $pad, '0', STR_PAD_LEFT);

        return implode('-', $parts);
    }

    private static function clean(string $value): string
    {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $value) ?: 'TF');

        return Str::substr($code, 0, 6);
    }
}
