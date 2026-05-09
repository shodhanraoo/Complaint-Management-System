@extends('layouts.app')
@section('title', 'Manage – ' . $complaint->complaint_number)
@section('page-title', 'Complaint Details')

@section('content')
<div class="mb-3">
    <a href="{{ route('manager.complaints.index') }}" style="color:#64748b;text-decoration:none;font-size:.875rem;">
        <i class="bi bi-arrow-left me-1"></i> Back to All Complaints
    </a>
</div>

<div class="row g-4">
    {{-- Left: Details + Timeline --}}
    <div class="col-lg-8">
        {{-- Header card --}}
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <code style="color:#1a56db;font-size:.85rem;">{{ $complaint->complaint_number }}</code>
                    <span class="badge-status badge-{{ $complaint->status }}">{{ str_replace('_',' ',$complaint->status) }}</span>
                    <span class="badge-priority badge-{{ $complaint->priority }}">{{ $complaint->priority }}</span>
                </div>
                <span style="font-size:.78rem;color:#94a3b8;">Submitted {{ $complaint->created_at->diffForHumans() }}</span>
            </div>
            <div class="card-body">
                <h5 style="font-weight:700;color:#0f172a;margin-bottom:8px;">{{ $complaint->title }}</h5>
                <div class="d-flex gap-3 mb-4 flex-wrap" style="font-size:.8rem;color:#64748b;">
                    <span><i class="bi bi-tag me-1"></i>{{ $complaint->category }}</span>
                    <span><i class="bi bi-person me-1"></i>{{ $complaint->user_name }} ({{ $complaint->user_email }})</span>
                    @if($complaint->user_phone)
                        <span><i class="bi bi-telephone me-1"></i>{{ $complaint->user_phone }}</span>
                    @endif
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $complaint->created_at->format('d M Y, h:i A') }}</span>
                </div>

                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:18px;">
                    <h6 style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:10px;">Description</h6>
                    <p style="margin:0;line-height:1.75;color:#334155;font-size:.9rem;">{{ $complaint->description }}</p>
                </div>

                @if($complaint->attachments && count($complaint->attachments))
                <div class="mt-3">
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach($complaint->attachments as $f)
                        <a href="{{ asset('storage/'.$f) }}" target="_blank" class="d-flex align-items-center gap-1 p-2 rounded" style="background:#f1f5f9;border:1px solid #e2e8f0;text-decoration:none;font-size:.78rem;color:#334155;">
                            <i class="bi bi-paperclip"></i> {{ basename($f) }}
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($complaint->resolution_notes)
                <div class="mt-3" style="background:#dcfce7;border:1px solid #bbf7d0;border-radius:10px;padding:16px;">
                    <h6 style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#166534;margin-bottom:8px;">
                        <i class="bi bi-check-circle-fill me-1"></i> Resolution Notes
                    </h6>
                    <p style="margin:0;color:#166534;font-size:.875rem;line-height:1.6;">{{ $complaint->resolution_notes }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Activity Timeline --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-activity me-2" style="color:#8b5cf6;"></i>Activity Timeline</div>
            <div class="card-body">
                @if($updates->isEmpty())
                    <p style="color:#94a3b8;font-size:.875rem;">No activity yet.</p>
                @else
                    <div class="timeline">
                        @foreach($updates as $update)
                        <div class="timeline-item">
                            <div class="timeline-dot" style="
                                @if(in_array($update->updated_by_role, ['manager','co_manager'])) background:#f59e0b;box-shadow:0 0 0 2px #f59e0b;
                                @elseif($update->status_to == 'resolved') background:#22c55e;box-shadow:0 0 0 2px #22c55e;
                                @else background:#1a56db;box-shadow:0 0 0 2px #1a56db;
                                @endif
                            "></div>
                            <div class="timeline-meta">
                                <strong style="color:#334155;">{{ $update->updated_by_name }}</strong>
                                <span style="background:{{ $update->updated_by_role == 'user' ? '#dbeafe' : '#fef3c7' }};color:{{ $update->updated_by_role == 'user' ? '#1e40af' : '#92400e' }};padding:1px 7px;border-radius:10px;font-size:.68rem;font-weight:600;margin:0 6px;">
                                    {{ ucwords(str_replace('_',' ',$update->updated_by_role)) }}
                                </span>
                                · {{ $update->created_at->format('d M Y, h:i A') }}
                            </div>
                            <div class="timeline-body">
                                @if($update->status_from && $update->status_from !== $update->status_to)
                                <div class="d-flex align-items-center gap-2 mb-2" style="font-size:.75rem;">
                                    <span class="badge-status badge-{{ $update->status_from }}" style="font-size:.68rem;">{{ str_replace('_',' ',$update->status_from) }}</span>
                                    <i class="bi bi-arrow-right" style="color:#94a3b8;"></i>
                                    <span class="badge-status badge-{{ $update->status_to }}" style="font-size:.68rem;">{{ str_replace('_',' ',$update->status_to) }}</span>
                                </div>
                                @endif
                                <p style="margin:0;color:#334155;">{{ $update->comment }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif

                {{-- Add comment --}}
                <div class="mt-4 pt-3" style="border-top:1px solid #f1f5f9;">
                    <h6 style="font-size:.83rem;font-weight:700;margin-bottom:10px;">Add Note / Comment</h6>
                    <form action="{{ route('manager.complaints.comment', $complaint->id) }}" method="POST">
                        @csrf
                        <textarea name="comment" class="form-control mb-2" rows="2" placeholder="Internal note or update…" required></textarea>
                        <button class="btn btn-outline-primary btn-sm"><i class="bi bi-chat-left me-1"></i> Add Note</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Actions --}}
    <div class="col-lg-4">

        {{-- Update Status --}}
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-arrow-left-right me-2 text-primary"></i>Update Status</div>
            <div class="card-body">
                <form action="{{ route('manager.complaints.update-status', $complaint->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">New Status</label>
                        <select name="status" class="form-select" required>
                            <option value="">Select status…</option>
                            @foreach(['open','in_progress','resolved','closed','rejected'] as $s)
                                <option value="{{ $s }}" {{ $complaint->status == $s ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_',' ',$s)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3" id="resolutionBlock">
                        <label class="form-label">Resolution Notes</label>
                        <textarea name="resolution_notes" class="form-control" rows="3" placeholder="Describe how this was resolved…">{{ $complaint->resolution_notes }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Comment <span style="color:#ef4444">*</span></label>
                        <textarea name="comment" class="form-control" rows="2" placeholder="Brief note about this update…" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1"></i> Update Status
                    </button>
                </form>
            </div>
        </div>

        {{-- Assign --}}
        @if(Auth::guard('manager')->user()->isManager())
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-person-check me-2" style="color:#f59e0b;"></i>Assign Complaint</div>
            <div class="card-body">
                <form action="{{ route('manager.complaints.assign', $complaint->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Assign To</label>
                        <select name="assigned_manager_id" class="form-select" required>
                            <option value="">Select manager…</option>
                            @foreach($managers as $m)
                                <option value="{{ $m->id }}" {{ $complaint->assigned_manager_id == $m->id ? 'selected' : '' }}>
                                    {{ $m->name }} ({{ ucwords(str_replace('_',' ',$m->role)) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn w-100" style="background:#fef3c7;color:#92400e;font-weight:600;">
                        <i class="bi bi-person-plus me-1"></i> Assign
                    </button>
                </form>
            </div>
        </div>
        @endif

        {{-- Info Panel --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>Complaint Info</div>
            <div class="card-body">
                @php
                    $rows = [
                        ['Submitted By',  $complaint->user_name],
                        ['Email',         $complaint->user_email],
                        ['Phone',         $complaint->user_phone ?? '—'],
                        ['Category',      $complaint->category],
                        ['Submitted On',  $complaint->created_at->format('d M Y')],
                        ['Assigned To',   $complaint->assigned_manager_name ?? 'Unassigned'],
                        ['Assigned On',   $complaint->assigned_at ? $complaint->assigned_at->format('d M Y') : '—'],
                        ['Resolved On',   $complaint->resolved_at ? $complaint->resolved_at->format('d M Y') : '—'],
                    ];
                @endphp
                @foreach($rows as [$label, $val])
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #f1f5f9;font-size:.82rem;">
                    <span style="color:#94a3b8;font-weight:500;">{{ $label }}</span>
                    <span style="color:#334155;font-weight:600;text-align:right;max-width:60%;word-break:break-word;">{{ $val }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
