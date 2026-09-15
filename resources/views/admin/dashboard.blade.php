@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 style="margin-top:0;">Admin Dashboard</h1>

    <div class="grid grid-4">
        <div class="stat-card"><div class="value">{{ $userStats['total_users'] }}</div><div class="label">Total Users</div></div>
        <div class="stat-card"><div class="value">{{ $systemStats['total_products'] }}</div><div class="label">Total Products</div></div>
        <div class="stat-card"><div class="value">{{ $systemStats['total_orders'] }}</div><div class="label">Total Orders</div></div>
        <div class="stat-card"><div class="value">RM {{ number_format($systemStats['total_revenue'], 2) }}</div><div class="label">Total Revenue</div></div>
        <div class="stat-card"><div class="value">{{ $userStats['new_this_week'] }}</div><div class="label">New Users (7d)</div></div>
        <div class="stat-card"><div class="value">{{ $userStats['active_users'] }}</div><div class="label">Active Users (7d)</div></div>
        <div class="stat-card"><div class="value">{{ $systemStats['pending_reports'] }}</div><div class="label">Pending Reports</div></div>
        <div class="stat-card"><div class="value">{{ $systemStats['unresolved_errors'] }}</div><div class="label">Unresolved Errors</div></div>
    </div>

    <div class="grid grid-2" style="margin-top:24px;">
        <div class="card">
            <h3 style="margin-top:0;">Pending Reports</h3>
            @forelse ($pendingReports as $report)
                <div style="padding:10px 0; border-bottom:1px solid #eee;">
                    <strong>{{ ucfirst($report->report_type) }}</strong> by {{ $report->reporter->username }}
                    <div style="font-size:13px; color:var(--muted);">{{ $report->reason }}</div>
                </div>
            @empty
                <p style="color:var(--muted);">No pending reports.</p>
            @endforelse
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline btn-sm" style="margin-top:10px;">View All Reports</a>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">Recent Admin Activity</h3>
            @forelse ($activities as $activity)
                <div style="padding:10px 0; border-bottom:1px solid #eee; font-size:13px;">
                    <strong>{{ $activity->admin->username ?? 'Unknown' }}</strong> &mdash; {{ $activity->action_type }}
                    <div style="color:var(--muted);">{{ $activity->action_description }}</div>
                </div>
            @empty
                <p style="color:var(--muted);">No activity yet.</p>
            @endforelse
        </div>
    </div>

    <div class="card" style="margin-top:24px;">
        <h3 style="margin-top:0;">Unresolved Errors</h3>
        @forelse ($recentErrors as $error)
            <div style="padding:10px 0; border-bottom:1px solid #eee; font-size:13px;">
                <span class="status-pill status-{{ $error->severity === 'critical' ? 'cancelled' : 'pending' }}">{{ $error->severity }}</span>
                {{ $error->error_type }}: {{ \Illuminate\Support\Str::limit($error->error_message, 120) }}
            </div>
        @empty
            <p style="color:var(--muted);">No unresolved errors. 🎉</p>
        @endforelse
    </div>
@endsection
