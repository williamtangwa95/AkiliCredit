<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupplierPaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = SupplierPayment::with(['debt.supplier', 'user'])->latest('payment_date');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('payer_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('debt', function ($dq) use ($search) {
                      $dq->where('invoice_number', 'like', "%{$search}%")
                         ->orWhereHas('supplier', fn($sq) => $sq->where('company', 'like', "%{$search}%"));
                  });
            });
        }

        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50, 100, 500]) ? (int) $request->input('per_page') : 500;
        $payments = $query->paginate($perPage)->withQueryString();

        $overallTotalPayments = SupplierPayment::sum('amount');
        $filteredTotalPayments = (clone $query)->sum('amount');
        $thisMonthPayments = SupplierPayment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');
        $isFiltered = $request->filled('search');

        $debtId = $request->input('debt_id');
        $selectedDebt = $debtId ? Debt::with('supplier')->find($debtId) : null;
        $unpaidDebts = Debt::with('supplier')->where('remaining_amount', '>', 0)->orderBy('invoice_date')->get();

        return view('supplier_payments.index', compact(
            'payments',
            'overallTotalPayments',
            'filteredTotalPayments',
            'thisMonthPayments',
            'isFiltered',
            'unpaidDebts',
            'selectedDebt'
        ));
    }

    public function create(Request $request)
    {
        $params = ['open_modal' => 1];
        if ($request->filled('debt_id')) {
            $params['debt_id'] = $request->input('debt_id');
        }
        return redirect()->route('supplier-payments.index', $params);
    }

    public function store(Request $request)
    {
        if ($request->filled('amount')) {
            $request->merge(['amount' => str_replace(',', '', (string) $request->input('amount'))]);
        }

        $debt = Debt::findOrFail($request->debt_id);

        $validated = $request->validate([
            'debt_id' => 'required|exists:debts,id',
            'payer_name' => 'required|string|max:255',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:1|max:' . $debt->remaining_amount,
            'description' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'amount.max' => "Kiasi cha malipo hakiwezi kuzidi salio lililobaki (TZS " . number_format($debt->remaining_amount) . ").",
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('payment_attachments', 'public');
        }

        DB::transaction(function () use ($debt, $validated, $attachmentPath) {
            $amount = (float) $validated['amount'];
            $newRemain = max(0, $debt->remaining_amount - $amount);
            $checkStatus = $newRemain == 0 ? 'Full' : 'Partial';

            SupplierPayment::create([
                'debt_id' => $debt->id,
                'payer_name' => $validated['payer_name'],
                'payment_date' => $validated['payment_date'],
                'amount' => $amount,
                'description' => $validated['description'] ?? null,
                'check_status' => $checkStatus,
                'attachment_path' => $attachmentPath,
                'user_id' => Auth::id(),
            ]);

            $debt->update(['remaining_amount' => $newRemain]);
        });

        return redirect()->route('supplier-payments.index')
            ->with('success', 'Malipo ya TZS ' . number_format($validated['amount']) . ' yamerekodiwa kikamilifu.');
    }

    public function destroy(SupplierPayment $supplierPayment)
    {
        DB::transaction(function () use ($supplierPayment) {
            $debt = $supplierPayment->debt;
            $refundAmount = (float) $supplierPayment->amount;

            // Restore debt remaining balance
            $debt->remaining_amount = min($debt->total_amount, $debt->remaining_amount + $refundAmount);
            $debt->save();

            $supplierPayment->delete();
        });

        return back()->with('success', 'Malipo yamefutwa na salio la deni limerekebishwa.');
    }
}
