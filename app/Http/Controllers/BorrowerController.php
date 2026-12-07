<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BorrowerController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Borrower::forUser($user)
            ->with(['group', 'guarantorBorrower'])
            ->withCount(['loans as active_loans_count' => fn ($q) => $q->where('status', 'Active')])
            ->withCount('loans as total_loans_count')
            ->withSum('loans as total_borrowed', 'total_payable_amount')
            ->withSum('loans as total_paid', 'total_paid_amount')
            ->withSum('loans as total_balance', 'remaining_balance');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('nickname', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('national_id_nin', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($groupId = $request->input('group_id')) {
            $query->where('group_id', $groupId);
        }

        $isFiltered = $request->filled('search') || $request->filled('status') || $request->filled('group_id');

        $totalBorrowersCount = (clone $query)->count();
        $overallBorrowersCount = Borrower::forUser($user)->count();

        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50, 100, 500]) ? (int) $request->input('per_page') : 500;
        $borrowers = $query->orderBy('full_name')->paginate($perPage)->withQueryString();
        $allBorrowers = Borrower::forUser($user)->where('status', 'Active')->orderBy('full_name')->get();

        $groupsQuery = Group::orderBy('name');
        if ($user->business_id) {
            $groupsQuery->where('business_id', $user->business_id);
        }
        $groups = $groupsQuery->get();

        $groupChairpersonsMap = Borrower::forUser($user)
            ->whereNotNull('group_id')
            ->where('group_role', 'mwenyekiti')
            ->pluck('full_name', 'group_id');

        return view('borrowers.index', compact(
            'borrowers',
            'allBorrowers',
            'groups',
            'groupChairpersonsMap',
            'isFiltered',
            'totalBorrowersCount',
            'overallBorrowersCount'
        ));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $groupsQuery = Group::orderBy('name');
        if ($user->business_id) {
            $groupsQuery->where('business_id', $user->business_id);
        }
        $groups = $groupsQuery->get();
        $selectedGroupId = $request->input('group_id');

        $groupMembersMap = Borrower::forUser($user)
            ->whereNotNull('group_id')
            ->orderBy('full_name')
            ->get(['id', 'group_id', 'full_name', 'phone_number', 'national_id_nin', 'collateral_description'])
            ->groupBy('group_id');

        $groupChairpersonsMap = Borrower::forUser($user)
            ->whereNotNull('group_id')
            ->where('group_role', 'mwenyekiti')
            ->pluck('full_name', 'group_id');

        return view('borrowers.create', compact('groups', 'selectedGroupId', 'groupMembersMap', 'groupChairpersonsMap'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $this->validateBorrower($request, null, true);

        $group = Group::findOrFail($validated['group_id']);
        if ($user->business_id && (int) $group->business_id !== (int) $user->business_id) {
            abort(403, 'Huna ruhusa ya kusajili mwanachama kwenye kikundi hiki.');
        }

        $validated['group_role'] = $validated['group_role'] ?? 'member';
        $this->ensureSingleChairperson($group, $validated['group_role']);

        if (!empty($validated['guarantor_borrower_id'])) {
            $guarantorBorrower = Borrower::findOrFail($validated['guarantor_borrower_id']);
            if ((int) $guarantorBorrower->group_id !== (int) $group->id) {
                throw ValidationException::withMessages([
                    'guarantor_borrower_id' => 'Mdhamini lazima awe kwenye kikundi kimoja na mkopaji.',
                ]);
            }
        }

        $validated['business_id'] = $group->business_id;
        $validated['full_name'] = trim(
            $validated['first_name'] . ' ' . $validated['middle_name'] . ' ' . $validated['last_name']
        );

        $validated['id_document_pdf'] = $request->file('id_document_pdf')->store('borrowers/documents', 'local');
        $validated['local_gov_letter_pdf'] = $request->file('local_gov_letter_pdf')->store('borrowers/documents', 'local');
        if ($request->hasFile('loan_application_form_pdf')) {
            $validated['loan_application_form_pdf'] = $request->file('loan_application_form_pdf')->store('borrowers/documents', 'local');
        }
        if ($request->hasFile('guarantor_attachment_pdf')) {
            $validated['guarantor_attachment_pdf'] = $request->file('guarantor_attachment_pdf')->store('borrowers/documents', 'local');
        }

        $borrower = Borrower::create($validated);

        return redirect()->route('borrowers.show', $borrower)
            ->with('success', "Mkopaji {$borrower->full_name} amesajiliwa na kuunganishwa na kikundi {$group->name}.");
    }

    public function show(Request $request, Borrower $borrower)
    {
        $this->authorizeBorrower($request, $borrower);
        $borrower->load(['group', 'guarantorBorrower', 'loans.installments', 'loans.payments']);

        return view('borrowers.show', compact('borrower'));
    }

    public function edit(Request $request, Borrower $borrower)
    {
        $this->authorizeBorrower($request, $borrower);
        $user = $request->user();

        $groupsQuery = Group::orderBy('name');
        if ($user->business_id) {
            $groupsQuery->where('business_id', $user->business_id);
        }
        $groups = $groupsQuery->get();

        $groupMembersMap = Borrower::forUser($user)
            ->whereNotNull('group_id')
            ->where('id', '!=', $borrower->id)
            ->orderBy('full_name')
            ->get(['id', 'group_id', 'full_name', 'phone_number', 'national_id_nin', 'collateral_description'])
            ->groupBy('group_id');

        $groupChairpersonsMap = Borrower::forUser($user)
            ->whereNotNull('group_id')
            ->where('group_role', 'mwenyekiti')
            ->where('id', '!=', $borrower->id)
            ->pluck('full_name', 'group_id');

        return view('borrowers.edit', compact('borrower', 'groups', 'groupMembersMap', 'groupChairpersonsMap'));
    }

    public function update(Request $request, Borrower $borrower)
    {
        $this->authorizeBorrower($request, $borrower);
        $user = $request->user();

        $validated = $this->validateBorrower($request, $borrower, false);

        $group = Group::findOrFail($validated['group_id']);
        if ($user->business_id && (int) $group->business_id !== (int) $user->business_id) {
            abort(403, 'Huna ruhusa ya kuhamishia mwanachama kwenye kikundi hiki.');
        }

        $validated['group_role'] = $validated['group_role'] ?? 'member';
        $this->ensureSingleChairperson($group, $validated['group_role'], $borrower->id);

        if (!empty($validated['guarantor_borrower_id'])) {
            if ((int) $validated['guarantor_borrower_id'] === (int) $borrower->id) {
                throw ValidationException::withMessages([
                    'guarantor_borrower_id' => 'Mkopaji hawezi kujidhamini mwenyewe.',
                ]);
            }
            $guarantorBorrower = Borrower::findOrFail($validated['guarantor_borrower_id']);
            if ((int) $guarantorBorrower->group_id !== (int) $group->id) {
                throw ValidationException::withMessages([
                    'guarantor_borrower_id' => 'Mdhamini lazima awe kwenye kikundi kimoja na mkopaji.',
                ]);
            }
        }

        $validated['business_id'] = $group->business_id;
        $validated['full_name'] = trim(
            $validated['first_name'] . ' ' . $validated['middle_name'] . ' ' . $validated['last_name']
        );

        foreach ([
            'id_document_pdf',
            'local_gov_letter_pdf',
            'loan_application_form_pdf',
            'guarantor_attachment_pdf',
        ] as $fileField) {
            if ($request->hasFile($fileField)) {
                if ($borrower->{$fileField} && Storage::disk('local')->exists($borrower->{$fileField})) {
                    Storage::disk('local')->delete($borrower->{$fileField});
                }
                $validated[$fileField] = $request->file($fileField)->store('borrowers/documents', 'local');
            } else {
                unset($validated[$fileField]);
            }
        }

        $borrower->update($validated);

        return redirect()->route('borrowers.show', $borrower)
            ->with('success', "Taarifa za mkopaji {$borrower->full_name} zimesasishwa kikamilifu.");
    }

    public function destroy(Request $request, Borrower $borrower)
    {
        $this->authorizeBorrower($request, $borrower);
        $name = $borrower->full_name;
        $borrower->delete();

        return redirect()->route('borrowers.index')
            ->with('success', "Mkopaji {$name} amefutwa.");
    }

    public function downloadAttachment(Request $request, Borrower $borrower, string $type)
    {
        $this->authorizeBorrower($request, $borrower);

        $map = [
            'id_document' => $borrower->id_document_pdf,
            'local_gov_letter' => $borrower->local_gov_letter_pdf,
            'loan_application_form' => $borrower->loan_application_form_pdf,
            'guarantor_attachment' => $borrower->guarantor_attachment_pdf,
        ];

        if (!array_key_exists($type, $map) || empty($map[$type])) {
            abort(404, 'Kiambatanisho hakikupatikana.');
        }

        $path = $map[$type];
        if (!Storage::disk('local')->exists($path)) {
            abort(404, 'Faili halikupatikana kwenye hifadhi.');
        }

        return Storage::disk('local')->response($path, "{$type}_{$borrower->id}.pdf", [
            'Content-Type' => 'application/pdf',
        ]);
    }

    private function validateBorrower(Request $request, ?Borrower $borrower, bool $requirePdfs): array
    {
        $pdfRule = $requirePdfs ? 'required|file|mimes:pdf|max:5120' : 'nullable|file|mimes:pdf|max:5120';
        $uniquePhoneRule = 'required|string|max:30|unique:borrowers,phone_number' . ($borrower ? ',' . $borrower->id : '');

        return $request->validate([
            'group_id' => 'required|exists:groups,id',
            'group_role' => 'nullable|in:mwenyekiti,member',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'nickname' => 'nullable|string|max:100',
            'marital_status' => 'required|in:ameoa,hajaoa',
            'housing_status' => 'required|in:amepanga,anayumba',
            'phone_number' => $uniquePhoneRule,
            'email' => 'nullable|email|max:255',
            'national_id_nin' => 'nullable|string|max:50',
            'physical_address' => 'nullable|string|max:255',
            'collateral_description' => 'nullable|string|max:2000',
            'id_document_pdf' => $pdfRule,
            'local_gov_letter_pdf' => $pdfRule,
            'loan_application_form_pdf' => 'nullable|file|mimes:pdf|max:5120',
            'guarantor_borrower_id' => 'nullable|exists:borrowers,id',
            'guarantor_name' => 'nullable|string|max:255',
            'guarantor_phone' => 'nullable|string|max:30',
            'guarantor_id_number' => 'nullable|string|max:50',
            'guarantor_collateral' => 'nullable|string|max:2000',
            'guarantor_attachment_pdf' => 'nullable|file|mimes:pdf|max:5120',
            'status' => 'required|in:Active,Blacklisted,Inactive',
            'notes' => 'nullable|string|max:2000',
        ]);
    }

    private function ensureSingleChairperson(Group $group, string $groupRole, ?int $ignoreBorrowerId = null): void
    {
        if ($groupRole !== 'mwenyekiti') {
            return;
        }

        $query = Borrower::where('group_id', $group->id)
            ->where('group_role', 'mwenyekiti');

        if ($ignoreBorrowerId) {
            $query->where('id', '!=', $ignoreBorrowerId);
        }

        $existingChair = $query->first();
        if ($existingChair) {
            throw ValidationException::withMessages([
                'group_role' => "Kikundi {$group->name} tayari kina Mwenyekiti ({$existingChair->full_name}). Mwenyekiti wa kikundi huwa ni mmoja tu.",
            ]);
        }
    }

    private function authorizeBorrower(Request $request, Borrower $borrower): void
    {
        $user = $request->user();
        if ($user->business_id && (int) $borrower->business_id !== (int) $user->business_id) {
            abort(403, 'Huna ruhusa ya kufikia taarifa za mkopaji huyu.');
        }
    }
}
