@extends('layouts.admin')

@section('content')
    <div class="sp-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div></div>
            <div class="fw-bold">Jurnal Tidur Report</div>

            <div class="d-flex gap-2 align-items-center">
                <select class="form-select form-select-sm" style="width:110px; background:rgba(42,47,85,.80); border:1px solid rgba(255,255,255,.08); color:#fff;" onchange="window.location.href='{{ route('admin.journal') }}?period=' + this.value;">
                    <option value="daily" {{ $period==='daily'?'selected':'' }}>Daily</option>
                    <option value="weekly" {{ $period==='weekly'?'selected':'' }}>Weekly</option>
                    <option value="monthly" {{ $period==='monthly'?'selected':'' }}>Monthly</option>
                </select>
            </div>
        </div>

        <div class="sp-divider"></div>

        <div class="row g-3">
            <div class="col-lg-4">
                @foreach($cards as $c)
                    <div class="sp-card mb-3" style="background:rgba(58,63,99,.55);">
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">{{ $c['date'] }}</small>
                            <small class="text-muted">⭐</small>
                        </div>
                        <div class="mt-2">
                            <div class="small">Average Duration</div>
                            <div class="fw-bold">{{ $c['avg_duration'] }}</div>
                        </div>
                        <div class="mt-2 d-flex justify-content-between">
                            <div>
                                <div class="small text-muted">Average Quality</div>
                                <div class="small fw-semibold">{{ $c['avg_quality'] }}</div>
                            </div>
                            <div class="text-end">
                                <div class="small text-muted">Time to Sleep</div>
                                <div class="small fw-semibold">{{ $c['avg_time_sleep'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-lg-8">
                <div class="sp-card" style="background:rgba(58,63,99,.35);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">{{ $chart['title'] }}</h6>
                        <small class="text-muted">{{ $chart['dateLabel'] ?? '' }}</small>
                    </div>
                    <div style="height:320px;" class="mt-2">
                        <canvas id="journalChart"></canvas>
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
    const type = @json($chart['type']);
    const labels = @json($chart['labels']);
    const data = @json($chart['data']);

    new Chart(document.getElementById('journalChart'), {
        type: type,
        data: {
            labels: labels,
            datasets: [{
                label: 'Users',
                data: data,
                backgroundColor: 'rgba(213,91,91,.75)',
                borderColor: 'rgba(255,255,255,.65)',
                borderWidth: type === 'line' ? 2 : 0,
                tension: .35,
                pointRadius: type === 'line' ? 0 : 0,
                borderRadius: type === 'bar' ? 8 : 0,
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
