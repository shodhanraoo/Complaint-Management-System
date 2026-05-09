@extends('layouts.app')
@section('title', 'My Complaints – CMS')
@section('page-title', 'My Complaints')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h5 class="mb-1" style="font-weight:700;">All My Complaints</h5>
        <p class="mb-0" style="color:#64748b;font-size:.85rem;">Search, filter, and track all your submitted complaints.</p>
    </div>
    <a href="{{ route('user.complaints.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> New Complaint
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('user.complaints.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search by title or reference…" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(['pending','open','in_progress','resolved','closed','rejected'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach(['Product Issue','Service Issue','Billing Issue','Technical Issue','Delivery Issue','Staff Behavior','Other'] as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('user.complaints.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-body p-0">
        @if($complaints->isEmpty())
            <div class="text-center py-5" style="color:#94a3b8;">
                <i class="bi bi-inbox" style="font-size:3rem;display:block;margin-bottom:12px;"></i>
                <p class="mb-0">No complaints found.</p>
                @if(!request()->hasAny(['search','status','category']))
                    <a href="{{ route('user.complaints.create') }}" class="btn btn-primary btn-sm mt-3">Submit Your First Complaint</a>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Title</th>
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
                            <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:500;">{{ $c->title }}</td>
                            <td><span style="font-size:.78rem;color:#64748b;">{{ $c->category }}</span></td>
                            <td><span class="badge-priority badge-{{ $c->priority }}">{{ $c->priority }}</span></td>
                            <td><span class="badge-status badge-{{ $c->status }}">{{ str_replace('_',' ',$c->status) }}</span></td>
                            <td style="font-size:.82rem;color:#475569;">
                                {{ $c->assigned_manager_name ?? '—' }}
                            </td>
                            <td style="font-size:.8rem;color:#94a3b8;">{{ $c->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('user.complaints.show', $c->id) }}" class="btn btn-sm d-inline-flex align-items-center gap-1" style="background:#eff4ff;color:#1a56db;font-size:.78rem;border-radius:6px;">
                                    <i class="bi bi-eye"></i> View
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
