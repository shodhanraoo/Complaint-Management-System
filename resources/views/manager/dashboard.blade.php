@extends('layouts.app')
@section('title', 'Manager Dashboard – CMS')
@section('page-title', 'Manager Dashboard')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h4 class="mb-1" style="font-weight:700;">
            Welcome, {{ $manager->name }}
            <span style="font-size:.75rem;background:{{ $manager->isManager() ? '#fef3c7' : '#ede9fe' }};color:{{ $manager->isManager() ? '#92400e' : '#5b21b6' }};padding:3px 10px;border-radius:20px;font-weight:600;vertical-align:middle;margin-left:6px;">
                {{ $manager->isManager() ? 'Manager' : 'Co-Manager' }}
            </span>
        </h4>
        <p class="mb-0" style="color:#64748b;font-size:.875rem;">{{ now()->format('l, d F Y') }}</p>
    </div>
    <a href="{{ route('manager.reports') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-bar-chart-line-fill"></i> View Reports
    </a>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label'=>'Total',       'val'=>$stats['total'],       'icon'=>'bi-folder2-open',     'bg'=>'#eff4ff','cl'=>'#1a56db'],
            ['label'=>'Pending',     'val'=>$stats['pending'],     'icon'=>'bi-hourglass-split',  'bg'=>'#fef3c7','cl'=>'#92400e'],
            ['label'=>'Open',        'val'=>$stats['open'],        'icon'=>'bi-envelope-open',    'bg'=>'#dbeafe','cl'=>'#1e40af'],
            ['label'=>'In Progress', 'val'=>$stats['in_progress'], 'icon'=>'bi-arrow-repeat',     'bg'=>'#ede9fe','cl'=>'#5b21b6'],
            ['label'=>'Resolved',    'val'=>$stats['resolved'],    'icon'=>'bi-check-circle-fill','bg'=>'#dcfce7','cl'=>'#166534'],
            ['label'=>'Unassigned',  'val'=>$stats['unassigned'],  'icon'=>'bi-person-dash-fill', 'bg'=>'#fee2e2','cl'=>'#991b1b'],
            ['label'=>'Critical Open','val'=>$stats['critical'],   'icon'=>'bi-exclamation-triangle-fill','bg'=>'#fee2e2','cl'=>'#991b1b'],
            ['label'=>'Closed',      'val'=>$stats['closed'],      'icon'=>'bi-archive-fill',     'bg'=>'#f1f5f9','cl'=>'#475569'],
        ];
    @endphp

    @foreach($cards as $c)
    <div class="col-6 col-sm-4 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:{{ $c['bg'] }};color:{{ $c['cl'] }};">
                <i class="bi {{ $c['icon'] }}"></i>
            </div>
            <div>
                <div class="stat-val">{{ $c['val'] }}</div>
                <div class="stat-label">{{ $c['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- Recent Complaints Table --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-list-task me-2 text-primary"></i>Recent Complaints</span>
                <a href="{{ route('manager.complaints.index') }}" class="btn btn-sm btn-outline-primary" style="font-size:.78rem;">View All</a>
            </div>
            <div class="card-body p-0">
                @if($recentComplaints->isEmpty())
                    <div class="text-center py-5" style="color:#94a3b8;">
                        <i class="bi bi-inbox" style="font-size:2.5rem;display:block;margin-bottom:12px;"></i>
                        <p class="mb-0">No complaints yet.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Reference</th>
                                    <th>Title</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Assigned To</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentComplaints as $c)
                                <tr>
                                    <td><code style="font-size:.78rem;color:#1a56db;">{{ $c->complaint_number }}</code></td>
                                    <td style="max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:500;">{{ $c->title }}</td>
                                    <td><span class="badge-priority badge-{{ $c->priority }}">{{ $c->priority }}</span></td>
                                    <td><span class="badge-status badge-{{ $c->status }}">{{ str_replace('_',' ',$c->status) }}</span></td>
                                    <td style="font-size:.8rem;color:#64748b;">{{ $c->assigned_manager_name ?? '—' }}</td>
                                    <td style="font-size:.78rem;color:#94a3b8;">{{ $c->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('manager.complaints.show', $c->id) }}" class="btn btn-sm" style="background:#eff4ff;color:#1a56db;font-size:.75rem;border-radius:6px;">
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

    {{-- Category Chart --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-pie-chart-fill me-2" style="color:#8b5cf6;"></i>By Category</div>
            <div class="card-body">
                @if($byCategory->isEmpty())
                    <p style="color:#94a3b8;font-size:.85rem;text-align:center;padding:20px 0;">No data yet.</p>
                @else
                    <canvas id="catChart" height="220"></canvas>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-link-45deg me-2" style="color:#06b6d4;"></i>Quick Links</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('manager.complaints.index') }}?status=pending" class="btn btn-sm d-flex align-items-center justify-content-between" style="background:#fef3c7;color:#92400e;border-radius:8px;">
                    <span><i class="bi bi-hourglass-split me-2"></i>Pending Review</span>
                    <span class="fw-bold">{{ $stats['pending'] }}</span>
                </a>
                <a href="{{ route('manager.complaints.index') }}" class="btn btn-sm d-flex align-items-center justify-content-between" style="background:#fee2e2;color:#991b1b;border-radius:8px;">
                    <span><i class="bi bi-person-dash me-2"></i>Unassigned</span>
                    <span class="fw-bold">{{ $stats['unassigned'] }}</span>
                </a>
                <a href="{{ route('manager.reports') }}" class="btn btn-sm d-flex align-items-center gap-2" style="background:#eff4ff;color:#1a56db;border-radius:8px;">
                    <i class="bi bi-bar-chart-line-fill"></i> View Full Analytics Report
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
@if(!$byCategory->isEmpty())
const catCtx = document.getElementById('catChart').getContext('2d');
new Chart(catCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($byCategory->keys()) !!},
        datasets: [{
            data: {!! json_encode($byCategory->values()) !!},
            backgroundColor: ['#dbeafe','#dcfce7','#fef3c7','#ede9fe','#fee2e2','#e0f2fe','#f0fdf4'],
            borderColor:     ['#3b82f6','#22c55e','#f59e0b','#8b5cf6','#ef4444','#06b6d4','#4ade80'],
            borderWidth: 2, hoverOffset: 4
        }]
    },
    options: {
        cutout: '65%',
        plugins: { legend: { position: 'bottom', labels: { font: { size: 10 }, padding: 8, boxWidth: 10 } } }
    }
});
@endif
</script>
@endpush
