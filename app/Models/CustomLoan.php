<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_code',
        'borrower_id',
        'guarantor_borrower_id',
        'user_id',
        'principal_amount',
        'interest_rate',
        'application_fee',
        'application_fee_paid',
        'application_fee_payment_method',
        'application_fee_paid_at',
        'total_payable_amount',
        'total_paid_amount',
        'remaining_balance',
        'start_date',
        'maturity_date',
        'installment_frequency',
        'total_installments',
        'installment_amount',
        'notification_target', // 'lender_only', 'borrower_only', 'both'
        'send_sms_reminders',
        'send_email_reminders',
        'status', // 'Active', 'Completed', 'Overdue', 'Defaulted'
        'purpose_description',
        'collateral_description',
        'contract_attachment_path',
        'loan_application_form_pdf',
        'guarantor_name',
        'guarantor_phone',
        'guarantor_id_number',
        'guarantor_collateral',
        'guarantor_attachment_pdf',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'maturity_date' => 'date',
            'principal_amount' => 'decimal:2',
            'interest_rate' => 'decimal:2',
            'application_fee' => 'decimal:2',
            'application_fee_paid' => 'boolean',
            'application_fee_paid_at' => 'datetime',
            'total_payable_amount' => 'decimal:2',
            'total_paid_amount' => 'decimal:2',
            'remaining_balance' => 'decimal:2',
            'installment_amount' => 'decimal:2',
            'send_sms_reminders' => 'boolean',
            'send_email_reminders' => 'boolean',
        ];
    }

    public function borrower(): BelongsTo
    {
        return $this->belongsTo(Borrower::class, 'borrower_id');
    }

    public function guarantorBorrower(): BelongsTo
    {
        return $this->belongsTo(Borrower::class, 'guarantor_borrower_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function installments(): HasMany
    {
        return $this->hasMany(LoanInstallment::class, 'custom_loan_id')->orderBy('installment_number', 'asc');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(LoanPayment::class, 'custom_loan_id')->orderBy('payment_date', 'desc');
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_payable_amount <= 0) {
            return 100.0;
        }

        return round(($this->total_paid_amount / $this->total_payable_amount) * 100, 1);
    }

    public function getNextPendingInstallmentAttribute(): ?LoanInstallment
    {
        return $this->installments()
            ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
            ->orderBy('due_date', 'asc')
            ->first();
    }

    public function getDaysUntilMaturityAttribute(): int
    {
        return Carbon::now()->startOfDay()->diffInDays(Carbon::parse($this->maturity_date)->startOfDay(), false);
    }
}
