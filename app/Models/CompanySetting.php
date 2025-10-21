<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_id',
        'key',
        'value',
        'description',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get a setting value for a company
     */
    public static function getValue($companyId, $key, $default = null)
    {
        $setting = static::where('company_id', $companyId)
            ->where('key', $key)
            ->first();

        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value for a company
     */
    public static function setValue($companyId, $key, $value, $description = null)
    {
        return static::updateOrCreate(
            ['company_id' => $companyId, 'key' => $key],
            ['value' => $value, 'description' => $description]
        );
    }
}
