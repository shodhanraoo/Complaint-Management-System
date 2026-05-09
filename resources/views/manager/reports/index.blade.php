@extends('layouts.app')
@section('title', 'Reports & Analytics – CMS')
@section('page-title', 'Reports & Analytics')

@section('content')

{{-- Date Filter --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto" style="font-size:.83rem;font-weight:600;color:#475569;padding-top:30px;">Date Range:</div>
            <div class="col-md-2">
                <label class="form-label">From</label>
                <input type="date" name="date_from" class="form-control" value="{{ $from }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">To</label>
                <input type="date" name="date_to" class="form-control" value="{{ $to }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-bar-chart-line me-1"></i> Generate Report
                </button>
                <a href="{{ route('manager.reports') }}" class="btn btn-outline-secondary ms-1">Reset</a>
            </div>
            <div class="col-auto ms-auto" style="padding-top:26px;">
                <span style="font-size:.8rem;color:#94a3b8;">
                    Showing: <strong style="color:#334155;">{{ \Carbon\Carbon::parse($from)->format('d M Y') }}</strong>
                    → <strong style="color:#334155;">{{ \Carbon\Carbon::parse($to)->format('d M Y') }}</strong>
                </span>
            </div>
        </form>
    </div>
</div>

{{-- Overview KPI Cards --}}
<div class="row g-3 mb-4">
    @php
        $kpis = [
            ['label'=>'Total Complaints',    'val'=>$overview['total'],           'icon'=>'bi-folder2-open',           'bg'=>'#eff4ff','cl'=>'#1a56db'],
            ['label'=>'Resolved',            'val'=>$overview['resolved'],         'icon'=>'bi-check-circle-fill',      'bg'=>'#dcfce7','cl'=>'#166534'],
            ['label'=>'Resolution Rate',     'val'=>$overview['resolution_rate'].'%','icon'=>'bi-graph-up-arrow',       'bg'=>'#f0fdf4','cl'=>'#166534'],
            ['label'=>'Avg. Resolution Time','val'=>$avgResolutionHours.'h',       'icon'=>'bi-clock-history',          'bg'=>'#ede9fe','cl'=>'#5b21b6'],
            ['label'=>'Pending',             'val'=>$overview['pending'],          'icon'=>'bi-hourglass-split',        'bg'=>'#fef3c7','cl'=>'#92400e'],
            ['label'=>'Critical Open',       'val'=>$overview['critical_open'],    'icon'=>'bi-exclamation-triangle-fill','bg'=>'#fee2e2','cl'=>'#991b1b'],
        ];
    @endphp
    @foreach($kpis as $k)
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:{{ $k['bg'] }};color:{{ $k['cl'] }};">
                <i class="bi {{ $k['icon'] }}"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1.5rem;">{{ $k['val'] }}</div>
                <div class="stat-label">{{ $k['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Charts Row 1: Trend + Status --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-graph-up me-2 text-primary"></i>
                Daily Complaints Trend
            </div>
            <div class="card-body">
                <canvas id="trendChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart-fill me-2" style="color:#8b5cf6;"></i>By Status</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                @if(array_sum($byStatus) > 0)
                    <canvas id="statusChart" height="240"></canvas>
                @else
                    <div style="color:#94a3b8;text-align:center;">No data in selected range.</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Charts Row 2: Category + Priority + Manager --}}
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-tags-fill me-2" style="color:#06b6d4;"></i>By Category</div>
            <div class="card-body">
                @if(array_sum($byCategory) > 0)
                    <canvas id="categoryChart" height="250"></canvas>
                @else
                    <div class="text-center py-4" style="color:#94a3b8;">No data.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-lightning-fill me-2" style="color:#f59e0b;"></i>By Priority</div>
            <div class="card-body d-flex align-items-center">
                @if(array_sum($byPriority) > 0)
                    <canvas id="priorityChart" height="250"></canvas>
                @else
                    <div class="text-center w-100 py-4" style="color:#94a3b8;">No data.</div>
                @endif
            </div>
        </div>
    </div>

    @if(!empty($byManager))
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-people-fill me-2" style="color:#22c55e;"></i>By Assigned Manager</div>
            <div class="card-body">
                <canvas id="managerChart" height="250"></canvas>
            </div>
        </div>
    </div>
    @endif
</div>

{{-- Recently Resolved Table --}}
@if($recentResolved->count())
<div class="card">
    <div class="card-header"><i class="bi bi-check-all me-2" style="color:#22c55e;"></i>Recently Resolved Complaints</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Title</th>
                        <th>User</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Assigned To</th>
                        <th>Submitted</th>
                        <th>Resolved</th>
                        <th>Time to Resolve</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentResolved as $c)
                    <tr>
                        <td><code style="font-size:.75rem;color:#1a56db;">{{ $c->complaint_number }}</code></td>
                        <td style="max-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:500;font-size:.82rem;">{{ $c->title }}</td>
                        <td style="font-size:.8rem;">{{ $c->user_name }}</td>
                        <td style="font-size:.75rem;color:#64748b;">{{ $c->category }}</td>
                        <td><span class="badge-priority badge-{{ $c->priority }}">{{ $c->priority }}</span></td>
                        <td style="font-size:.8rem;">{{ $c->assigned_manager_name ?? '—' }}</td>
                        <td style="font-size:.75rem;color:#94a3b8;">{{ $c->created_at->format('d M Y') }}</td>
                        <td style="font-size:.75rem;color:#94a3b8;">{{ $c->resolved_at ? $c->resolved_at->format('d M Y') : '—' }}</td>
                        <td style="font-size:.75rem;color:#166534;font-weight:600;">
                            @if($c->resolved_at)
                                {{ $c->created_at->diffInHours($c->resolved_at) }}h
                            @else —
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('manager.complaints.show', $c->id) }}" style="font-size:.75rem;color:#1a56db;text-decoration:none;">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
// ── Color palettes ─────────────────────────────────────────────────────────
const statusColors = {
    pending:     { bg:'#fef3c7', border:'#f59e0b' },
    open:        { bg:'#dbeafe', border:'#3b82f6' },
    in_progress: { bg:'#ede9fe', border:'#8b5cf6' },
    resolved:    { bg:'#dcfce7', border:'#22c55e' },
    closed:      { bg:'#f1f5f9', border:'#94a3b8' },
    rejected:    { bg:'#fee2e2', border:'#ef4444' },
};

const catPalette = ['#dbeafe','#dcfce7','#fef3c7','#ede9fe','#fee2e2','#e0f2fe','#f0fdf4'];
const catBorders = ['#3b82f6','#22c55e','#f59e0b','#8b5cf6','#ef4444','#06b6d4','#4ade80'];

// ── Trend Chart ────────────────────────────────────────────────────────────
@if($dailyTrend->count())
const trendCtx = document.getElementById('trendChart').getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($dailyTrend->pluck('date')) !!},
        datasets: [
            {
                label: 'Submitted',
                data: {!! json_encode($dailyTrend->pluck('submitted')) !!},
                borderColor: '#1a56db',
                backgroundColor: 'rgba(26,86,219,.08)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#1a56db',
                pointRadius: 4,
            },
            {
                label: 'Resolved',
                data: {!! json_encode($dailyTrend->pluck('resolved_count')) !!},
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34,197,94,.08)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#22c55e',
                pointRadius: 4,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top', labels: { font: { size: 11 }, padding: 12, boxWidth: 12 } } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 } } },
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 }, precision: 0 } }
        }
    }
});
@endif

// ── Status Doughnut ────────────────────────────────────────────────────────
@if(array_sum($byStatus) > 0)
const statusData = {!! json_encode($byStatus) !!};
const sLabels = Object.keys(statusData).map(k => k.replace('_',' '));
const sVals   = Object.values(statusData);
const sBg     = Object.keys(statusData).map(k => (statusColors[k] || {bg:'#e2e8f0'}).bg);
const sBorder = Object.keys(statusData).map(k => (statusColors[k] || {border:'#94a3b8'}).border);

new Chart(document.getElementById('statusChart').getContext('2d'), {
    type: 'doughnut',
    data: { labels: sLabels, datasets: [{ data: sVals, backgroundColor: sBg, borderColor: sBorder, borderWidth: 2, hoverOffset: 6 }] },
    options: { cutout: '68%', plugins: { legend: { position: 'bottom', labels: { font: { size: 10 }, padding: 8, boxWidth: 10 } } } }
});
@endif

// ── Category Bar ───────────────────────────────────────────────────────────
@if(array_sum($byCategory) > 0)
new Chart(document.getElementById('categoryChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($byCategory)) !!},
        datasets: [{
            label: 'Complaints',
            data: {!! json_encode(array_values($byCategory)) !!},
            backgroundColor: catPalette,
            borderColor: catBorders,
            borderWidth: 1.5,
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 }, precision: 0 } },
            y: { grid: { display: false }, ticks: { font: { size: 10 } } }
        }
    }
});
@endif

// ── Priority Doughnut ──────────────────────────────────────────────────────
@if(array_sum($byPriority) > 0)
new Chart(document.getElementById('priorityChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Low','Medium','High','Critical'],
        datasets: [{
            data: [
                {!! $byPriority['low']      ?? 0 !!},
                {!! $byPriority['medium']   ?? 0 !!},
                {!! $byPriority['high']     ?? 0 !!},
                {!! $byPriority['critical'] ?? 0 !!}
            ],
            backgroundColor: ['#dcfce7','#dbeafe','#fef3c7','#fee2e2'],
            borderColor:     ['#22c55e','#3b82f6','#f59e0b','#ef4444'],
            borderWidth: 2, hoverOffset: 6
        }]
    },
    options: { cutout: '65%', plugins: { legend: { position: 'bottom', labels: { font:{ size:10 }, padding:8, boxWidth:10 } } } }
});
@endif

// ── Manager Bar ────────────────────────────────────────────────────────────
@if(!empty($byManager))
new Chart(document.getElementById('managerChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($byManager)) !!},
        datasets: [{
            label: 'Assigned',
            data: {!! json_encode(array_values($byManager)) !!},
            backgroundColor: '#dbeafe',
            borderColor: '#3b82f6',
            borderWidth: 1.5,
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, grid: { color:'#f1f5f9' }, ticks: { font:{size:10}, precision:0 } },
            y: { grid: { display: false }, ticks: { font:{size:10} } }
        }
    }
});
@endif
</script>
@endpush
