<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'settings';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'setting_key';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the primary key.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'setting_key',
        'setting_value',
    ];

    /**
     * Decode a setting value, unserializing legacy PHP serialized values if needed.
     *
     * @param mixed $value
     * @return mixed
     */
    public static function decodeValue(mixed $value): mixed
    {
        if (!is_string($value)) {
            return $value;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return $value;
        }

        if ($trimmed === 'b:0;') {
            return false;
        }

        if ($trimmed === 'N;') {
            return null;
        }

        if (preg_match('/^(?:s:\d+:".*";|a:\d+:\{.*\}|i:-?\d+;|d:-?\d+(?:\.\d+)?;|b:[01];)$/s', $trimmed)) {
            $unserialized = @unserialize($trimmed, ['allowed_classes' => false]);
            if ($unserialized !== false) {
                return is_string($unserialized) ? trim($unserialized) : $unserialized;
            }

            // Fallback for legacy serialized strings whose byte length no longer matches
            if (preg_match('/^s:\d+:"(.*)";$/s', $trimmed, $matches)) {
                return trim($matches[1]);
            }
        }

        return $value;
    }

    /**
     * Get all settings as a key => decoded_value array.
     *
     * @return array<string, mixed>
     */
    public static function getAll(): array
    {
        return static::query()
            ->pluck('setting_value', 'setting_key')
            ->map(fn ($value) => static::decodeValue($value))
            ->toArray();
    }

    /**
     * Get a setting value by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('setting_key', $key)->first();
        if ($setting === null || $setting->setting_value === null) {
            return $default;
        }

        $decoded = static::decodeValue($setting->setting_value);
        return $decoded !== null ? $decoded : $default;
    }

    /**
     * Set a setting value by key.
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['setting_key' => $key],
            ['setting_value' => $value]
        );
    }

    /**
     * Remove a setting by key.
     *
     * @param string $key
     * @return void
     */
    public static function forget(string $key): void
    {
        static::where('setting_key', $key)->delete();
    }
}
