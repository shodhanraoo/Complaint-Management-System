@extends('layouts.app')
@section('title', 'Manage Complaints – CMS')
@section('page-title', 'All Complaints')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <h5 class="mb-0" style="font-weight:700;">Complaint Management</h5>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Ref, title, user name…" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    @foreach(['pending','open','in_progress','resolved','closed','rejected'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-select">
                    <option value="">All</option>
                    @foreach(['low','medium','high','critical'] as $p)
                        <option value="{{ $p }}" {{ request('priority') == $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All</option>
                    @foreach(['Product Issue','Service Issue','Billing Issue','Technical Issue','Delivery Issue','Staff Behavior','Other'] as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label">From</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-1">
                <label class="form-label">To</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('manager.complaints.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span>
            <i class="bi bi-table me-2 text-primary"></i>
            Complaints
            <span style="background:#eff4ff;color:#1a56db;padding:2px 10px;border-radius:12px;font-size:.78rem;font-weight:700;margin-left:6px;">
                {{ $complaints->total() }}
            </span>
        </span>
    </div>
    <div class="card-body p-0">
        @if($complaints->isEmpty())
            <div class="text-center py-5" style="color:#94a3b8;">
                <i class="bi bi-inbox" style="font-size:3rem;display:block;margin-bottom:12px;"></i>
                <p>No complaints found matching your filters.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Title</th>
                            <th>User</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Assigned To</th>
                            <th>Submitted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($complaints as $c)
                        <tr>
                            <td><code style="font-size:.78rem;color:#1a56db;">{{ $c->complaint_number }}</code></td>
                            <td style="max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:500;">{{ $c->title }}</td>
                            <td>
                                <div style="font-size:.82rem;font-weight:600;color:#334155;">{{ $c->user_name }}</div>
                                <div style="font-size:.72rem;color:#94a3b8;">{{ $c->user_email }}</div>
                            </td>
                            <td style="font-size:.78rem;color:#64748b;">{{ $c->category }}</td>
                            <td><span class="badge-priority badge-{{ $c->priority }}">{{ $c->priority }}</span></td>
                            <td><span class="badge-status badge-{{ $c->status }}">{{ str_replace('_',' ',$c->status) }}</span></td>
                            <td style="font-size:.8rem;color:#64748b;">
                                @if($c->assigned_manager_name)
                                    <i class="bi bi-person-check-fill me-1" style="color:#22c55e;"></i>{{ $c->assigned_manager_name }}
                                @else
                                    <span style="color:#ef4444;font-size:.75rem;">Unassigned</span>
                                @endif
                            </td>
                            <td style="font-size:.78rem;color:#94a3b8;">{{ $c->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('manager.complaints.show', $c->id) }}" class="btn btn-sm d-inline-flex align-items-center gap-1" style="background:#eff4ff;color:#1a56db;font-size:.75rem;border-radius:6px;">
                                    <i class="bi bi-eye"></i> Manage
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center py-3">
                {{ $complaints->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
