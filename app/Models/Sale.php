<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'lot_id',
        'broker_id', // Manter para compatibilidade, mas agora será user_id
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_document',
        'sale_value',
        'commission_value',
        'commission_rate',
        'discount_percentage',
        'discount_value',
        'discount_description',
        'sale_date',
        'down_payment',
        'installments_count',
        'payment_type_id',
        'status',
        'notes',
    ];

    protected $casts = [
        'sale_value' => 'decimal:2',
        'commission_value' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'sale_date' => 'date',
        'down_payment' => 'decimal:2',
        'installments_count' => 'integer',
    ];

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function broker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'broker_id');
    }

    public function paymentType(): BelongsTo
    {
        return $this->belongsTo(PaymentType::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pendente',
            'completed' => 'Concluída',
            'cancelled' => 'Cancelada',
            default => 'Indefinido',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => '#f59e0b',
            'completed' => '#10b981',
            'cancelled' => '#ef4444',
            default => '#64748b',
        };
    }

    public function getFinalSaleValueAttribute(): float
    {
        $discountValue = $this->discount_value ?? 0;
        return $this->sale_value - $discountValue;
    }
}
