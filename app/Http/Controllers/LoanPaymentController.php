<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\CustomLoan;
use App\Models\LoanPayment;
use App\Services\CustomLoanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanPaymentController extends Controller
{
    public function __construct(
        protected CustomLoanService $loanService
    ) {}

    public function create(Request $request)
    {
        $loanId = $request->input('loan_id');
        $selectedLoan = $loanId ? CustomLoan::with(['borrower', 'installments'])->findOrFail($loanId) : null;
        $activeLoans = CustomLoan::with('borrower')->where('status', 'Active')->get();

        return view('loan_payments.create', compact('selectedLoan', 'activeLoans'));
    }

    public function store(Request $request)
    {
        if ($request->filled('amount')) {
            $request->merge(['amount' => str_replace(',', '', (string) $request->input('amount'))]);
        }

        $loan = CustomLoan::findOrFail($request->custom_loan_id);

        $validated = $request->validate([
            'custom_loan_id' => 'required|exists:custom_loans,id',
            'loan_installment_id' => 'nullable|exists:loan_installments,id',
            'amount' => 'required|numeric|min:100|max:' . $loan->remaining_balance,
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:50',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'receipt_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'amount.max' => 'Kiasi cha malipo hakiwezi kuzidi salio la mkopo (TZS ' . number_format($loan->remaining_balance) . ').',
        ]);

        if ($request->hasFile('receipt_attachment')) {
            $validated['receipt_attachment_path'] = $request->file('receipt_attachment')->store('loan_receipts', 'public');
        }

        $payment = $this->loanService->recordPayment($loan, $validated, Auth::id());

        return redirect()->route('custom-loans.show', $loan)
            ->with('success', "Malipo ya TZS " . number_format($payment->amount) . " yamerekodiwa na risiti #{$payment->receipt_number} imezalishwa.");
    }

    public function downloadReceipt(LoanPayment $loanPayment)
    {
        $loanPayment->load(['loan.borrower', 'user']);
        $company = CompanySetting::current();

        $pdf = Pdf::loadView('reports.loan_receipt_pdf', [
            'payment' => $loanPayment,
            'company' => $company,
        ]);

        return $pdf->download("Receipt-{$loanPayment->receipt_number}.pdf");
    }

    public function destroy(LoanPayment $loanPayment)
    {
        $amount = number_format($loanPayment->amount);
        $receipt = $loanPayment->receipt_number;
        $loan = $loanPayment->loan;

        $this->loanService->deletePayment($loanPayment);

        return redirect()->route('custom-loans.show', $loan)
            ->with('success', "Malipo ya TZS {$amount} (Risiti #{$receipt}) yamefutwa. Deni limerejeshwa kikamilifu.");
    }
}
