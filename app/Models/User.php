<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
        'role',
        'cpf',
        'rg',
        'birth_date',
        'gender',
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

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'hire_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class, 'broker_id');
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBroker(): bool
    {
        return $this->role === 'broker';
    }

    public function isViewer(): bool
    {
        return $this->role === 'viewer';
    }

    public function getTotalSalesAttribute(): float
    {
        return $this->sales()->where('status', 'completed')->sum('sale_value');
    }

    public function getTotalCommissionsAttribute(): float
    {
        return $this->sales()->where('status', 'completed')->sum('commission_value');
    }

    public function getSalesCountAttribute(): int
    {
        return $this->sales()->where('status', 'completed')->count();
    }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin' => 'Administrador',
            'broker' => 'Corretor',
            'viewer' => 'Visualizador',
            default => 'Indefinido'
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_active ? 'Ativo' : 'Inativo';
    }

    public function getStatusColorAttribute(): string
    {
        return $this->is_active ? 'green' : 'red';
    }

    public function assignedProjects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }
}
