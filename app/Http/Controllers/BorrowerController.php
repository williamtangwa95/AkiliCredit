<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use Illuminate\Http\Request;

class BorrowerController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrower::withCount(['loans as active_loans_count' => fn($q) => $q->where('status', 'Active')])
            ->withSum('loans as total_borrowed', 'total_payable_amount')
            ->withSum('loans as total_balance', 'remaining_balance');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('national_id_nin', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $borrowers = $query->orderBy('full_name')->paginate(12)->withQueryString();

        return view('borrowers.index', compact('borrowers'));
    }

    public function create()
    {
        return view('borrowers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:30|unique:borrowers,phone_number',
            'email' => 'nullable|email|max:255',
            'national_id_nin' => 'nullable|string|max:50',
            'physical_address' => 'nullable|string|max:255',
            'guarantor_name' => 'nullable|string|max:255',
            'guarantor_phone' => 'nullable|string|max:30',
            'status' => 'required|in:Active,Blacklisted,Inactive',
            'notes' => 'nullable|string',
        ]);

        $borrower = Borrower::create($validated);

        return redirect()->route('borrowers.show', $borrower)
            ->with('success', "Mkopaji {$borrower->full_name} amesajiliwa kikamilifu.");
    }

    public function show(Borrower $borrower)
    {
        $borrower->load(['loans.installments', 'loans.payments']);
        return view('borrowers.show', compact('borrower'));
    }

    public function edit(Borrower $borrower)
    {
        return view('borrowers.edit', compact('borrower'));
    }

    public function update(Request $request, Borrower $borrower)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:30|unique:borrowers,phone_number,' . $borrower->id,
            'email' => 'nullable|email|max:255',
            'national_id_nin' => 'nullable|string|max:50',
            'physical_address' => 'nullable|string|max:255',
            'guarantor_name' => 'nullable|string|max:255',
            'guarantor_phone' => 'nullable|string|max:30',
            'status' => 'required|in:Active,Blacklisted,Inactive',
            'notes' => 'nullable|string',
        ]);

        $borrower->update($validated);

        return redirect()->route('borrowers.show', $borrower)
            ->with('success', 'Taarifa za mkopaji zimesasishwa.');
    }

    public function destroy(Borrower $borrower)
    {
        $name = $borrower->full_name;
        $borrower->delete();

        return redirect()->route('borrowers.index')
            ->with('success', "Mkopaji {$name} amefutwa.");
    }
}
