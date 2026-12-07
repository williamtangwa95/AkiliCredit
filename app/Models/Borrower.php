<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrower extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'group_id',
        'group_role',
        'first_name',
        'middle_name',
        'last_name',
        'full_name',
        'nickname',
        'marital_status',
        'housing_status',
        'phone_number',
        'email',
        'national_id_nin',
        'physical_address',
        'collateral_description',
        'id_document_pdf',
        'local_gov_letter_pdf',
        'loan_application_form_pdf',
        'guarantor_borrower_id',
        'guarantor_name',
        'guarantor_phone',
        'guarantor_id_number',
        'guarantor_collateral',
        'guarantor_attachment_pdf',
        'status',
        'notes',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function guarantorBorrower(): BelongsTo
    {
        return $this->belongsTo(Borrower::class, 'guarantor_borrower_id');
    }

    public function guaranteedBorrowers(): HasMany
    {
        return $this->hasMany(Borrower::class, 'guarantor_borrower_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(CustomLoan::class, 'borrower_id');
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        if ($user->business_id) {
            return $query->where('business_id', $user->business_id);
        }

        return $query;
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
