<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Company extends Model
{
    protected $fillable = [
        'name',
        'cnpj',
        'email',
        'phone',
        'address',
        'logo',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(CompanySetting::class);
    }

    public function paymentTypes(): HasMany
    {
        return $this->hasMany(PaymentType::class);
    }

    /**
     * Get a setting value for this company
     */
    public function getSetting($key, $default = null)
    {
        return CompanySetting::getValue($this->id, $key, $default);
    }

    /**
     * Set a setting value for this company
     */
    public function setSetting($key, $value, $description = null)
    {
        return CompanySetting::setValue($this->id, $key, $value, $description);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function brokers(): HasMany
    {
        return $this->hasMany(Broker::class);
    }

    public function lots(): HasManyThrough
    {
        return $this->hasManyThrough(Lot::class, Project::class);
    }

    public function sales()
    {
        return Sale::whereHas('lot.project', function($query) {
            $query->where('company_id', $this->id);
        });
    }
}
