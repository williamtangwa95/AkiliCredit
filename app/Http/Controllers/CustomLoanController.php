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

        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50, 100, 500]) ? (int) $request->input('per_page') : 500;
        $loans = $query->paginate($perPage)->withQueryString();

        $user = $request->user();
        $borrowers = Borrower::forUser($user)
            ->where('status', 'Active')
            ->with('group')
            ->withSum(['loans as open_debt' => fn ($q) => $q->where('status', '!=', 'Completed')->where('remaining_balance', '>', 0)], 'remaining_balance')
            ->orderBy('full_name')
            ->get();
        $borrowerGroupMap = $borrowers->mapWithKeys(fn ($b) => [$b->id => $b->group_id]);
        $borrowerOpenDebtMap = $borrowers
            ->filter(fn ($b) => (float) ($b->open_debt ?? 0) > 0)
            ->mapWithKeys(fn ($b) => [$b->id => ['name' => $b->full_name, 'debt' => (float) $b->open_debt]]);
        $preventMultipleLoans = (bool) CompanySetting::current()->prevent_multiple_active_loans;
        $groupMembersMap = Borrower::forUser($user)
            ->whereNotNull('group_id')
            ->orderBy('full_name')
            ->get(['id', 'group_id', 'full_name', 'phone_number', 'national_id_nin'])
            ->groupBy('group_id');
        $activeLoans = CustomLoan::with(['borrower', 'installments'])
            ->where('status', 'Active')
            ->when($user && $user->business_id, fn ($q) => $q->whereHas('borrower', fn ($bq) => $bq->where('business_id', $user->business_id)))
            ->orderByDesc('id')
            ->get();

        return view('custom_loans.index', compact(
            'loans',
            'borrowers',
            'borrowerGroupMap',
            'borrowerOpenDebtMap',
            'preventMultipleLoans',
            'groupMembersMap',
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
        $user = $request->user();
        $borrowerId = $request->input('borrower_id');
        $selectedBorrower = $borrowerId ? Borrower::find($borrowerId) : null;

        $borrowers = Borrower::forUser($user)
            ->where('status', 'Active')
            ->with('group')
            ->withSum(['loans as open_debt' => fn ($q) => $q->where('status', '!=', 'Completed')->where('remaining_balance', '>', 0)], 'remaining_balance')
            ->orderBy('full_name')
            ->get();

        $borrowerGroupMap = $borrowers->mapWithKeys(fn ($b) => [$b->id => $b->group_id]);
        $borrowerOpenDebtMap = $borrowers
            ->filter(fn ($b) => (float) ($b->open_debt ?? 0) > 0)
            ->mapWithKeys(fn ($b) => [$b->id => ['name' => $b->full_name, 'debt' => (float) $b->open_debt]]);
        $preventMultipleLoans = (bool) CompanySetting::current()->prevent_multiple_active_loans;

        $groupMembersMap = Borrower::forUser($user)
            ->whereNotNull('group_id')
            ->orderBy('full_name')
            ->get(['id', 'group_id', 'full_name', 'phone_number', 'national_id_nin'])
            ->groupBy('group_id');

        return view('custom_loans.create', compact(
            'borrowers',
            'selectedBorrower',
            'borrowerGroupMap',
            'borrowerOpenDebtMap',
            'preventMultipleLoans',
            'groupMembersMap'
        ));
    }

    public function store(Request $request)
    {
        // Strip commas from numeric inputs
        foreach (['principal_amount', 'interest_rate', 'total_payable_amount', 'interest_amount', 'application_fee'] as $field) {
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
            'principal_amount' => 'required|numeric|min:50000',
            'interest_rate' => 'nullable|numeric|min:0|max:500',
            'application_fee' => 'nullable|numeric|min:0',
            'application_fee_paid' => 'nullable|boolean',
            'application_fee_payment_method' => 'nullable|string|max:50',
            'total_payable_amount' => 'required|numeric|min:50000',
            'start_date' => 'required|date',
            'maturity_date' => 'required|date|after_or_equal:start_date',
            'installment_frequency' => 'required|in:Daily,Weekly,Bi-Weekly,Monthly,Lump Sum',
            'total_installments' => 'required|integer|min:1|max:120',
            'notification_target' => 'required|in:lender_only,borrower_only,both',
            'send_sms_reminders' => 'nullable|boolean',
            'send_email_reminders' => 'nullable|boolean',
            'purpose_description' => 'nullable|string',
            'collateral_description' => 'nullable|string|max:2000',
            'contract_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'loan_application_form_pdf' => 'nullable|file|mimes:pdf|max:5120',
            'guarantor_borrower_id' => 'nullable|exists:borrowers,id',
            'guarantor_name' => 'nullable|string|max:255',
            'guarantor_phone' => 'nullable|string|max:30',
            'guarantor_id_number' => 'nullable|string|max:50',
            'guarantor_collateral' => 'nullable|string|max:2000',
            'guarantor_attachment_pdf' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $borrower = Borrower::with('group')->findOrFail($validated['borrower_id']);

        if (CompanySetting::current()->require_min_group_members_for_loan) {
            if (!$borrower->group) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'borrower_id' => 'Mkopaji lazima awe kwenye kikundi chenye angalau wanachama 5 ili kupata mkopo.',
                ]);
            }

            $minRequired = max(5, (int) $borrower->group->min_members);
            $memberCount = $borrower->group->borrowers()->count();

            if ($memberCount < $minRequired) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'borrower_id' => "Kikundi '{$borrower->group->name}' kina wanachama {$memberCount} tu. Lazima kikundi kiwe na angalau wanachama {$minRequired} ili mwanachama aweze kupata mkopo.",
                ]);
            }
        }

        if (CompanySetting::current()->prevent_multiple_active_loans) {
            $openDebt = (float) $borrower->loans()
                ->where('status', '!=', 'Completed')
                ->where('remaining_balance', '>', 0)
                ->sum('remaining_balance');

            if ($openDebt > 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'borrower_id' => "Mkopaji {$borrower->full_name} bado anadaiwa deni la kiasi cha TZS " . number_format($openDebt) . ". Atatakiwa kulimaliza (clear) kwanza ili kupata mkopo mpya.",
                ]);
            }
        }

        if (!empty($validated['guarantor_borrower_id'])) {
            if ((int) $validated['guarantor_borrower_id'] === (int) $borrower->id) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'guarantor_borrower_id' => 'Mkopaji hawezi kujidhamini mwenyewe.',
                ]);
            }
            $guarantorBorrower = Borrower::findOrFail($validated['guarantor_borrower_id']);
            if ($borrower->group_id && (int) $guarantorBorrower->group_id !== (int) $borrower->group_id) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'guarantor_borrower_id' => 'Mdhamini lazima awe kwenye kikundi kimoja na mkopaji.',
                ]);
            }
        }

        if ($request->hasFile('contract_attachment')) {
            $validated['contract_attachment_path'] = $request->file('contract_attachment')->store('loan_contracts', 'public');
        }

        if ($request->hasFile('loan_application_form_pdf')) {
            $validated['loan_application_form_pdf'] = $request->file('loan_application_form_pdf')->store('loan_applications', 'local');
        }

        if ($request->hasFile('guarantor_attachment_pdf')) {
            $validated['guarantor_attachment_pdf'] = $request->file('guarantor_attachment_pdf')->store('loan_guarantors', 'local');
        }

        $validated['interest_rate'] = $validated['interest_rate'] ?? 20;
        $validated['application_fee'] = $validated['application_fee'] ?? round((float) $validated['principal_amount'] * 0.05, 2);
        $validated['application_fee_paid'] = $request->has('application_fee_paid')
            ? $request->boolean('application_fee_paid')
            : true;
        $validated['application_fee_payment_method'] = $validated['application_fee_payment_method'] ?? 'Cash';
        $validated['application_fee_paid_at'] = $validated['application_fee_paid'] ? now() : null;

        $validated['send_sms_reminders'] = $request->boolean('send_sms_reminders');
        $validated['send_email_reminders'] = $request->boolean('send_email_reminders');

        $loan = $this->loanService->createLoan($validated, Auth::id());

        return redirect()->route('custom-loans.show', $loan)
            ->with('success', "Deni la mkopaji {$loan->loan_code} limesajiliwa kikamilifu pamoja na ratiba ya awamu {$loan->total_installments}.");
    }

    public function show(CustomLoan $customLoan)
    {
        $customLoan->load(['borrower.group', 'guarantorBorrower', 'installments.payments', 'payments.user', 'user']);
        return view('custom_loans.show', ['loan' => $customLoan]);
    }

    public function downloadGuarantorAttachment(CustomLoan $customLoan)
    {
        if (empty($customLoan->guarantor_attachment_pdf) || !\Illuminate\Support\Facades\Storage::disk('local')->exists($customLoan->guarantor_attachment_pdf)) {
            abort(404, 'Kiambatanisho cha mdhamini hakikupatikana.');
        }

        return \Illuminate\Support\Facades\Storage::disk('local')->response(
            $customLoan->guarantor_attachment_pdf,
            "loan_guarantor_{$customLoan->loan_code}.pdf",
            ['Content-Type' => 'application/pdf']
        );
    }

    public function downloadApplicationForm(CustomLoan $customLoan)
    {
        if (empty($customLoan->loan_application_form_pdf) || !\Illuminate\Support\Facades\Storage::disk('local')->exists($customLoan->loan_application_form_pdf)) {
            abort(404, 'Fomu ya kuombea mkopo haikupatikana.');
        }

        return \Illuminate\Support\Facades\Storage::disk('local')->response(
            $customLoan->loan_application_form_pdf,
            "loan_application_{$customLoan->loan_code}.pdf",
            ['Content-Type' => 'application/pdf']
        );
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

    public function downloadSummaryPdf(CustomLoan $customLoan)
    {
        $customLoan->load(['borrower.group', 'guarantorBorrower', 'installments', 'payments.user', 'user']);
        $company = CompanySetting::current();
        $businessName = Auth::user()?->business?->name ?: ($company->company_name ?: 'AkiliCredit System');

        $pdf = Pdf::loadView('reports.loan_summary_pdf', [
            'loan' => $customLoan,
            'company' => $company,
            'businessName' => $businessName,
            'isWord' => false,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("Muhtasari-Mkopo-{$customLoan->loan_code}.pdf");
    }

    public function downloadSummaryWord(CustomLoan $customLoan)
    {
        $customLoan->load(['borrower.group', 'guarantorBorrower', 'installments', 'payments.user', 'user']);
        $company = CompanySetting::current();
        $businessName = Auth::user()?->business?->name ?: ($company->company_name ?: 'AkiliCredit System');

        $html = view('reports.loan_summary_pdf', [
            'loan' => $customLoan,
            'company' => $company,
            'businessName' => $businessName,
            'isWord' => true,
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Muhtasari-Mkopo-' . $customLoan->loan_code . '.doc"',
        ]);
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
