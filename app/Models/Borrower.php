<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrower extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'phone_number',
        'email',
        'national_id_nin',
        'physical_address',
        'guarantor_name',
        'guarantor_phone',
        'status',
        'notes',
    ];

    public function loans(): HasMany
    {
        return $this->hasMany(CustomLoan::class, 'borrower_id');
    }

    public function getTotalBorrowedAttribute(): float
    {
        return (float) $this->loans()->sum('total_payable_amount');
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) $this->loans()->sum('total_paid_amount');
    }

    public function getRemainingBalanceAttribute(): float
    {
        return (float) $this->loans()->sum('remaining_balance');
    }

    public function getActiveLoansCountAttribute(): int
    {
        return $this->loans()->where('status', 'Active')->count();
    }
}
