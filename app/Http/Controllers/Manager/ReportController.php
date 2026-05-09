<?php

namespace App\Http\Controllers\Manager;

// app/Http/Controllers/Manager/ReportController.php

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $manager = Auth::guard('manager')->user();

        // Date range filter (default: last 30 days)
        $from = $request->filled('date_from')
            ? $request->date_from
            : now()->subDays(30)->toDateString();

        $to = $request->filled('date_to')
            ? $request->date_to
            : now()->toDateString();

        // Base query
        $base = Complaint::on('complaints')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        if ($manager->isCoManager()) {
            $base->where('assigned_manager_id', $manager->id);
        }

        // ── Overview Stats ──────────────────────────────────────────────────
        $overview = [
            'total'              => (clone $base)->count(),
            'resolved'           => (clone $base)->whereIn('status', ['resolved', 'closed'])->count(),
            'pending'            => (clone $base)->where('status', 'pending')->count(),
            'in_progress'        => (clone $base)->where('status', 'in_progress')->count(),
            'rejected'           => (clone $base)->where('status', 'rejected')->count(),
            'critical_open'      => (clone $base)->where('priority', 'critical')
                                        ->whereNotIn('status', ['resolved','closed'])->count(),
        ];

        $overview['resolution_rate'] = $overview['total'] > 0
            ? round(($overview['resolved'] / $overview['total']) * 100, 1)
            : 0;

        // ── By Status ───────────────────────────────────────────────────────
        $byStatus = (clone $base)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // ── By Category ─────────────────────────────────────────────────────
        $byCategory = (clone $base)
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        // ── By Priority ─────────────────────────────────────────────────────
        $byPriority = (clone $base)
            ->select('priority', DB::raw('count(*) as count'))
            ->groupBy('priority')
            ->pluck('count', 'priority')
            ->toArray();

        // ── Daily Trend (complaints submitted per day) ──────────────────────
        $dailyTrend = (clone $base)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as submitted'),
                DB::raw('SUM(CASE WHEN status IN ("resolved","closed") THEN 1 ELSE 0 END) as resolved_count')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        // ── By Assigned Manager (only full manager can see this) ─────────────
        $byManager = [];
        if ($manager->isManager()) {
            $byManager = (clone $base)
                ->select('assigned_manager_name', DB::raw('count(*) as count'))
                ->whereNotNull('assigned_manager_name')
                ->groupBy('assigned_manager_name')
                ->pluck('count', 'assigned_manager_name')
                ->toArray();
        }

        // ── Average Resolution Time (hours) ─────────────────────────────────
        $avgResolutionHours = (clone $base)
            ->whereIn('status', ['resolved', 'closed'])
            ->whereNotNull('resolved_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, resolved_at)) as avg_hours'))
            ->value('avg_hours');

        $avgResolutionHours = $avgResolutionHours ? round($avgResolutionHours, 1) : 0;

        // ── Recent Resolved (for table) ──────────────────────────────────────
        $recentResolved = (clone $base)
            ->whereIn('status', ['resolved', 'closed'])
            ->latest('resolved_at')
            ->take(10)
            ->get();

        return view('manager.reports.index', compact(
            'overview',
            'byStatus',
            'byCategory',
            'byPriority',
            'dailyTrend',
            'byManager',
            'avgResolutionHours',
            'recentResolved',
            'from',
            'to'
        ));
    }
}
