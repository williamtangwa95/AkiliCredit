<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Group::withCount('borrowers');

        if ($user->business_id) {
            $query->where('business_id', $user->business_id);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $groups = $query->latest()->paginate(500)->withQueryString();

        $baseStatsQuery = Group::query();
        if ($user->business_id) {
            $baseStatsQuery->where('business_id', $user->business_id);
        }

        $totalGroups = (clone $baseStatsQuery)->count();
        $activeGroups = (clone $baseStatsQuery)->where('status', 'active')->count();
        $pausedOrInactiveGroups = (clone $baseStatsQuery)->whereIn('status', ['inactive', 'paused'])->count();

        return view('groups.index', compact(
            'groups',
            'totalGroups',
            'activeGroups',
            'pausedOrInactiveGroups'
        ));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        if (!$businessId) {
            $fallbackBusiness = \App\Models\Business::orderBy('id')->first();
            if ($fallbackBusiness) {
                $businessId = $fallbackBusiness->id;
                if (!$user->isSuperAdmin()) {
                    $user->update(['business_id' => $businessId]);
                }
            }
        }

        if (!$businessId) {
            return back()->with('error', 'Akaunti yako haijaunganishwa na biashara yoyote.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'registered_date' => 'required|date',
            'min_members' => 'required|integer|min:5',
            'status' => 'required|in:active,inactive,paused',
            'notes' => 'nullable|string|max:2000',
        ]);

        $validated['business_id'] = $businessId;
        $validated['created_by'] = $user->id;

        $group = Group::create($validated);

        return redirect()->route('groups.show', $group)
            ->with('success', "Kikundi {$group->name} kimesajiliwa kikamilifu.");
    }

    public function show(Request $request, Group $group)
    {
        $this->authorizeBusiness($request, $group);

        $group->load(['borrowers' => fn ($q) => $q->withCount('loans')->orderBy('full_name')]);

        return view('groups.show', compact('group'));
    }

    public function edit(Request $request, Group $group)
    {
        $this->authorizeBusiness($request, $group);

        return view('groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group)
    {
        $this->authorizeBusiness($request, $group);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'registered_date' => 'required|date',
            'min_members' => 'required|integer|min:5',
            'status' => 'required|in:active,inactive,paused',
            'notes' => 'nullable|string|max:2000',
        ]);

        $group->update($validated);

        return redirect()->route('groups.show', $group)
            ->with('success', "Taarifa za kikundi {$group->name} zimesasishwa kikamilifu.");
    }

    public function destroy(Request $request, Group $group)
    {
        $this->authorizeBusiness($request, $group);

        if ($group->borrowers()->exists()) {
            return back()->with('error', 'Huwezi kufuta kikundi ambacho tayari kina wanachama. Hamisha au futa wanachama kwanza.');
        }

        $name = $group->name;
        $group->delete();

        return redirect()->route('groups.index')
            ->with('success', "Kikundi {$name} kimefutwa.");
    }

    private function authorizeBusiness(Request $request, Group $group): void
    {
        $user = $request->user();
        if ($user->business_id && (int) $group->business_id !== (int) $user->business_id) {
            abort(403, 'Huna ruhusa ya kufikia kikundi hiki.');
        }
    }
}
