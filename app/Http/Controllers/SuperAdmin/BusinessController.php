<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BusinessController extends Controller
{
    public function index(Request $request)
    {
        $query = Business::with('owner')
            ->withCount(['groups', 'borrowers']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('owner', function ($oq) use ($search) {
                        $oq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $businesses = $query->latest()->paginate(500)->withQueryString();
        $totalBusinesses = Business::count();
        $activeBusinesses = Business::where('status', 'active')->count();
        $totalOwners = User::where('role', 'owner')->count();

        return view('super_admin.businesses.index', compact(
            'businesses',
            'totalBusinesses',
            'activeBusinesses',
            'totalOwners'
        ));
    }

    public function create()
    {
        return view('super_admin.businesses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'business_phone' => 'nullable|string|max:30',
            'business_email' => 'nullable|email|max:255',
            'business_address' => 'nullable|string|max:255',
            'business_status' => 'required|in:active,inactive,suspended',

            'owner_first_name' => 'required|string|max:100',
            'owner_last_name' => 'required|string|max:100',
            'owner_gender' => 'required|in:male,female',
            'owner_phone' => 'required|string|max:30',
            'owner_nida_number' => 'nullable|string|max:50',
            'owner_email' => 'required|email|unique:users,email',
            'owner_password' => 'required|string|min:6|confirmed',
        ]);

        $business = DB::transaction(function () use ($validated, $request) {
            $owner = User::create([
                'name' => trim($validated['owner_first_name'] . ' ' . $validated['owner_last_name']),
                'first_name' => $validated['owner_first_name'],
                'last_name' => $validated['owner_last_name'],
                'gender' => $validated['owner_gender'],
                'phone' => $validated['owner_phone'],
                'nida_number' => $validated['owner_nida_number'] ?? null,
                'email' => $validated['owner_email'],
                'role' => 'owner',
                'position' => 'Business Owner',
                'status' => 'Active',
                'password' => Hash::make($validated['owner_password']),
            ]);

            $business = Business::create([
                'name' => $validated['business_name'],
                'registration_number' => $validated['registration_number'] ?? null,
                'phone' => $validated['business_phone'] ?? null,
                'email' => $validated['business_email'] ?? null,
                'address' => $validated['business_address'] ?? null,
                'status' => $validated['business_status'],
                'owner_id' => $owner->id,
                'created_by' => $request->user()->id,
            ]);

            $owner->update(['business_id' => $business->id]);

            return $business;
        });

        return redirect()->route('super-admin.businesses.show', $business)
            ->with('success', "Biashara {$business->name} na mmiliki wake wamesajiliwa kikamilifu.");
    }

    public function show(Business $business)
    {
        $business->load(['owner', 'groups' => fn ($q) => $q->withCount('borrowers')->latest()]);

        return view('super_admin.businesses.show', compact('business'));
    }

    public function edit(Business $business)
    {
        $business->load('owner');

        return view('super_admin.businesses.edit', compact('business'));
    }

    public function update(Request $request, Business $business)
    {
        $owner = $business->owner;

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'business_phone' => 'nullable|string|max:30',
            'business_email' => 'nullable|email|max:255',
            'business_address' => 'nullable|string|max:255',
            'business_status' => 'required|in:active,inactive,suspended',

            'owner_first_name' => 'required|string|max:100',
            'owner_last_name' => 'required|string|max:100',
            'owner_gender' => 'required|in:male,female',
            'owner_phone' => 'required|string|max:30',
            'owner_nida_number' => 'nullable|string|max:50',
            'owner_email' => 'required|email|unique:users,email,' . ($owner?->id ?? 'NULL'),
            'owner_password' => 'nullable|string|min:6|confirmed',
        ]);

        DB::transaction(function () use ($validated, $business, $owner) {
            $business->update([
                'name' => $validated['business_name'],
                'registration_number' => $validated['registration_number'] ?? null,
                'phone' => $validated['business_phone'] ?? null,
                'email' => $validated['business_email'] ?? null,
                'address' => $validated['business_address'] ?? null,
                'status' => $validated['business_status'],
            ]);

            if ($owner) {
                $ownerData = [
                    'name' => trim($validated['owner_first_name'] . ' ' . $validated['owner_last_name']),
                    'first_name' => $validated['owner_first_name'],
                    'last_name' => $validated['owner_last_name'],
                    'gender' => $validated['owner_gender'],
                    'phone' => $validated['owner_phone'],
                    'nida_number' => $validated['owner_nida_number'] ?? null,
                    'email' => $validated['owner_email'],
                    'status' => $validated['business_status'] === 'active' ? 'Active' : 'Not Active',
                ];
                if (!empty($validated['owner_password'])) {
                    $ownerData['password'] = Hash::make($validated['owner_password']);
                }
                $owner->update($ownerData);
            }
        });

        return redirect()->route('super-admin.businesses.show', $business)
            ->with('success', "Taarifa za biashara {$business->name} zimesasishwa kikamilifu.");
    }
}
