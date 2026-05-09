<?php

namespace App\Http\Controllers\Manager;

// app/Http/Controllers/Manager/DashboardController.php

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Manager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $manager = Auth::guard('manager')->user();

        $query = Complaint::on('complaints');

        // Co-managers only see assigned complaints
        if ($manager->isCoManager()) {
            $query->where('assigned_manager_id', $manager->id);
        }

        $complaints = $query->latest()->get();

        $stats = [
            'total'       => $complaints->count(),
            'pending'     => $complaints->where('status', 'pending')->count(),
            'open'        => $complaints->where('status', 'open')->count(),
            'in_progress' => $complaints->where('status', 'in_progress')->count(),
            'resolved'    => $complaints->where('status', 'resolved')->count(),
            'closed'      => $complaints->where('status', 'closed')->count(),
            'rejected'    => $complaints->where('status', 'rejected')->count(),
            'critical'    => $complaints->where('priority', 'critical')->whereNotIn('status', ['resolved','closed'])->count(),
            'unassigned'  => Complaint::on('complaints')->whereNull('assigned_manager_id')->count(),
        ];

        $recentComplaints = $complaints->take(8);

        // Complaints by category (for mini pie chart on dashboard)
        $byCategory = $complaints->groupBy('category')
            ->map(fn($g) => $g->count())
            ->sortByDesc(fn($c) => $c);

        return view('manager.dashboard', compact('manager', 'stats', 'recentComplaints', 'byCategory'));
    }
}
