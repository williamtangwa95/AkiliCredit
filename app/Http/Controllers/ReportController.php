<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\CustomLoan;
use App\Models\Debt;
use App\Models\Group;
use App\Models\LoanPayment;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $suppliers = Supplier::orderBy('company')->get();

        $groupsQuery = Group::orderBy('name');
        if ($user && $user->business_id) {
            $groupsQuery->where('business_id', $user->business_id);
        }
        $groups = $groupsQuery->get();

        return view('reports.index', compact('suppliers', 'groups'));
    }

    public function generateSupplierReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,yearly,custom',
            'supplier_id' => 'nullable',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $type = $request->report_type;
        $supplierId = $request->supplier_id;

        $startDate = match ($type) {
            'daily' => $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::today()->startOfDay(),
            'weekly' => $request->start_date ? Carbon::parse($request->start_date)->startOfWeek() : Carbon::now()->startOfWeek(),
            'monthly' => $request->start_date ? Carbon::parse($request->start_date)->startOfMonth() : Carbon::now()->startOfMonth(),
            'yearly' => $request->start_date ? Carbon::parse($request->start_date)->startOfYear() : Carbon::now()->startOfYear(),
            default => $request->start_date ? Carbon::parse($request->start_date) : Carbon::today()->subMonth(),
        };

        $endDate = match ($type) {
            'daily' => $startDate->copy()->endOfDay(),
            'weekly' => $startDate->copy()->endOfWeek(),
            'monthly' => $startDate->copy()->endOfMonth(),
            'yearly' => $startDate->copy()->endOfYear(),
            default => $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::today()->endOfDay(),
        };

        $debtsQuery = Debt::with(['supplier', 'payments'])
            ->whereBetween('invoice_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);

        $paymentsQuery = SupplierPayment::with(['debt.supplier'])
            ->whereBetween('payment_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);

        if ($supplierId && $supplierId !== 'all') {
            $debtsQuery->where('supplier_id', $supplierId);
            $paymentsQuery->whereHas('debt', fn($q) => $q->where('supplier_id', $supplierId));
            $selectedSupplier = Supplier::find($supplierId);
        } else {
            $selectedSupplier = null;
        }

        $debts = $debtsQuery->get();
        $payments = $paymentsQuery->get();
        $company = CompanySetting::current();

        $totalDebt = $debts->sum('total_amount');
        $totalPaid = $payments->sum('amount');
        $totalRemain = $debts->sum('remaining_amount');

        $pdf = Pdf::loadView('reports.supplier_report_pdf', compact(
            'debts',
            'payments',
            'company',
            'selectedSupplier',
            'type',
            'startDate',
            'endDate',
            'totalDebt',
            'totalPaid',
            'totalRemain'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Supplier-Report-{$type}-" . date('Ymd') . ".pdf");
    }

    public function generateLendingReport(Request $request)
    {
        $loans = $this->buildLendingQuery($request)->get();
        $company = CompanySetting::current();
        $user = $request->user();
        $businessName = $user?->business?->name ?: $company->company_name;

        $groupId = $request->input('group_id');
        $selectedGroup = ($groupId && $groupId !== 'all') ? Group::find($groupId) : null;
        $status = $request->input('status', 'all');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $totalDisbursed = $loans->sum('total_payable_amount');
        $totalCollected = $loans->sum('total_paid_amount');
        $totalOutstanding = $loans->sum('remaining_balance');
        $totalApplicationFees = $loans->where('application_fee_paid', true)->sum('application_fee');

        $pdf = Pdf::loadView('reports.lending_report_pdf', compact(
            'loans',
            'company',
            'businessName',
            'selectedGroup',
            'status',
            'startDate',
            'endDate',
            'totalDisbursed',
            'totalCollected',
            'totalOutstanding',
            'totalApplicationFees'
        ))->setPaper('a4', 'landscape');

        return $pdf->download("Lending-Report-" . date('Ymd') . ".pdf");
    }
    public function previewSupplierReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,yearly,custom',
            'supplier_id' => 'nullable',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
        ]);

        $type       = $request->report_type;
        $supplierId = $request->supplier_id;

        $startDate = match ($type) {
            'daily'   => $request->start_date ? Carbon::parse($request->start_date)->startOfDay()   : Carbon::today()->startOfDay(),
            'weekly'  => $request->start_date ? Carbon::parse($request->start_date)->startOfWeek()  : Carbon::now()->startOfWeek(),
            'monthly' => $request->start_date ? Carbon::parse($request->start_date)->startOfMonth() : Carbon::now()->startOfMonth(),
            'yearly'  => $request->start_date ? Carbon::parse($request->start_date)->startOfYear()  : Carbon::now()->startOfYear(),
            default   => $request->start_date ? Carbon::parse($request->start_date)                 : Carbon::today()->subMonth(),
        };

        $endDate = match ($type) {
            'daily'   => $startDate->copy()->endOfDay(),
            'weekly'  => $startDate->copy()->endOfWeek(),
            'monthly' => $startDate->copy()->endOfMonth(),
            'yearly'  => $startDate->copy()->endOfYear(),
            default   => $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::today()->endOfDay(),
        };

        $debtsQuery    = Debt::with(['supplier', 'payments'])
            ->whereBetween('invoice_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        $paymentsQuery = SupplierPayment::with(['debt.supplier'])
            ->whereBetween('payment_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);

        if ($supplierId && $supplierId !== 'all') {
            $debtsQuery->where('supplier_id', $supplierId);
            $paymentsQuery->whereHas('debt', fn($q) => $q->where('supplier_id', $supplierId));
            $selectedSupplier = Supplier::find($supplierId);
        } else {
            $selectedSupplier = null;
        }

        $debts    = $debtsQuery->get();
        $payments = $paymentsQuery->get();

        $totalDebt   = $debts->sum('total_amount');
        $totalPaid   = $payments->sum('amount');
        $totalRemain = $debts->sum('remaining_amount');

        return response()->json([
            'type'             => $type,
            'start_date'       => $startDate->format('d/m/Y'),
            'end_date'         => $endDate->format('d/m/Y'),
            'supplier'         => $selectedSupplier ? $selectedSupplier->company : 'Wadai Wote',
            'total_debt'       => $totalDebt,
            'total_paid'       => $totalPaid,
            'total_remain'     => $totalRemain,
            'debts'            => $debts->map(fn($d) => [
                'invoice_number'   => $d->invoice_number,
                'supplier'         => $d->supplier->company,
                'invoice_date'     => $d->invoice_date->format('d/m/Y'),
                'deadline_date'    => $d->deadline_date->format('d/m/Y'),
                'total_amount'     => (float) $d->total_amount,
                'paid_amount'      => max(0, (float) $d->total_amount - (float) $d->remaining_amount),
                'remaining_amount' => (float) $d->remaining_amount,
                'urgency_status'   => $d->urgency_status,
            ]),
        ]);
    }

    public function previewLendingReport(Request $request)
    {
        $loans = $this->buildLendingQuery($request)->get();

        $totalDisbursed       = $loans->sum('total_payable_amount');
        $totalCollected       = $loans->sum('total_paid_amount');
        $totalOutstanding     = $loans->sum('remaining_balance');
        $totalApplicationFees = $loans->where('application_fee_paid', true)->sum('application_fee');

        return response()->json([
            'total_disbursed'        => $totalDisbursed,
            'total_collected'        => $totalCollected,
            'total_outstanding'      => $totalOutstanding,
            'total_application_fees' => $totalApplicationFees,
            'loans'                  => $loans->map(fn($l) => [
                'id'                   => $l->id,
                'loan_code'            => $l->loan_code,
                'group'                => $l->borrower?->group?->name ?: '-',
                'borrower'             => $l->borrower?->full_name ?: '-',
                'phone'                => $l->borrower?->phone_number ?: '-',
                'guarantor'            => $l->guarantor_name ?: ($l->guarantorBorrower?->full_name ?: '-'),
                'period'               => $l->start_date->format('d/m/Y') . ' - ' . $l->maturity_date->format('d/m/Y'),
                'installments'         => $l->total_installments . ' (' . $l->installment_frequency . ')',
                'application_fee'      => (float) ($l->application_fee ?? 0),
                'total_payable_amount' => $l->total_payable_amount,
                'total_paid_amount'    => $l->total_paid_amount,
                'remaining_balance'    => $l->remaining_balance,
                'status'               => $l->status,
            ]),
        ]);
    }

    private function buildLendingQuery(Request $request)
    {
        $user = $request->user();
        $status = $request->input('status', 'all');
        $groupId = $request->input('group_id', 'all');
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;

        $query = CustomLoan::with(['borrower.group', 'guarantorBorrower', 'installments', 'payments'])
            ->latest('start_date');

        if ($user && $user->business_id) {
            $query->whereHas('borrower', fn($q) => $q->where('business_id', $user->business_id));
        }

        if ($groupId && $groupId !== 'all') {
            $query->whereHas('borrower', fn($q) => $q->where('group_id', $groupId));
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($startDate && $endDate) {
            $query->whereDate('start_date', '>=', $startDate->format('Y-m-d'))
                  ->whereDate('start_date', '<=', $endDate->format('Y-m-d'));
        }

        return $query;
    }

    public function previewPaymentHistoryReport(Request $request)
    {
        $payments = $this->buildPaymentHistoryQuery($request)->get();

        $totalAmount = (float) $payments->sum('amount');
        $cashAmount = (float) $payments->where('payment_method', 'Cash')->sum('amount');
        $digitalAmount = max(0, $totalAmount - $cashAmount);

        return response()->json([
            'total_amount'   => $totalAmount,
            'cash_amount'    => $cashAmount,
            'digital_amount' => $digitalAmount,
            'payments'       => $payments->map(fn($p) => [
                'id'               => $p->id,
                'receipt_number'   => $p->receipt_number,
                'loan_id'          => $p->custom_loan_id,
                'loan_code'        => $p->loan?->loan_code ?: '-',
                'borrower'         => $p->loan?->borrower?->full_name ?: '-',
                'group'            => $p->loan?->borrower?->group?->name ?: '-',
                'payment_date'     => $p->payment_date->format('d M Y'),
                'payment_method'   => $p->payment_method,
                'reference_number' => $p->reference_number ?: '-',
                'amount'           => (float) $p->amount,
                'receipt_url'      => route('loan-payments.receipt', $p),
            ]),
        ]);
    }

    public function generatePaymentHistoryReport(Request $request)
    {
        $payments = $this->buildPaymentHistoryQuery($request)->get();
        $company = CompanySetting::current();
        $user = $request->user();
        $businessName = $user?->business?->name ?: ($company->company_name ?: 'AkiliCredit System');

        $groupId = $request->input('group_id');
        $selectedGroup = ($groupId && $groupId !== 'all') ? Group::find($groupId) : null;
        $paymentMethod = $request->input('payment_method', 'all');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $totalAmount = (float) $payments->sum('amount');
        $cashAmount = (float) $payments->where('payment_method', 'Cash')->sum('amount');
        $digitalAmount = max(0, $totalAmount - $cashAmount);

        $pdf = Pdf::loadView('reports.payment_history_pdf', compact(
            'payments',
            'company',
            'businessName',
            'selectedGroup',
            'paymentMethod',
            'startDate',
            'endDate',
            'totalAmount',
            'cashAmount',
            'digitalAmount'
        ))->setPaper('a4', 'landscape');

        return $pdf->download("Payment-History-Report-" . date('Ymd') . ".pdf");
    }

    private function buildPaymentHistoryQuery(Request $request)
    {
        $user = $request->user();
        $groupId = $request->input('group_id', 'all');
        $paymentMethod = $request->input('payment_method', 'all');
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;

        $query = LoanPayment::with(['loan.borrower.group', 'user'])
            ->latest('payment_date')
            ->latest('id');

        if ($user && $user->business_id) {
            $query->whereHas('loan.borrower', fn($q) => $q->where('business_id', $user->business_id));
        }

        if ($groupId && $groupId !== 'all') {
            $query->whereHas('loan.borrower', fn($q) => $q->where('group_id', $groupId));
        }

        if ($paymentMethod && $paymentMethod !== 'all') {
            $query->where('payment_method', $paymentMethod);
        }

        if ($startDate && $endDate) {
            $query->whereDate('payment_date', '>=', $startDate->format('Y-m-d'))
                  ->whereDate('payment_date', '<=', $endDate->format('Y-m-d'));
        }

        return $query;
    }

    public function generateSupplierExcel(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,yearly,custom',
            'supplier_id' => 'nullable',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $type = $request->report_type;
        $supplierId = $request->supplier_id;

        $startDate = match ($type) {
            'daily' => $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::today()->startOfDay(),
            'weekly' => $request->start_date ? Carbon::parse($request->start_date)->startOfWeek() : Carbon::now()->startOfWeek(),
            'monthly' => $request->start_date ? Carbon::parse($request->start_date)->startOfMonth() : Carbon::now()->startOfMonth(),
            'yearly' => $request->start_date ? Carbon::parse($request->start_date)->startOfYear() : Carbon::now()->startOfYear(),
            default => $request->start_date ? Carbon::parse($request->start_date) : Carbon::today()->subMonth(),
        };

        $endDate = match ($type) {
            'daily' => $startDate->copy()->endOfDay(),
            'weekly' => $startDate->copy()->endOfWeek(),
            'monthly' => $startDate->copy()->endOfMonth(),
            'yearly' => $startDate->copy()->endOfYear(),
            default => $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::today()->endOfDay(),
        };

        $debtsQuery = Debt::with(['supplier', 'payments'])
            ->whereDate('invoice_date', '>=', $startDate->format('Y-m-d'))
            ->whereDate('invoice_date', '<=', $endDate->format('Y-m-d'));

        if ($supplierId && $supplierId !== 'all') {
            $debtsQuery->where('supplier_id', $supplierId);
        }

        $debts = $debtsQuery->get();
        $rows = [];
        foreach ($debts as $idx => $d) {
            $paid = max(0, (float) $d->total_amount - (float) $d->remaining_amount);
            $rows[] = [
                $idx + 1,
                $d->invoice_number,
                $d->supplier?->company ?: '-',
                $d->invoice_date->format('d/m/Y'),
                $d->deadline_date->format('d/m/Y'),
                number_format((float) $d->total_amount, 2),
                number_format($paid, 2),
                number_format((float) $d->remaining_amount, 2),
                $d->urgency_status,
            ];
        }

        $totalDebt = (float) $debts->sum('total_amount');
        $totalRemain = (float) $debts->sum('remaining_amount');
        $totalPaid = max(0, $totalDebt - $totalRemain);

        return $this->downloadExcelResponse(
            "Creditors-Report-{$type}-" . date('Ymd') . '.xls',
            'Ripoti ya Madeni ya Wadai (Creditors)',
            ['SN', 'Ankara #', 'Mdai (Creditor)', 'Tarehe', 'Ukomo', 'Jumla (TZS)', 'Kilicholipwa (TZS)', 'Salio (TZS)', 'Hali'],
            $rows,
            ['', '', '', '', 'JUMLA', number_format($totalDebt, 2), number_format($totalPaid, 2), number_format($totalRemain, 2), '']
        );
    }

    public function generateLendingExcel(Request $request)
    {
        $loans = $this->buildLendingQuery($request)->get();
        $rows = [];

        foreach ($loans as $idx => $l) {
            $rows[] = [
                $idx + 1,
                $l->loan_code,
                $l->borrower?->group?->name ?: '-',
                $l->borrower?->full_name ?: '-',
                $l->borrower?->phone_number ?: '-',
                $l->guarantor_name ?: ($l->guarantorBorrower?->full_name ?: '-'),
                $l->total_installments . ' (' . $l->installment_frequency . ')',
                number_format((float) ($l->application_fee ?? 0), 2),
                number_format((float) $l->total_payable_amount, 2),
                number_format((float) $l->total_paid_amount, 2),
                number_format((float) $l->remaining_balance, 2),
                $l->status,
            ];
        }

        return $this->downloadExcelResponse(
            'Lending-Report-' . date('Ymd') . '.xls',
            'Ripoti ya Mikopo, Vikundi & Wateja',
            ['SN', 'Namba ya Mkopo', 'Kikundi', 'Mkopaji', 'Simu', 'Mdhamini', 'Awamu', 'Ada (TZS)', 'Kiasi (TZS)', 'Kilicholipwa (TZS)', 'Salio (TZS)', 'Hali'],
            $rows,
            [
                '', '', '', '', '', '', 'JUMLA',
                number_format((float) $loans->sum('application_fee'), 2),
                number_format((float) $loans->sum('total_payable_amount'), 2),
                number_format((float) $loans->sum('total_paid_amount'), 2),
                number_format((float) $loans->sum('remaining_balance'), 2),
                '',
            ]
        );
    }

    public function generatePaymentHistoryExcel(Request $request)
    {
        $payments = $this->buildPaymentHistoryQuery($request)->get();
        $rows = [];

        foreach ($payments as $idx => $p) {
            $rows[] = [
                $idx + 1,
                $p->receipt_number,
                $p->loan?->loan_code ?: '-',
                $p->loan?->borrower?->full_name ?: '-',
                $p->loan?->borrower?->group?->name ?: '-',
                $p->payment_date->format('d/m/Y'),
                $p->payment_method,
                $p->reference_number ?: '-',
                number_format((float) $p->amount, 2),
            ];
        }

        return $this->downloadExcelResponse(
            'Payment-History-Report-' . date('Ymd') . '.xls',
            'Ripoti ya Historia ya Malipo Yaliyopokelewa',
            ['SN', 'Namba ya Risiti', 'Mkopo #', 'Mkopaji', 'Kikundi', 'Tarehe ya Malipo', 'Njia ya Malipo', 'Namba ya Muamala', 'Kiasi (TZS)'],
            $rows,
            ['', '', '', '', '', '', '', 'JUMLA', number_format((float) $payments->sum('amount'), 2)]
        );
    }

    private function downloadExcelResponse(string $filename, string $title, array $headers, array $rows, array $footer = [])
    {
        $businessName = Auth::user()?->business?->name ?: (CompanySetting::current()->company_name ?: 'AkiliCredit System');
        $colCount = max(1, count($headers));

        $html = '<html><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1" cellspacing="0" cellpadding="6" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:12px;">';
        $html .= '<tr><th colspan="' . $colCount . '" style="background:#0066fe;color:#ffffff;font-size:14px;text-align:left;">' . e($businessName) . ' - ' . e($title) . '</th></tr>';
        $html .= '<tr style="background:#f1f5f9;font-weight:bold;">';
        foreach ($headers as $h) {
            $html .= '<th>' . e($h) . '</th>';
        }
        $html .= '</tr>';

        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $cell) {
                $html .= '<td>' . e((string) $cell) . '</td>';
            }
            $html .= '</tr>';
        }

        if (!empty($footer)) {
            $html .= '<tr style="background:#ecfdf5;font-weight:bold;">';
            foreach ($footer as $cell) {
                $html .= '<td>' . e((string) $cell) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</table></body></html>';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
