<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Database\QueryException;

final class Settings
{
    /**
     * @var array<string, string|null>
     */
    private const DEFAULTS = [
        'store_name' => 'E-Commerce',
        'store_tagline' => 'Le beau, l’utile, l’essentiel.',
        'store_email' => 'assikpaizandine@gmail.com',
        'store_phone' => '+228 93786260',
        'store_address' => '12 rue du commerce, Lomé',
        'announcement' => 'Livraison offerte dès 50 000 FCFA · Retours gratuits sous 30 jours',
        'currency' => 'XOF',
        'currency_symbol' => 'FCFA',
        'shipping_fee' => '4500',
        'free_shipping_threshold' => '50000',
        'instagram_url' => 'https://instagram.com',
        'facebook_url' => 'https://facebook.com',
        'support_hours' => 'Lun – Ven · 9h à 18h',
    ];

    /**
     * @return array<string, string|null>
     */
    public static function all(): array
    {
        try {
            $settings = Setting::query()->pluck('value', 'key')->all();
        } catch (QueryException) {
            $settings = [];
        }

        return array_merge(self::DEFAULTS, $settings);
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return self::all()[$key] ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * @return array<string, string|null>
     */
    public static function defaults(): array
    {
        return self::DEFAULTS;
    }
}
