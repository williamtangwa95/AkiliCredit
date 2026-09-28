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
}
