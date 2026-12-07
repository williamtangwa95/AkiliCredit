<?php

namespace App\Services;

use App\Models\CompanySetting;
use App\Models\CustomLoan;
use App\Models\LoanInstallment;
use App\Models\LoanPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CustomLoanService
{
    public function __construct(
        protected BeemSmsService $smsService
    ) {}

    /**
     * Generate unique loan reference code.
     */
    public function generateLoanCode(): string
    {
        $prefix = 'LN-' . date('Ym') . '-';
        $latest = CustomLoan::where('loan_code', 'like', $prefix . '%')->latest('id')->first();

        if ($latest) {
            $number = (int) substr($latest->loan_code, -4) + 1;
        } else {
            $number = 1;
        }

        return $prefix . str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Create a new Custom Loan and generate its installment schedule.
     */
    public function createLoan(array $data, int $userId): CustomLoan
    {
        return DB::transaction(function () use ($data, $userId) {
            $principal = (float) $data['principal_amount'];
            $totalPayable = (float) ($data['total_payable_amount'] ?? $principal);
            $totalInstallments = max(1, (int) ($data['total_installments'] ?? 1));
            $installmentAmount = round($totalPayable / $totalInstallments, 2);

            $loan = CustomLoan::create([
                'loan_code' => $this->generateLoanCode(),
                'borrower_id' => $data['borrower_id'],
                'guarantor_borrower_id' => $data['guarantor_borrower_id'] ?? null,
                'user_id' => $userId,
                'principal_amount' => $principal,
                'interest_rate' => (float) ($data['interest_rate'] ?? 20.00),
                'application_fee' => (float) ($data['application_fee'] ?? round($principal * 0.05, 2)),
                'application_fee_paid' => (bool) ($data['application_fee_paid'] ?? true),
                'application_fee_payment_method' => $data['application_fee_payment_method'] ?? 'Cash',
                'application_fee_paid_at' => $data['application_fee_paid_at'] ?? now(),
                'total_payable_amount' => $totalPayable,
                'total_paid_amount' => 0.00,
                'remaining_balance' => $totalPayable,
                'start_date' => $data['start_date'],
                'maturity_date' => $data['maturity_date'],
                'installment_frequency' => $data['installment_frequency'] ?? 'Monthly',
                'total_installments' => $totalInstallments,
                'installment_amount' => $installmentAmount,
                'notification_target' => $data['notification_target'] ?? 'both',
                'send_sms_reminders' => $data['send_sms_reminders'] ?? true,
                'send_email_reminders' => $data['send_email_reminders'] ?? true,
                'status' => 'Active',
                'purpose_description' => $data['purpose_description'] ?? null,
                'collateral_description' => $data['collateral_description'] ?? null,
                'contract_attachment_path' => $data['contract_attachment_path'] ?? null,
                'loan_application_form_pdf' => $data['loan_application_form_pdf'] ?? null,
                'guarantor_name' => $data['guarantor_name'] ?? null,
                'guarantor_phone' => $data['guarantor_phone'] ?? null,
                'guarantor_id_number' => $data['guarantor_id_number'] ?? null,
                'guarantor_collateral' => $data['guarantor_collateral'] ?? null,
                'guarantor_attachment_pdf' => $data['guarantor_attachment_pdf'] ?? null,
            ]);

            // Generate Installment Schedule
            $startDate = Carbon::parse($loan->start_date);
            $maturityDate = Carbon::parse($loan->maturity_date);
            $frequency = $loan->installment_frequency;

            $runningTotal = 0.00;

            for ($i = 1; $i <= $totalInstallments; $i++) {
                // Calculate installment due date
                if ($totalInstallments === 1) {
                    $dueDate = $maturityDate;
                    $currentInstallmentAmount = $totalPayable;
                } else {
                    $dueDate = match ($frequency) {
                        'Daily' => $startDate->copy()->addDays($i),
                        'Weekly' => $startDate->copy()->addWeeks($i),
                        'Bi-Weekly' => $startDate->copy()->addWeeks($i * 2),
                        'Monthly' => $startDate->copy()->addMonthsNoOverflow($i),
                        default => $startDate->copy()->addDays(round($startDate->diffInDays($maturityDate) / $totalInstallments * $i)),
                    };

                    if ($dueDate->isAfter($maturityDate)) {
                        $dueDate = $maturityDate->copy();
                    }

                    // Adjust final installment rounding
                    if ($i === $totalInstallments) {
                        $currentInstallmentAmount = round($totalPayable - $runningTotal, 2);
                    } else {
                        $currentInstallmentAmount = $installmentAmount;
                        $runningTotal += $currentInstallmentAmount;
                    }
                }

                LoanInstallment::create([
                    'custom_loan_id' => $loan->id,
                    'installment_number' => $i,
                    'due_date' => $dueDate->format('Y-m-d'),
                    'amount_due' => $currentInstallmentAmount,
                    'amount_paid' => 0.00,
                    'remaining_amount' => $currentInstallmentAmount,
                    'status' => 'Pending',
                ]);
            }

            return $loan->fresh(['borrower', 'installments']);
        });
    }

    /**
     * Record a payment against a loan and apply it to pending installments.
     */
    public function recordPayment(CustomLoan $loan, array $data, int $userId): LoanPayment
    {
        return DB::transaction(function () use ($loan, $data, $userId) {
            $paymentAmount = (float) $data['amount'];
            $receiptNumber = 'RCP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

            $payment = LoanPayment::create([
                'receipt_number' => $receiptNumber,
                'custom_loan_id' => $loan->id,
                'loan_installment_id' => $data['loan_installment_id'] ?? null,
                'user_id' => $userId,
                'amount' => $paymentAmount,
                'payment_date' => $data['payment_date'] ?? date('Y-m-d'),
                'payment_method' => $data['payment_method'] ?? 'Cash',
                'reference_number' => $data['reference_number'] ?? null,
                'receipt_attachment_path' => $data['receipt_attachment_path'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            // Apply payment to installments (FIFO if not specific)
            $unpaidAmount = $paymentAmount;
            $targetInstallmentId = $data['loan_installment_id'] ?? null;

            $installmentsQuery = $loan->installments()->where('status', '!=', 'Paid');
            if ($targetInstallmentId) {
                $installmentsQuery->where('id', $targetInstallmentId);
            }
            $installments = $installmentsQuery->orderBy('installment_number', 'asc')->get();

            foreach ($installments as $installment) {
                if ($unpaidAmount <= 0) {
                    break;
                }

                $needed = (float) $installment->remaining_amount;
                if ($unpaidAmount >= $needed) {
                    $installment->amount_paid += $needed;
                    $installment->remaining_amount = 0;
                    $installment->status = 'Paid';
                    $installment->save();
                    $unpaidAmount -= $needed;
                } else {
                    $installment->amount_paid += $unpaidAmount;
                    $installment->remaining_amount -= $unpaidAmount;
                    $installment->status = 'Partial';
                    $installment->save();
                    $unpaidAmount = 0;
                }
            }

            // Recalculate Loan overall totals
            $totalPaid = (float) $loan->payments()->sum('amount');
            $remainingBalance = max(0, (float) ($loan->total_payable_amount - $totalPaid));
            $loanStatus = $remainingBalance <= 0 ? 'Completed' : 'Active';

            $loan->update([
                'total_paid_amount' => $totalPaid,
                'remaining_balance' => $remainingBalance,
                'status' => $loanStatus,
            ]);

            // Dispatch payment confirmation notifications
            $this->sendPaymentConfirmationNotification($loan, $payment);

            return $payment;
        });
    }

    /**
     * Delete a payment and restore/recalculate loan balance and installment statuses.
     */
    public function deletePayment(LoanPayment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $loan = $payment->loan;

            // Remove receipt file if stored
            if ($payment->receipt_attachment_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($payment->receipt_attachment_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($payment->receipt_attachment_path);
            }

            // Delete payment record
            $payment->delete();

            // Recalculate full loan and installment states from remaining payments
            $this->recalculateLoanState($loan);
        });
    }

    /**
     * Re-apply all remaining payments in order to rebuild correct installment amounts and loan totals.
     */
    public function recalculateLoanState(CustomLoan $loan): void
    {
        // 1. Reset all installments to initial unpaid state
        foreach ($loan->installments as $installment) {
            $installment->update([
                'amount_paid' => 0.00,
                'remaining_amount' => $installment->amount_due,
                'status' => 'Pending',
            ]);
        }

        // 2. Fetch remaining payments chronologically
        $remainingPayments = $loan->payments()->orderBy('payment_date', 'asc')->orderBy('id', 'asc')->get();

        // 3. Re-apply payments to installments
        foreach ($remainingPayments as $payment) {
            $unpaidAmount = (float) $payment->amount;

            $installments = $loan->installments()->where('status', '!=', 'Paid')->orderBy('installment_number', 'asc')->get();

            foreach ($installments as $installment) {
                if ($unpaidAmount <= 0) {
                    break;
                }

                $needed = (float) $installment->remaining_amount;
                if ($needed <= 0) {
                    continue;
                }

                if ($unpaidAmount >= $needed) {
                    $installment->amount_paid += $needed;
                    $installment->remaining_amount = 0;
                    $installment->status = 'Paid';
                    $installment->save();
                    $unpaidAmount -= $needed;
                } else {
                    $installment->amount_paid += $unpaidAmount;
                    $installment->remaining_amount -= $unpaidAmount;
                    $installment->status = 'Partial';
                    $installment->save();
                    $unpaidAmount = 0;
                }
            }
        }

        // 4. Update loan totals
        $totalPaid = (float) $loan->payments()->sum('amount');
        $remainingBalance = max(0, (float) ($loan->total_payable_amount - $totalPaid));
        $loanStatus = $remainingBalance <= 0 ? 'Completed' : 'Active';

        $loan->update([
            'total_paid_amount' => $totalPaid,
            'remaining_balance' => $remainingBalance,
            'status' => $loanStatus,
        ]);
    }

    /**
     * Send payment receipt notifications to configured targets.
     */
    public function sendPaymentConfirmationNotification(CustomLoan $loan, LoanPayment $payment): void
    {
        $borrower = $loan->borrower;
        $setting = CompanySetting::current();
        $target = $loan->notification_target; // 'lender_only', 'borrower_only', 'both'

        $smsMessage = sprintf(
            "Uthibitisho: Malipo ya TZS %s kwa deni %s yamepokelewa (%s). Salio lililobakia ni TZS %s. Asante. %s",
            number_format($payment->amount),
            $loan->loan_code,
            $payment->receipt_number,
            number_format($loan->remaining_balance),
            $setting->company_name
        );

        $phonesToSend = [];

        if (in_array($target, ['borrower_only', 'both']) && !empty($borrower->phone_number)) {
            $phonesToSend[] = $borrower->phone_number;
        }

        if (in_array($target, ['lender_only', 'both'])) {
            $adminPhone = $setting->notification_receiver_phone ?: $setting->phone;
            if ($adminPhone) {
                $phonesToSend[] = $adminPhone;
            }
        }

        if (!empty($phonesToSend)) {
            $this->smsService->sendSms($phonesToSend, $smsMessage);
        }
    }

    /**
     * Scan upcoming installments and dispatch reminders.
     */
    public function sendUpcomingInstallmentReminders(): int
    {
        $setting = CompanySetting::current();
        $targetDate = Carbon::today()->addDays(3)->format('Y-m-d');
        $tomorrowDate = Carbon::tomorrow()->format('Y-m-d');
        $todayDate = Carbon::today()->format('Y-m-d');

        $installments = LoanInstallment::with(['loan.borrower', 'loan.user'])
            ->whereIn('due_date', [$targetDate, $tomorrowDate, $todayDate])
            ->whereIn('status', ['Pending', 'Partial'])
            ->whereHas('loan', function ($q) {
                $q->where('status', 'Active');
            })
            ->get();

        $sentCount = 0;

        foreach ($installments as $installment) {
            $loan = $installment->loan;
            $borrower = $loan->borrower;
            $target = $loan->notification_target;

            $message = sprintf(
                "Ndugu %s, Kumbukumbu ya deni %s: Awamu #%d ya TZS %s inatakiwa kulipwa kabla ya %s. Salio lote lililobaki ni TZS %s. %s",
                $borrower->full_name,
                $loan->loan_code,
                $installment->installment_number,
                number_format($installment->remaining_amount),
                Carbon::parse($installment->due_date)->format('d/m/Y'),
                number_format($loan->remaining_balance),
                $setting->company_name
            );

            $phones = [];

            if (in_array($target, ['borrower_only', 'both']) && !empty($borrower->phone_number)) {
                $phones[] = $borrower->phone_number;
            }

            if (in_array($target, ['lender_only', 'both'])) {
                $adminPhone = $setting->notification_receiver_phone ?: $setting->phone;
                if ($adminPhone) {
                    $phones[] = $adminPhone;
                }
            }

            if (!empty($phones)) {
                $this->smsService->sendSms($phones, $message);
                $installment->update(['last_reminder_sent_at' => now()]);
                $sentCount++;
            }
        }

        return $sentCount;
    }
}
