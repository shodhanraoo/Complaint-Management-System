<?php

namespace App\Http\Controllers\User;

// app/Http/Controllers/User/ComplaintController.php

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    /**
     * List all complaints for the logged-in user.
     */
    public function index(Request $request)
    {
        $user = Auth::guard('web')->user();

        $query = Complaint::on('complaints')
            ->where('user_id', $user->id);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('complaint_number', 'like', "%$search%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $complaints = $query->latest()->paginate(10);

        return view('user.complaints.index', compact('complaints'));
    }

    /**
     * Show form to submit a new complaint.
     */
    public function create()
    {
        return view('user.complaints.create');
    }

    /**
     * Store a new complaint.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'required|string|min:20',
            'category'    => 'required|string',
            'priority'    => 'required|in:low,medium,high,critical',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $user = Auth::guard('web')->user();

        // Handle file uploads
        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('complaint-attachments', 'public');
                $attachmentPaths[] = $path;
            }
        }

        $complaint = Complaint::on('complaints')->create([
            'complaint_number' => Complaint::generateComplaintNumber(),
            'user_id'          => $user->id,
            'user_name'        => $user->name,
            'user_email'       => $user->email,
            'user_phone'       => $user->phone,
            'title'            => $request->title,
            'description'      => $request->description,
            'category'         => $request->category,
            'priority'         => $request->priority,
            'status'           => 'pending',
            'attachments'      => $attachmentPaths ?: null,
        ]);

        // Log initial activity
        ComplaintUpdate::on('complaints')->create([
            'complaint_id'     => $complaint->id,
            'updated_by_name'  => $user->name,
            'updated_by_role'  => 'user',
            'status_from'      => null,
            'status_to'        => 'pending',
            'comment'          => 'Complaint submitted successfully.',
        ]);

        return redirect()->route('user.complaints.show', $complaint->id)
            ->with('success', 'Your complaint has been submitted. Reference: ' . $complaint->complaint_number);
    }

    /**
     * View a single complaint with its activity log.
     */
    public function show($id)
    {
        $user = Auth::guard('web')->user();

        $complaint = Complaint::on('complaints')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $updates = ComplaintUpdate::on('complaints')
            ->where('complaint_id', $id)
            ->oldest()
            ->get();

        return view('user.complaints.show', compact('complaint', 'updates'));
    }

    /**
     * User can add a comment/follow-up.
     */
    public function addComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|min:5',
        ]);

        $user = Auth::guard('web')->user();

        $complaint = Complaint::on('complaints')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        ComplaintUpdate::on('complaints')->create([
            'complaint_id'     => $complaint->id,
            'updated_by_name'  => $user->name,
            'updated_by_role'  => 'user',
            'status_from'      => $complaint->status,
            'status_to'        => $complaint->status,
            'comment'          => $request->comment,
        ]);

        return back()->with('success', 'Your comment has been added.');
    }
}
