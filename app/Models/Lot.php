<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lot extends Model
{
    protected $fillable = [
        'project_id',
        'number',
        'block',
        'status',
        'total_value',
        'area',
        'manual_area',
        'installments_count',
        'down_payment',
        'adjustment_index',
        'annual_interest_rate',
        'polygon_coordinates',
    ];

    protected $casts = [
        'total_value' => 'decimal:2',
        'area' => 'decimal:2',
        'manual_area' => 'decimal:2',
        'down_payment' => 'decimal:2',
        'adjustment_index' => 'decimal:2',
        'annual_interest_rate' => 'decimal:2',
        'polygon_coordinates' => 'array',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function getEffectiveAreaAttribute(): float
    {
        return $this->manual_area ?? $this->area;
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'available' => '#10b981',
            'reserved' => '#f59e0b',
            'sold' => '#64748b',
            default => '#64748b',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'available' => 'Disponível',
            'reserved' => 'Reservado',
            'sold' => 'Vendido',
            default => 'Indefinido',
        };
    }

    public function getPriceAttribute(): float
    {
        return (float) $this->total_value;
    }
}
