<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
    ];

    /**
     * Get a setting value by key
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set or update a setting value by key
     */
    public static function setValue(string $key, mixed $value, string $group = 'general', ?string $label = null): self
    {
        $data = [
            'value' => $value,
            'group' => $group,
        ];

        if ($label !== null) {
            $data['label'] = $label;
        }

        return static::updateOrCreate(['key' => $key], $data);
    }

    /**
     * Get all settings as an associative [key => value] array
     */
    public static function getAllKeyed(): array
    {
        return static::pluck('value', 'key')->toArray();
    }

    /**
     * Default application settings
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'Kamus Bahasa Kei',
            'site_tagline' => 'Bahasa Kei Warisan Budaya Kita',
            'site_description' => 'Platform kamus digital interaktif untuk mendokumentasikan, melestarikan, dan menyebarluaskan kekayaan bahasa serta kearifan budaya Kepulauan Kei bagi generasi penerus.',
            'contact_email' => 'info@kamuskei.id',
            'contact_address' => 'Kepulauan Kei, Maluku Tenggara',
            'footer_text' => 'Lestarikan Bahasa Kei untuk Generasi Mendatang.',
            'items_per_page' => '12',
            'enable_comments' => '1',
            'auto_approve_comments' => '0',
            'enable_registration' => '1',
            'maintenance_mode' => '0',
        ];
    }
}
