<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount('debts')->withSum('debts as remaining_balance', 'remaining_amount');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('company', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('tin_number', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->orderBy('company')->paginate(12)->withQueryString();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'company_description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'tin_number' => 'nullable|string|max:50',
            'status' => 'required|in:Active,Not Active',
        ]);

        $supplier = Supplier::create($validated);

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', "Muuzaji {$supplier->company} amesajiliwa kikamilifu.");
    }

    public function show(Supplier $supplier)
    {
        $supplier->load(['debts.payments']);
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'company_description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'tin_number' => 'nullable|string|max:50',
            'status' => 'required|in:Active,Not Active',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', 'Taarifa za muuzaji zimesasishwa.');
    }

    public function destroy(Supplier $supplier)
    {
        $company = $supplier->company;
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', "Muuzaji {$company} amefutwa.");
    }
}
