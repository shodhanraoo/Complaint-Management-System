<?php

namespace App\Http\Controllers\Manager;

// app/Http/Controllers/Manager/ComplaintController.php

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintUpdate;
use App\Models\Manager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    /**
     * List all complaints (manager sees all; co-manager sees assigned only).
     */
    public function index(Request $request)
    {
        $manager = Auth::guard('manager')->user();

        $query = Complaint::on('complaints');

        if ($manager->isCoManager()) {
            $query->where('assigned_manager_id', $manager->id);
        }

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('complaint_number', 'like', "%$s%")
                  ->orWhere('title', 'like', "%$s%")
                  ->orWhere('user_name', 'like', "%$s%")
                  ->orWhere('user_email', 'like', "%$s%");
            });
        }

        if ($request->filled('status'))   { $query->where('status', $request->status); }
        if ($request->filled('category')) { $query->where('category', $request->category); }
        if ($request->filled('priority')) { $query->where('priority', $request->priority); }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $complaints = $query->latest()->paginate(15);

        // For assign dropdown
        $managers = Manager::where('status', 'active')->get();

        return view('manager.complaints.index', compact('complaints', 'managers'));
    }

    /**
     * View a single complaint with full activity log.
     */
    public function show($id)
    {
        $manager = Auth::guard('manager')->user();

        $query = Complaint::on('complaints')->where('id', $id);

        if ($manager->isCoManager()) {
            $query->where('assigned_manager_id', $manager->id);
        }

        $complaint = $query->firstOrFail();

        $updates = ComplaintUpdate::on('complaints')
            ->where('complaint_id', $id)
            ->oldest()
            ->get();

        $managers = Manager::where('status', 'active')->get();

        return view('manager.complaints.show', compact('complaint', 'updates', 'managers'));
    }

    /**
     * Update status, add resolution notes.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'           => 'required|in:open,in_progress,resolved,closed,rejected',
            'resolution_notes' => 'nullable|string',
            'comment'          => 'required|string|min:5',
        ]);

        $manager = Auth::guard('manager')->user();

        $complaint = Complaint::on('complaints')->findOrFail($id);
        $oldStatus = $complaint->status;

        $complaint->status = $request->status;

        if (in_array($request->status, ['resolved', 'closed'])) {
            $complaint->resolved_at     = now();
            $complaint->resolution_notes = $request->resolution_notes;
        }

        $complaint->save();

        ComplaintUpdate::on('complaints')->create([
            'complaint_id'    => $complaint->id,
            'updated_by_name' => $manager->name,
            'updated_by_role' => $manager->role,
            'status_from'     => $oldStatus,
            'status_to'       => $request->status,
            'comment'         => $request->comment,
        ]);

        return back()->with('success', 'Complaint status updated to: ' . ucfirst(str_replace('_', ' ', $request->status)));
    }

    /**
     * Assign a complaint to a manager/co-manager.
     */
    public function assign(Request $request, $id)
    {
        $request->validate([
            'assigned_manager_id' => 'required|exists:mysql.managers,id',
        ]);

        $currentManager = Auth::guard('manager')->user();

        $assignedManager = Manager::findOrFail($request->assigned_manager_id);

        $complaint = Complaint::on('complaints')->findOrFail($id);
        $oldStatus = $complaint->status;

        $complaint->assigned_manager_id   = $assignedManager->id;
        $complaint->assigned_manager_name = $assignedManager->name;
        $complaint->assigned_at           = now();

        // Auto-set status to 'open' when assigned (if still pending)
        if ($complaint->status === 'pending') {
            $complaint->status = 'open';
        }

        $complaint->save();

        ComplaintUpdate::on('complaints')->create([
            'complaint_id'    => $complaint->id,
            'updated_by_name' => $currentManager->name,
            'updated_by_role' => $currentManager->role,
            'status_from'     => $oldStatus,
            'status_to'       => $complaint->status,
            'comment'         => "Complaint assigned to {$assignedManager->name} ({$assignedManager->role}).",
        ]);

        return back()->with('success', "Complaint assigned to {$assignedManager->name}.");
    }

    /**
     * Add a comment/note without changing status.
     */
    public function addComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|min:5',
        ]);

        $manager   = Auth::guard('manager')->user();
        $complaint = Complaint::on('complaints')->findOrFail($id);

        ComplaintUpdate::on('complaints')->create([
            'complaint_id'    => $complaint->id,
            'updated_by_name' => $manager->name,
            'updated_by_role' => $manager->role,
            'status_from'     => $complaint->status,
            'status_to'       => $complaint->status,
            'comment'         => $request->comment,
        ]);

        return back()->with('success', 'Note added successfully.');
    }
}
