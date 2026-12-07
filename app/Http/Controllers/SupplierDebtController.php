<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SupplierDebtController extends Controller
{
    public function index(Request $request)
    {
        $query = Debt::with(['supplier', 'payments', 'user'])->latest('invoice_date');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('supplier', function ($sq) use ($search) {
                      $sq->where('company', 'like', "%{$search}%")
                         ->orWhere('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($supplierId = $request->input('supplier_id')) {
            $query->where('supplier_id', $supplierId);
        }

        if ($status = $request->input('status')) {
            if ($status === 'settled') {
                $query->where('remaining_amount', '<=', 0);
            } elseif ($status === 'unpaid') {
                $query->where('remaining_amount', '>', 0);
            }
        }

        $isFiltered = $request->filled('search') || $request->filled('supplier_id') || $request->filled('status');

        $totalDebt = (clone $query)->sum('total_amount');
        $totalRemain = (clone $query)->sum('remaining_amount');
        $totalPaid = $totalDebt - $totalRemain;

        $overallTotalDebt = Debt::sum('total_amount');
        $overallTotalRemain = Debt::sum('remaining_amount');
        $overallTotalPaid = $overallTotalDebt - $overallTotalRemain;
        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50, 100, 500]) ? (int) $request->input('per_page') : 500;
        $debts = $query->paginate($perPage)->withQueryString();
        $suppliers = Supplier::orderBy('company')->get();
        $activeSuppliers = Supplier::where('status', 'Active')->orderBy('company')->get();

        return view('supplier_debts.index', compact(
            'debts',
            'suppliers',
            'activeSuppliers',
            'totalDebt',
            'totalRemain',
            'totalPaid',
            'overallTotalDebt',
            'overallTotalRemain',
            'overallTotalPaid',
            'isFiltered'
        ));
    }

    public function create(Request $request)
    {
        $params = ['open_modal' => 1];
        if ($request->filled('supplier_id')) {
            $params['supplier_id'] = $request->input('supplier_id');
        }
        return redirect()->route('supplier-debts.index', $params);
    }

    public function store(Request $request)
    {
        if ($request->filled('total_amount')) {
            $request->merge(['total_amount' => str_replace(',', '', (string) $request->input('total_amount'))]);
        }

        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_number' => 'nullable|string|max:100',
            'cargo_transporter' => 'nullable|string|max:255',
            'cargo_receiver' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'invoice_date' => 'required|date',
            'deadline_date' => 'required|date|after_or_equal:invoice_date',
            'total_amount' => 'required|numeric|min:0',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        $debt = Debt::create([
            'supplier_id' => $validated['supplier_id'],
            'invoice_number' => !empty($validated['invoice_number']) ? $validated['invoice_number'] : 'INV-' . date('YmdHis'),
            'cargo_transporter' => $validated['cargo_transporter'] ?? null,
            'cargo_receiver' => $validated['cargo_receiver'] ?? null,
            'description' => $validated['description'] ?? null,
            'invoice_date' => $validated['invoice_date'],
            'deadline_date' => $validated['deadline_date'],
            'total_amount' => $validated['total_amount'],
            'remaining_amount' => $validated['total_amount'],
            'attachment_path' => $attachmentPath,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('supplier-debts.index')
            ->with('success', "Ankara ya deni #{$debt->invoice_number} imesajiliwa kikamilifu.");
    }

    public function show(Debt $supplierDebt)
    {
        $supplierDebt->load(['supplier', 'payments.user', 'user']);
        return view('supplier_debts.show', ['debt' => $supplierDebt]);
    }

    public function edit(Debt $supplierDebt)
    {
        $suppliers = Supplier::where('status', 'Active')->orderBy('company')->get();
        return view('supplier_debts.edit', ['debt' => $supplierDebt, 'suppliers' => $suppliers]);
    }

    public function update(Request $request, Debt $supplierDebt)
    {
        if ($request->filled('total_amount')) {
            $request->merge(['total_amount' => str_replace(',', '', (string) $request->input('total_amount'))]);
        }

        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_number' => 'nullable|string|max:100',
            'cargo_transporter' => 'nullable|string|max:255',
            'cargo_receiver' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'invoice_date' => 'required|date',
            'deadline_date' => 'required|date',
            'total_amount' => 'required|numeric|min:' . $supplierDebt->paid_amount,
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment_path'] = $request->file('attachment')->store('attachments', 'public');
        }

        if (empty($validated['invoice_number'])) {
            $validated['invoice_number'] = $supplierDebt->invoice_number;
        }

        // Recalculate remaining amount based on updated total
        $paid = $supplierDebt->paid_amount;
        $validated['remaining_amount'] = max(0, $validated['total_amount'] - $paid);

        $supplierDebt->update($validated);

        return redirect()->route('supplier-debts.show', $supplierDebt)
            ->with('success', 'Taarifa za ankara zimesasishwa kikamilifu.');
    }

    public function destroy(Debt $supplierDebt)
    {
        $invoiceNo = $supplierDebt->invoice_number;
        $supplierDebt->delete();

        return redirect()->route('supplier-debts.index')
            ->with('success', "Ankara #{$invoiceNo} imefutwa kikamilifu.");
    }
}
