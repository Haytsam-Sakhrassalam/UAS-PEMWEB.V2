@extends('layouts.admin')

@section('content')
    <div class="row g-3">
        <div class="col-md-3">
            <div class="sp-card metric">
                <div>
                    <div class="label">Total Users</div>
                    <div class="value">{{ $metrics['totalUsers'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-people"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sp-card metric">
                <div>
                    <div class="label">Insomnia Cases</div>
                    <div class="value">{{ $metrics['insomniaCases'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-emoji-frown"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sp-card metric">
                <div>
                    <div class="label">Time to Sleep</div>
                    <div class="value">{{ $metrics['timeToSleep'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sp-card metric">
                <div>
                    <div class="label">Average Sleep Time</div>
                    <div class="value">{{ $metrics['avgSleepTime'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-moon-stars"></i></div>
            </div>
        </div>

        <div class="col-12">
            <div class="sp-card">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="fw-semibold">{{ ucfirst($period) }}</div>

                    <div class="d-flex gap-2 align-items-center">
                        <select class="form-select form-select-sm" style="width:110px; background:rgba(42,47,85,.80); border:1px solid rgba(255,255,255,.08); color:#fff;" onchange="window.location.href='{{ route('admin.insomnia') }}?period=' + this.value;">
                            <option value="daily" {{ $period==='daily'?'selected':'' }}>Daily</option>
                            <option value="weekly" {{ $period==='weekly'?'selected':'' }}>Weekly</option>
                            <option value="monthly" {{ $period==='monthly'?'selected':'' }}>Monthly</option>
                        </select>
                        <small class="text-muted">{{ $chart['dateLabel'] }}</small>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-lg-8">
                        <div class="sp-card" style="background:rgba(58,63,99,.35);">
                            <h6 class="mb-2">Users</h6>
                            <div style="height:320px;">
                                <canvas id="insomniaChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="sp-card" style="background:rgba(58,63,99,.35);">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Alert Insomnia Terbaru</h6>
                                <i class="bi bi-bell"></i>
                            </div>

                            <div class="mt-3" style="display:flex; flex-direction:column; gap:10px;">
                                @foreach($alerts as $a)
                                    <div class="sp-card" style="background:rgba(42,47,85,.55);">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">{{ $a['date'] }}</small>
                                            <small class="text-muted"><i class="bi bi-exclamation-triangle"></i></small>
                                        </div>
                                        <div class="mt-1 small"><span class="text-muted">User ID</span> <span class="fw-semibold">{{ $a['user_id'] }}</span></div>
                                        <div class="mt-2 d-flex justify-content-between small">
                                            <div>
                                                <div class="text-muted">Avg Duration</div>
                                                <div class="fw-semibold">{{ $a['avg_duration'] }}</div>
                                            </div>
                                            <div class="text-end">
                                                <div class="text-muted">Time to Sleep</div>
                                                <div class="fw-semibold">{{ $a['avg_time_to_sleep'] }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
    const labels = @json($chart['labels']);
    const data = @json($chart['data']);

    new Chart(document.getElementById('insomniaChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Users',
                data: data,
                backgroundColor: 'rgba(213,91,91,.85)',
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: 'rgba(255,255,255,.65)' } },
                y: { grid: { color: 'rgba(255,255,255,.08)' }, ticks: { color: 'rgba(255,255,255,.65)' } }
            }
        }
    });
})();
</script>
@endpush
