@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
    <h1 style="margin-top:0;">Reports</h1>

    <div class="grid grid-4" style="margin-bottom:20px;">
        <div class="stat-card"><div class="value">{{ $stats->total }}</div><div class="label">Total</div></div>
        <div class="stat-card"><div class="value">{{ $stats->pending }}</div><div class="label">Pending</div></div>
        <div class="stat-card"><div class="value">{{ $stats->investigating }}</div><div class="label">Investigating</div></div>
        <div class="stat-card"><div class="value">{{ $stats->resolved }}</div><div class="label">Resolved</div></div>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" style="display:flex; gap:12px; margin-bottom:16px;">
        <select name="status" class="form-control" onchange="this.form.submit()">
            @foreach (['all', 'pending', 'investigating', 'resolved', 'rejected'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <select name="type" class="form-control" onchange="this.form.submit()">
            <option value="all" @selected($type === 'all')>All Types</option>
            @foreach (\App\Models\Report::TYPES as $t)
                <option value="{{ $t }}" @selected($type === $t)>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
    </form>

    <table class="data-table">
        <thead>
            <tr><th>Reporter</th><th>Type</th><th>Reason</th><th>Status</th><th>Filed</th><th>Update</th></tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td>{{ $report->reporter->username }}</td>
                    <td style="text-transform:capitalize;">{{ $report->report_type }}</td>
                    <td>{{ $report->reason }}</td>
                    <td><span class="status-pill status-{{ $report->status }}">{{ $report->status }}</span></td>
                    <td>{{ $report->created_at->format('d M Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.reports.update', $report) }}" style="display:flex; gap:6px;">
                            @csrf @method('PATCH')
                            <select name="status" class="form-control" style="padding:6px;">
                                @foreach (['pending', 'investigating', 'resolved', 'rejected'] as $s)
                                    <option value="{{ $s }}" @selected($report->status === $s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="color:var(--muted);">No reports found.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
