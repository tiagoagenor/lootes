<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Broker extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'cpf',
        'rg',
        'birth_date',
        'gender',
        'email',
        'phone',
        'whatsapp',
        'address',
        'creci',
        'hire_date',
        'base_salary',
        'commission_rate',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function getTotalSalesAttribute(): float
    {
        return $this->sales()->where('sales.status', 'completed')->sum('sale_value');
    }

    public function getTotalCommissionsAttribute(): float
    {
        return $this->sales()->where('sales.status', 'completed')->sum('commission_value');
    }

    public function getSalesCountAttribute(): int
    {
        return $this->sales()->where('sales.status', 'completed')->count();
    }
}
