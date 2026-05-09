@extends('layouts.app')
@section('title', 'Complaint – ' . $complaint->complaint_number)
@section('page-title', 'Complaint Details')

@section('content')
<div class="mb-3">
    <a href="{{ route('user.complaints.index') }}" style="color:#64748b;text-decoration:none;font-size:.875rem;">
        <i class="bi bi-arrow-left me-1"></i> Back to My Complaints
    </a>
</div>

<div class="row g-4">
    {{-- Main detail card --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <code style="color:#1a56db;font-size:.85rem;">{{ $complaint->complaint_number }}</code>
                    <span class="badge-status badge-{{ $complaint->status }}">{{ str_replace('_',' ',$complaint->status) }}</span>
                    <span class="badge-priority badge-{{ $complaint->priority }}">{{ $complaint->priority }}</span>
                </div>
                <span style="font-size:.78rem;color:#94a3b8;">Submitted {{ $complaint->created_at->diffForHumans() }}</span>
            </div>
            <div class="card-body">
                <h5 style="font-weight:700;color:#0f172a;margin-bottom:6px;">{{ $complaint->title }}</h5>
                <div class="d-flex gap-3 mb-4 flex-wrap" style="font-size:.8rem;color:#64748b;">
                    <span><i class="bi bi-tag me-1"></i>{{ $complaint->category }}</span>
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $complaint->created_at->format('d M Y, h:i A') }}</span>
                    @if($complaint->resolved_at)
                        <span><i class="bi bi-check-circle me-1 text-success"></i>Resolved {{ $complaint->resolved_at->format('d M Y') }}</span>
                    @endif
                </div>

                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:18px;margin-bottom:20px;">
                    <h6 style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:10px;">Description</h6>
                    <p style="margin:0;line-height:1.75;color:#334155;font-size:.9rem;">{{ $complaint->description }}</p>
                </div>

                @if($complaint->resolution_notes)
                    <div style="background:#dcfce7;border:1px solid #bbf7d0;border-radius:10px;padding:16px;">
                        <h6 style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#166534;margin-bottom:8px;">
                            <i class="bi bi-check-circle-fill me-1"></i> Resolution Notes
                        </h6>
                        <p style="margin:0;color:#166534;font-size:.875rem;line-height:1.6;">{{ $complaint->resolution_notes }}</p>
                    </div>
                @endif

                @if($complaint->attachments && count($complaint->attachments))
                    <div class="mt-3">
                        <h6 style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:10px;">Attachments</h6>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($complaint->attachments as $file)
                                <a href="{{ asset('storage/'.$file) }}" target="_blank" class="d-flex align-items-center gap-1 p-2 rounded" style="background:#f1f5f9;border:1px solid #e2e8f0;text-decoration:none;font-size:.78rem;color:#334155;">
                                    <i class="bi bi-paperclip" style="color:#64748b;"></i>
                                    {{ basename($file) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Activity Timeline --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-activity me-2" style="color:#8b5cf6;"></i>Activity Timeline</div>
            <div class="card-body">
                @if($updates->isEmpty())
                    <p style="color:#94a3b8;font-size:.875rem;margin:0;">No activity yet.</p>
                @else
                    <div class="timeline">
                        @foreach($updates as $update)
                        <div class="timeline-item">
                            <div class="timeline-dot" style="
                                @if($update->updated_by_role == 'manager' || $update->updated_by_role == 'co_manager') background:#f59e0b;box-shadow:0 0 0 2px #f59e0b;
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
                                    <div class="d-flex align-items-center gap-2 mb-2" style="font-size:.78rem;">
                                        <span class="badge-status badge-{{ $update->status_from }}" style="font-size:.68rem;">{{ str_replace('_',' ',$update->status_from) }}</span>
                                        <i class="bi bi-arrow-right" style="color:#94a3b8;font-size:.75rem;"></i>
                                        <span class="badge-status badge-{{ $update->status_to }}" style="font-size:.68rem;">{{ str_replace('_',' ',$update->status_to) }}</span>
                                    </div>
                                @endif
                                <p style="margin:0;color:#334155;">{{ $update->comment }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif

                {{-- Add comment form --}}
                @if(!$complaint->isResolved())
                <div class="mt-4 pt-4" style="border-top:1px solid #f1f5f9;">
                    <h6 style="font-size:.83rem;font-weight:700;color:#334155;margin-bottom:12px;">Add a Follow-up Comment</h6>
                    <form action="{{ route('user.complaints.comment', $complaint->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="comment" class="form-control" rows="3" placeholder="Add additional information or follow-up…" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-send me-1"></i> Send Comment
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Sidebar info --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>Complaint Info</div>
            <div class="card-body">
                @php
                    $infoRows = [
                        ['label' => 'Reference',    'value' => $complaint->complaint_number],
                        ['label' => 'Status',       'value' => null, 'badge' => $complaint->status],
                        ['label' => 'Priority',     'value' => null, 'priority' => $complaint->priority],
                        ['label' => 'Category',     'value' => $complaint->category],
                        ['label' => 'Submitted',    'value' => $complaint->created_at->format('d M Y')],
                        ['label' => 'Assigned To',  'value' => $complaint->assigned_manager_name ?? 'Not yet assigned'],
                        ['label' => 'Assigned On',  'value' => $complaint->assigned_at ? $complaint->assigned_at->format('d M Y') : '—'],
                        ['label' => 'Resolved On',  'value' => $complaint->resolved_at ? $complaint->resolved_at->format('d M Y') : '—'],
                    ];
                @endphp
                @foreach($infoRows as $row)
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #f1f5f9;font-size:.83rem;">
                    <span style="color:#94a3b8;font-weight:500;">{{ $row['label'] }}</span>
                    @if(isset($row['badge']))
                        <span class="badge-status badge-{{ $row['badge'] }}">{{ str_replace('_',' ',$row['badge']) }}</span>
                    @elseif(isset($row['priority']))
                        <span class="badge-priority badge-{{ $row['priority'] }}">{{ $row['priority'] }}</span>
                    @else
                        <span style="color:#334155;font-weight:600;">{{ $row['value'] }}</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
