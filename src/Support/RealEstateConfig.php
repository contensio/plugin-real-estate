<?php

/**
 * Real Estate - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\RealEstate\Support;

use Contensio\Models\Setting;

class RealEstateConfig
{
    protected static array $defaults = [
        'page_title'      => 'Properties',
        'page_intro'      => 'Browse our latest property listings.',
        'default_currency'=> 'USD',
        'default_area_unit' => 'sqm',
        'per_page'        => 12,
        'admin_email'     => '',
        'from_name'       => '',
        'from_email'      => '',
        'show_map'        => true,
    ];

    public static function all(): array
    {
        try {
            $raw = Setting::where('module', 'real_estate')
                ->where('setting_key', 'config')
                ->value('value');

            if ($raw) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    return array_merge(static::$defaults, $decoded);
                }
            }
        } catch (\Throwable) {}

        return static::$defaults;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::all()[$key] ?? $default ?? (static::$defaults[$key] ?? null);
    }

    public static function save(array $values): void
    {
        $stored = [
            'page_title'        => strip_tags(trim($values['page_title']      ?? static::$defaults['page_title'])),
            'page_intro'        => strip_tags(trim($values['page_intro']      ?? static::$defaults['page_intro'])),
            'default_currency'  => strtoupper(substr(trim($values['default_currency'] ?? 'USD'), 0, 3)),
            'default_area_unit' => in_array($values['default_area_unit'] ?? 'sqm', ['sqm', 'sqft'], true) ? $values['default_area_unit'] : 'sqm',
            'per_page'          => max(3, min(60, (int) ($values['per_page'] ?? 12))),
            'admin_email'       => filter_var(trim($values['admin_email'] ?? ''), FILTER_SANITIZE_EMAIL),
            'from_name'         => strip_tags(trim($values['from_name'] ?? '')),
            'from_email'        => filter_var(trim($values['from_email'] ?? ''), FILTER_SANITIZE_EMAIL),
            'show_map'          => (bool) ($values['show_map'] ?? false),
        ];

        Setting::updateOrCreate(
            ['module' => 'real_estate', 'setting_key' => 'config'],
            ['value'  => json_encode($stored, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]
        );
    }
}
