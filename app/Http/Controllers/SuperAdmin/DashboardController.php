<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Borrower;
use App\Models\Business;
use App\Models\Group;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBusinesses = Business::count();
        $activeBusinesses = Business::where('status', 'active')->count();
        $inactiveBusinesses = Business::where('status', '!=', 'active')->count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalGroups = Group::count();
        $totalBorrowers = Borrower::count();

        $recentBusinesses = Business::with('owner')
            ->withCount(['groups', 'borrowers'])
            ->latest()
            ->take(8)
            ->get();

        return view('super_admin.dashboard', compact(
            'totalBusinesses',
            'activeBusinesses',
            'inactiveBusinesses',
            'totalOwners',
            'totalGroups',
            'totalBorrowers',
            'recentBusinesses'
        ));
    }
}
