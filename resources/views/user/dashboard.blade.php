@extends('layouts.app')

@section('title', 'My Dashboard – CMS')
@section('page-title', 'My Dashboard')

@section('content')

{{-- Welcome Banner --}}
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h4 class="mb-1" style="font-weight:700;color:#0f172a;">
            Welcome back, {{ $user->name }}! 👋
        </h4>
        <p class="mb-0" style="color:#64748b;font-size:.875rem;">
            Here's an overview of your complaints as of {{ now()->format('d M Y') }}.
        </p>
    </div>
    <a href="{{ route('user.complaints.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> New Complaint
    </a>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    @php
        $statItems = [
            ['label' => 'Total Submitted',  'val' => $stats['total'],       'icon' => 'bi-folder2-open',     'bg' => '#eff4ff', 'color' => '#1a56db'],
            ['label' => 'Pending Review',   'val' => $stats['pending'],     'icon' => 'bi-hourglass-split',  'bg' => '#fef3c7', 'color' => '#92400e'],
            ['label' => 'In Progress',      'val' => $stats['in_progress'], 'icon' => 'bi-arrow-repeat',     'bg' => '#ede9fe', 'color' => '#5b21b6'],
            ['label' => 'Resolved',         'val' => $stats['resolved'],    'icon' => 'bi-check-circle-fill','bg' => '#dcfce7', 'color' => '#166534'],
            ['label' => 'Open',             'val' => $stats['open'],        'icon' => 'bi-envelope-open',    'bg' => '#dbeafe', 'color' => '#1e40af'],
            ['label' => 'Rejected',         'val' => $stats['rejected'],    'icon' => 'bi-x-circle',         'bg' => '#fee2e2', 'color' => '#991b1b'],
        ];
    @endphp

    @foreach($statItems as $s)
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:{{ $s['bg'] }};color:{{ $s['color'] }};">
                <i class="bi {{ $s['icon'] }}"></i>
            </div>
            <div>
                <div class="stat-val">{{ $s['val'] }}</div>
                <div class="stat-label">{{ $s['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- Recent Complaints --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Recent Complaints</span>
                <a href="{{ route('user.complaints.index') }}" class="btn btn-sm btn-outline-primary" style="font-size:.78rem;">View All</a>
            </div>
            <div class="card-body p-0">
                @if($recentComplaints->isEmpty())
                    <div class="text-center py-5" style="color:#94a3b8;">
                        <i class="bi bi-inbox" style="font-size:2.5rem;display:block;margin-bottom:12px;"></i>
                        <p class="mb-0">No complaints submitted yet.</p>
                        <a href="{{ route('user.complaints.create') }}" class="btn btn-primary btn-sm mt-3">Submit Your First Complaint</a>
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
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentComplaints as $c)
                                <tr>
                                    <td><code style="font-size:.78rem;color:#1a56db;">{{ $c->complaint_number }}</code></td>
                                    <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $c->title }}</td>
                                    <td><span style="font-size:.78rem;color:#64748b;">{{ $c->category }}</span></td>
                                    <td><span class="badge-priority badge-{{ $c->priority }}">{{ $c->priority }}</span></td>
                                    <td><span class="badge-status badge-{{ $c->status }}">{{ str_replace('_',' ',$c->status) }}</span></td>
                                    <td style="font-size:.8rem;color:#94a3b8;">{{ $c->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('user.complaints.show', $c->id) }}" class="btn btn-sm" style="background:#eff4ff;color:#1a56db;font-size:.75rem;border-radius:6px;">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Quick Actions + Status Summary --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-lightning-charge-fill me-2" style="color:#f59e0b;"></i>Quick Actions</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('user.complaints.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle"></i> Submit New Complaint
                </a>
                <a href="{{ route('user.complaints.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2" style="font-size:.875rem;">
                    <i class="bi bi-list-ul"></i> View All My Complaints
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-pie-chart-fill me-2" style="color:#8b5cf6;"></i>Status Overview</div>
            <div class="card-body">
                @if($stats['total'] > 0)
                    <canvas id="statusChart" height="200"></canvas>
                @else
                    <div class="text-center py-3" style="color:#94a3b8;font-size:.85rem;">No data yet.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
@if($stats['total'] > 0)
const ctx = document.getElementById('statusChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Open', 'In Progress', 'Resolved', 'Rejected'],
        datasets: [{
            data: [{{ $stats['pending'] }}, {{ $stats['open'] }}, {{ $stats['in_progress'] }}, {{ $stats['resolved'] }}, {{ $stats['rejected'] }}],
            backgroundColor: ['#fef3c7','#dbeafe','#ede9fe','#dcfce7','#fee2e2'],
            borderColor:     ['#f59e0b','#3b82f6','#8b5cf6','#22c55e','#ef4444'],
            borderWidth: 2,
            hoverOffset: 6
        }]
    },
    options: {
        cutout: '70%',
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12, boxWidth: 12 } }
        }
    }
});
@endif
</script>
@endpush
