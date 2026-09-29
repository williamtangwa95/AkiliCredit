<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use App\Models\CompanySetting;
use App\Models\CustomLoan;
use App\Services\CustomLoanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomLoanController extends Controller
{
    public function __construct(
        protected CustomLoanService $loanService
    ) {}

    public function index(Request $request)
    {
        $query = CustomLoan::with(['borrower', 'installments'])->latest('start_date');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('loan_code', 'like', "%{$search}%")
                  ->orWhere('purpose_description', 'like', "%{$search}%")
                  ->orWhereHas('borrower', function ($bq) use ($search) {
                      $bq->where('full_name', 'like', "%{$search}%")
                         ->orWhere('phone_number', 'like', "%{$search}%");
                  });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $isFiltered = $request->filled('search') || $request->filled('status');

        $totalAmount = (clone $query)->sum('total_payable_amount');
        $paidAmount = (clone $query)->sum('total_paid_amount');
        $remainingBalance = (clone $query)->sum('remaining_balance');

        $overallTotalAmount = CustomLoan::sum('total_payable_amount');
        $overallPaidAmount = CustomLoan::sum('total_paid_amount');
        $overallRemainingBalance = CustomLoan::sum('remaining_balance');

        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50, 100]) ? (int) $request->input('per_page') : 10;
        $loans = $query->paginate($perPage)->withQueryString();

        $borrowers = Borrower::where('status', 'Active')->orderBy('full_name')->get();
        $activeLoans = CustomLoan::with('borrower')->where('status', 'Active')->get();

        return view('custom_loans.index', compact(
            'loans',
            'borrowers',
            'activeLoans',
            'totalAmount',
            'paidAmount',
            'remainingBalance',
            'overallTotalAmount',
            'overallPaidAmount',
            'overallRemainingBalance',
            'isFiltered'
        ));
    }

    public function create(Request $request)
    {
        $borrowerId = $request->input('borrower_id');
        $selectedBorrower = $borrowerId ? Borrower::find($borrowerId) : null;
        $borrowers = Borrower::where('status', 'Active')->orderBy('full_name')->get();

        return view('custom_loans.create', compact('borrowers', 'selectedBorrower'));
    }

    public function store(Request $request)
    {
        // Strip commas from numeric inputs
        foreach (['principal_amount', 'total_payable_amount', 'interest_amount'] as $field) {
            if ($request->filled($field)) {
                $request->merge([$field => str_replace(',', '', (string) $request->input($field))]);
            }
        }

        // Normalize notification_target if sent in Title Case or with spaces
        if ($target = $request->input('notification_target')) {
            $normalized = match (strtolower(trim($target))) {
                'both', 'wote' => 'both',
                'lender only', 'lender_only', 'mkopeshaji tu' => 'lender_only',
                'borrower only', 'borrower_only', 'mkopaji tu' => 'borrower_only',
                default => strtolower(str_replace(' ', '_', trim($target))),
            };
            $request->merge(['notification_target' => $normalized]);
        }

        // Auto-calculate maturity_date if missing
        if (!$request->filled('maturity_date') && $request->filled('start_date') && $request->filled('total_installments')) {
            try {
                $startDate = \Carbon\Carbon::parse($request->input('start_date'));
                $frequency = $request->input('installment_frequency', 'Monthly');
                $installments = max(1, (int) $request->input('total_installments', 1));

                $maturityDate = match ($frequency) {
                    'Daily' => $startDate->copy()->addDays($installments),
                    'Weekly' => $startDate->copy()->addWeeks($installments),
                    'Bi-Weekly' => $startDate->copy()->addWeeks($installments * 2),
                    'Monthly' => $startDate->copy()->addMonths($installments),
                    'Lump Sum' => $startDate->copy()->addMonths($installments),
                    default => $startDate->copy()->addMonths($installments),
                };

                $request->merge(['maturity_date' => $maturityDate->format('Y-m-d')]);
            } catch (\Exception $e) {
                // Keep original input for validation
            }
        }

        $validated = $request->validate([
            'borrower_id' => 'required|exists:borrowers,id',
            'principal_amount' => 'required|numeric|min:1000',
            'total_payable_amount' => 'required|numeric|min:1000',
            'start_date' => 'required|date',
            'maturity_date' => 'required|date|after_or_equal:start_date',
            'installment_frequency' => 'required|in:Daily,Weekly,Bi-Weekly,Monthly,Lump Sum',
            'total_installments' => 'required|integer|min:1|max:120',
            'notification_target' => 'required|in:lender_only,borrower_only,both',
            'send_sms_reminders' => 'nullable|boolean',
            'send_email_reminders' => 'nullable|boolean',
            'purpose_description' => 'nullable|string',
            'contract_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('contract_attachment')) {
            $validated['contract_attachment_path'] = $request->file('contract_attachment')->store('loan_contracts', 'public');
        }

        $validated['send_sms_reminders'] = $request->boolean('send_sms_reminders');
        $validated['send_email_reminders'] = $request->boolean('send_email_reminders');

        $loan = $this->loanService->createLoan($validated, Auth::id());

        return redirect()->route('custom-loans.show', $loan)
            ->with('success', "Deni la mkopaji {$loan->loan_code} limesajiliwa kikamilifu pamoja na ratiba ya awamu {$loan->total_installments}.");
    }

    public function show(CustomLoan $customLoan)
    {
        $customLoan->load(['borrower', 'installments.payments', 'payments.user', 'user']);
        return view('custom_loans.show', ['loan' => $customLoan]);
    }

    public function sendManualReminder(CustomLoan $customLoan)
    {
        $installment = $customLoan->next_pending_installment;
        if (!$installment) {
            return back()->with('error', 'Hakuna awamu ya deni inayodaiwa.');
        }

        $borrower = $customLoan->borrower;
        $setting = CompanySetting::current();
        $target = $customLoan->notification_target;

        $message = sprintf(
            "Ndugu %s, Ukumbusho wa deni %s: Awamu #%d ya TZS %s inatakiwa kulipwa kufikia %s. Salio lote: TZS %s. %s",
            $borrower->full_name,
            $customLoan->loan_code,
            $installment->installment_number,
            number_format($installment->remaining_amount),
            \Carbon\Carbon::parse($installment->due_date)->format('d/m/Y'),
            number_format($customLoan->remaining_balance),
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

        if (empty($phones)) {
            return back()->with('error', 'Hakuna namba ya simu iliyopatikana kwa ajili ya kutuma SMS.');
        }

        $res = app(\App\Services\BeemSmsService::class)->sendSms($phones, $message);

        if ($res['success']) {
            $installment->update(['last_reminder_sent_at' => now()]);
            return back()->with('success', 'SMS ya ukumbusho imetumwa kikamilifu kwa: ' . implode(', ', $phones));
        }

        return back()->with('error', 'SMS haijatumwa: ' . ($res['message'] ?? 'Hitilafu ya mtandao.'));
    }

    public function downloadStatement(CustomLoan $customLoan)
    {
        $customLoan->load(['borrower', 'installments', 'payments']);
        $company = CompanySetting::current();

        $pdf = Pdf::loadView('reports.custom_loan_statement_pdf', compact('customLoan', 'company'));
        return $pdf->download('Loan-Statement-' . $customLoan->loan_code . '.pdf');
    }

    public function destroy(CustomLoan $customLoan)
    {
        $code = $customLoan->loan_code;

        \Illuminate\Support\Facades\DB::transaction(function () use ($customLoan) {
            $customLoan->payments()->delete();
            $customLoan->installments()->delete();
            $customLoan->delete();
        });

        return redirect()->route('custom-loans.index')
            ->with('success', "Mkopo {$code} umefutwa kikamilifu.");
    }
}
