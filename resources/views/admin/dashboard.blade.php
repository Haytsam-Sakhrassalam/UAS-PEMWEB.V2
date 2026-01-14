@extends('layouts.admin')

@section('content')
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="sp-card">
                <div class="d-flex justify-content-between align-items-center">
                    <h6>Daily Report</h6>
                    <small class="text-muted">Female • Male</small>
                </div>

                <div class="sp-chart sp-chart--sm">
                    <canvas id="chartDaily"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sp-card">
                <div class="d-flex justify-content-between align-items-center">
                    <h6>Weekly Report</h6>
                    <small class="text-muted">Female • Male</small>
                </div>

                <div class="sp-chart sp-chart--sm">
                    <canvas id="chartWeekly"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sp-card">
                <div class="d-flex justify-content-between align-items-center">
                    <h6>Monthly Report</h6>
                    <small class="text-muted">Female • Male</small>
                </div>

                <div class="sp-chart sp-chart--sm">
                    <canvas id="chartMonthly"></canvas>
                </div>
            </div>
        </div>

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
                    <div class="label">Female Users</div>
                    <div class="value">{{ $metrics['femaleUsers'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-person"></i></div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="sp-card metric">
                <div>
                    <div class="label">Male Users</div>
                    <div class="value">{{ $metrics['maleUsers'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-person-fill"></i></div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="sp-card metric">
                <div>
                    <div class="label">Average Time</div>
                    <div class="value">{{ $metrics['avgTime'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-clock"></i></div>
            </div>
        </div>

        <div class="col-12">
            <div class="sp-card">
                <div class="d-flex justify-content-between align-items-center">
                    <h6>Average Users Sleep Time</h6>
                    <small class="text-muted">Female • Male</small>
                </div>

                <div class="sp-chart sp-chart--lg">
                    <canvas id="chartAvg"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
    const daily = @json($charts['daily']);
    const weekly = @json($charts['weekly']);
    const monthly = @json($charts['monthly']);

    const dailyMale = daily.map(v => Math.max(0, v - 2));
    const weeklyMale = weekly.map(v => Math.max(0, v - 5));
    const monthlyMale = monthly.map(v => Math.max(0, v - 6));

    const commonBar = {
    responsive: true,
    maintainAspectRatio: false,
    animation: false,
    resizeDelay: 200,
    plugins: {
        legend: { display: false, labels: { color: 'rgba(255,255,255,.75)' } },
        tooltip: { enabled: true }
    },
    scales: {
        x: { grid: { display: false }, ticks: { color: 'rgba(255,255,255,.70)' } },
        y: { grid: { color: 'rgba(255,255,255,.10)' }, ticks: { color: 'rgba(255,255,255,.70)' } }
    }
    };


    new Chart(document.getElementById('chartDaily'), {
        type: 'bar',
        data: {
            labels: ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'],
            datasets: [
                { label: 'Female', data: daily, backgroundColor: 'rgba(213,91,91,.85)', borderRadius: 6 },
                { label: 'Male', data: dailyMale, backgroundColor: 'rgba(132,98,255,.60)', borderRadius: 6 }
            ]
        },
        options: commonBar
    });

    new Chart(document.getElementById('chartWeekly'), {
        type: 'bar',
        data: {
            labels: ['Week 1','Week 2','Week 3','Week 4'],
            datasets: [
                { label: 'Female', data: weekly, backgroundColor: 'rgba(213,91,91,.85)', borderRadius: 6 },
                { label: 'Male', data: weeklyMale, backgroundColor: 'rgba(132,98,255,.60)', borderRadius: 6 }
            ]
        },
        options: commonBar
    });

    new Chart(document.getElementById('chartMonthly'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [
                { label: 'Female', data: monthly, backgroundColor: 'rgba(213,91,91,.85)', borderRadius: 6 },
                { label: 'Male', data: monthlyMale, backgroundColor: 'rgba(132,98,255,.60)', borderRadius: 6 }
            ]
        },
        options: commonBar
    });

    new Chart(document.getElementById('chartAvg'), {
        type: 'line',
        data: {
            labels: @json($charts['avgSleepLabels']),
            datasets: [
                {
                    label: 'Female',
                    data: @json($charts['avgSleepFemale']),
                    borderColor: 'rgba(132,98,255,.95)',
                    tension: .35,
                    pointRadius: 0,
                },
                {
                    label: 'Male',
                    data: @json($charts['avgSleepMale']),
                    borderColor: 'rgba(213,91,91,.95)',
                    tension: .35,
                    pointRadius: 0,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            resizeDelay: 200,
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
