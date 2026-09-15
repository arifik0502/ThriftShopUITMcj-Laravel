@extends('layouts.app')

@section('title', 'Report an Issue')

@section('content')
    <div class="card" style="max-width: 700px; margin: 0 auto;">
        <h1 style="margin-top:0;"><i class="fas fa-flag"></i> Report an Issue</h1>
        <p style="color: var(--muted);">Help us maintain a safe marketplace. Your report is reviewed by our admin team.</p>

        <form method="POST" action="{{ route('reports.store') }}">
            @csrf
            <div class="form-group">
                <label>Report Type</label>
                <div class="grid grid-3">
                    @foreach (['scam' => 'fa-user-secret', 'fraud' => 'fa-exclamation-triangle', 'bug' => 'fa-bug', 'product' => 'fa-box', 'user' => 'fa-user-times', 'other' => 'fa-ellipsis-h'] as $type => $icon)
                        <div class="card report-type-card" style="cursor:pointer; text-align:center; padding:14px;" onclick="selectReportType(this, '{{ $type }}')">
                            <input type="radio" name="report_type" value="{{ $type }}" id="type-{{ $type }}" style="display:none;" required>
                            <i class="fas {{ $icon }}" style="font-size:24px; color: var(--muted);"></i>
                            <div style="margin-top:6px; text-transform:capitalize;">{{ $type }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label>Related Item ID (optional)</label>
                <input type="number" name="reported_item_id" class="form-control" placeholder="Product ID or User ID, if applicable">
            </div>
            <div class="form-group">
                <label>Brief Reason</label>
                <input type="text" name="reason" class="form-control" maxlength="255" required>
            </div>
            <div class="form-group">
                <label>Detailed Description</label>
                <textarea name="description" class="form-control" rows="6" required></textarea>
            </div>

            <button type="submit" class="btn btn-gold btn-block"><i class="fas fa-paper-plane"></i> Submit Report</button>
        </form>
    </div>

    <style>
        .report-type-card.selected { border: 2px solid var(--gold); background: #fffbf0; }
        .report-type-card.selected i { color: var(--gold); }
    </style>
@endsection
