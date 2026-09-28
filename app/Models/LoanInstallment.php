<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'custom_loan_id',
        'installment_number',
        'due_date',
        'amount_due',
        'amount_paid',
        'remaining_amount',
        'status', // 'Pending', 'Partial', 'Paid', 'Overdue'
        'last_reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'amount_due' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
            'last_reminder_sent_at' => 'datetime',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(CustomLoan::class, 'custom_loan_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(LoanPayment::class, 'loan_installment_id');
    }

    public function getDaysUntilDueAttribute(): int
    {
        return Carbon::now()->startOfDay()->diffInDays(Carbon::parse($this->due_date)->startOfDay(), false);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'Paid' && $this->days_until_due < 0;
    }
}
