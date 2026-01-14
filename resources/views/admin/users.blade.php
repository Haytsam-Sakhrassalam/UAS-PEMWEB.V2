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
                    <div class="label">Active Users</div>
                    <div class="value">{{ $metrics['activeUsers'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-person-check"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sp-card metric">
                <div>
                    <div class="label">New Users</div>
                    <div class="value">+{{ $metrics['newUsers'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-person-plus"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sp-card metric">
                <div>
                    <div class="label">Inactive Users</div>
                    <div class="value">{{ $metrics['inactiveUsers'] }}</div>
                </div>
                <div class="icon"><i class="bi bi-person-x"></i></div>
            </div>
        </div>

        <div class="col-12">
            <div class="sp-card">
                <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                    <div class="flex-grow-1" style="min-width:260px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text sp-addon"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control sp-input" placeholder="Search by name, email, or ID">
                        </div>
                    </div>

                    <div class="d-flex gap-2 align-items-center">
                        <button class="btn btn-sm btn-outline-light" type="button"><i class="bi bi-funnel"></i></button>
                        <select class="form-select form-select-sm" style="width:110px; background:rgba(42,47,85,.80); border:1px solid rgba(255,255,255,.08); color:#fff;">
                            <option>Sort by</option>
                            <option>Newest</option>
                            <option>Active</option>
                        </select>
                        <button class="btn btn-sm btn-outline-light" type="button"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
                    </div>
                </div>

                <div class="sp-divider"></div>

                <div class="sp-table">
                    <table class="table table-dark table-borderless align-middle">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Contact</th>
                                <th>Sleep Stats</th>
                                <th>Status</th>
                                <th>Last Active</th>
                                <th class="text-end">History</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sampleRows as $row)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-person-circle fs-4"></i>
                                            <div>
                                                <div class="fw-semibold">{{ $row['name'] }}</div>
                                                <div class="small text-muted">ID {{ $row['id'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">{{ $row['email'] }}</div>
                                        <div class="small text-muted">{{ $row['phone'] }}</div>
                                    </td>
                                    <td>
                                        <div class="small">Avg Sleep: <span class="fw-semibold">{{ $row['avg_sleep'] }}</span></div>
                                        <div class="small text-muted">Quality: {{ $row['quality'] }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $active = strtolower($row['status']) === 'active';
                                        @endphp
                                        <span class="badge-sp {{ $active ? 'badge-sp-active' : 'badge-sp-inactive' }}">
                                            {{ $row['status'] }}
                                        </span>
                                    </td>
                                    <td class="small">{{ $row['last_active'] }}</td>
                                    <td class="text-end"><i class="bi bi-clock-history"></i></td>
                                </tr>
                            @endforeach

                            @foreach($dbUsers as $user)
                                @php
                                    $name = ucfirst(strtok($user->email ?? 'user', '@'));
                                    $active = ($user->id % 2) === 0;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-person-circle fs-4"></i>
                                            <div>
                                                <div class="fw-semibold">{{ $name }}</div>
                                                <div class="small text-muted">ID #{{ $user->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">{{ $user->email }}</div>
                                        <div class="small text-muted">-</div>
                                    </td>
                                    <td>
                                        <div class="small">Avg Sleep: <span class="fw-semibold">{{ $active ? '7.1h' : '5.9h' }}</span></div>
                                        <div class="small text-muted">Quality: {{ $active ? '80%' : '62%' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge-sp {{ $active ? 'badge-sp-active' : 'badge-sp-inactive' }}">
                                            {{ $active ? 'Active' : 'Not Active' }}
                                        </span>
                                    </td>
                                    <td class="small">{{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('Y-m-d H:i') : '-' }}</td>
                                    <td class="text-end"><i class="bi bi-clock-history"></i></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
