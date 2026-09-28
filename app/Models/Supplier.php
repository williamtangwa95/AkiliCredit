<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'company',
        'company_description',
        'address',
        'account_number',
        'phone',
        'email',
        'tin_number',
        'status',
    ];

    public function debts(): HasMany
    {
        return $this->hasMany(Debt::class, 'supplier_id');
    }

    public function getTotalDebtAttribute(): float
    {
        return (float) $this->debts()->sum('total_amount');
    }

    public function getRemainingDebtAttribute(): float
    {
        return (float) $this->debts()->sum('remaining_amount');
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) ($this->total_debt - $this->remaining_debt);
    }
}
