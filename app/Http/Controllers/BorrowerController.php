<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use Illuminate\Http\Request;

class BorrowerController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrower::withCount(['loans as active_loans_count' => fn($q) => $q->where('status', 'Active')])
            ->withCount('loans as total_loans_count')
            ->withSum('loans as total_borrowed', 'total_payable_amount')
            ->withSum('loans as total_paid', 'total_paid_amount')
            ->withSum('loans as total_balance', 'remaining_balance');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('national_id_nin', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $isFiltered = $request->filled('search') || $request->filled('status');

        $totalBorrowersCount = (clone $query)->count();
        $overallBorrowersCount = Borrower::count();

        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50, 100]) ? (int) $request->input('per_page') : 10;
        $borrowers = $query->orderBy('full_name')->paginate($perPage)->withQueryString();
        $allBorrowers = Borrower::where('status', 'Active')->orderBy('full_name')->get();
        $editBorrower = $request->filled('edit_borrower_id')
            ? Borrower::find($request->input('edit_borrower_id'))
            : null;

        return view('borrowers.index', compact(
            'borrowers',
            'allBorrowers',
            'isFiltered',
            'totalBorrowersCount',
            'overallBorrowersCount',
            'editBorrower'
        ));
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
        return redirect()->route('borrowers.index', ['edit_borrower_id' => $borrower->id]);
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

        return redirect()->route('borrowers.index')
            ->with('success', "Taarifa za mkopaji {$borrower->full_name} zimesasishwa kikamilifu.");
    }

    public function destroy(Borrower $borrower)
    {
        $name = $borrower->full_name;
        $borrower->delete();

        return redirect()->route('borrowers.index')
            ->with('success', "Mkopaji {$name} amefutwa.");
    }
}
