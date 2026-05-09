<?php

namespace App\Http\Controllers\User;

// app/Http/Controllers/User/DashboardController.php

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();

        // All complaints for this user (cross-DB query)
        $complaints = Complaint::on('complaints')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $stats = [
            'total'       => $complaints->count(),
            'pending'     => $complaints->where('status', 'pending')->count(),
            'in_progress' => $complaints->where('status', 'in_progress')->count(),
            'resolved'    => $complaints->whereIn('status', ['resolved', 'closed'])->count(),
            'open'        => $complaints->where('status', 'open')->count(),
            'rejected'    => $complaints->where('status', 'rejected')->count(),
        ];

        $recentComplaints = $complaints->take(5);

        return view('user.dashboard', compact('user', 'stats', 'recentComplaints'));
    }
}
