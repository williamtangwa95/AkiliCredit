<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\CustomLoan;
use App\Models\Debt;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderBy('company')->get();
        return view('reports.index', compact('suppliers'));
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
        $loans = CustomLoan::with(['borrower', 'installments', 'payments'])->get();
        $company = CompanySetting::current();

        $totalDisbursed = $loans->sum('total_payable_amount');
        $totalCollected = $loans->sum('total_paid_amount');
        $totalOutstanding = $loans->sum('remaining_balance');

        $pdf = Pdf::loadView('reports.lending_report_pdf', compact(
            'loans',
            'company',
            'totalDisbursed',
            'totalCollected',
            'totalOutstanding'
        ))->setPaper('a4', 'landscape');

        return $pdf->download("Custom-Lending-Report-" . date('Ymd') . ".pdf");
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
            'supplier'         => $selectedSupplier ? $selectedSupplier->company : 'Wauzaji Wote',
            'total_debt'       => $totalDebt,
            'total_paid'       => $totalPaid,
            'total_remain'     => $totalRemain,
            'debts'            => $debts->map(fn($d) => [
                'invoice_number'   => $d->invoice_number,
                'supplier'         => $d->supplier->company,
                'invoice_date'     => $d->invoice_date->format('d/m/Y'),
                'deadline_date'    => $d->deadline_date->format('d/m/Y'),
                'total_amount'     => $d->total_amount,
                'remaining_amount' => $d->remaining_amount,
                'urgency_status'   => $d->urgency_status,
            ]),
        ]);
    }

    public function previewLendingReport(Request $request)
    {
        $status    = $request->input('status', 'all');
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate   = $request->input('end_date')   ? Carbon::parse($request->input('end_date'))->endOfDay()     : null;

        $query = CustomLoan::with(['borrower', 'installments', 'payments']);

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($startDate && $endDate) {
            $query->whereBetween('start_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }

        $loans = $query->get();

        $totalDisbursed   = $loans->sum('total_payable_amount');
        $totalCollected   = $loans->sum('total_paid_amount');
        $totalOutstanding = $loans->sum('remaining_balance');

        return response()->json([
            'total_disbursed'   => $totalDisbursed,
            'total_collected'   => $totalCollected,
            'total_outstanding' => $totalOutstanding,
            'loans'             => $loans->map(fn($l) => [
                'loan_code'             => $l->loan_code,
                'borrower'              => $l->borrower->full_name,
                'phone'                 => $l->borrower->phone_number,
                'period'                => $l->start_date->format('d/m/Y') . ' - ' . $l->maturity_date->format('d/m/Y'),
                'installments'          => $l->total_installments . ' (' . $l->installment_frequency . ')',
                'total_payable_amount'  => $l->total_payable_amount,
                'total_paid_amount'     => $l->total_paid_amount,
                'remaining_balance'     => $l->remaining_balance,
                'status'                => $l->status,
            ]),
        ]);
    }
}
