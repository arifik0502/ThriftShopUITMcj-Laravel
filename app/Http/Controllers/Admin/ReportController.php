<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Original: report.php (admin report management — distinct from the
 * user-facing ReportController which only submits reports). Fixed here:
 * the original filtered by $status_filter / $type_filter using
 * mysqli_real_escape_string concatenated into the SQL string rather than
 * a bound parameter; replaced with an Eloquent `where()` which binds
 * automatically.
 */
class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status', 'all')->toString();
        $type = $request->string('type', 'all')->toString();

        $reports = Report::with(['reporter', 'handler'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when($type !== 'all', fn ($query) => $query->where('report_type', $type))
            ->latest()
            ->get();

        $stats = Report::selectRaw("
                COUNT(*) as total,
                SUM(status = 'pending') as pending,
                SUM(status = 'investigating') as investigating,
                SUM(status = 'resolved') as resolved,
                SUM(status = 'rejected') as rejected,
                SUM(report_type = 'scam') as scam,
                SUM(report_type = 'fraud') as fraud,
                SUM(report_type = 'bug') as bug,
                SUM(report_type = 'other') as other
            ")->first();

        return view('admin.reports.index', compact('reports', 'stats', 'status', 'type'));
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,investigating,resolved,rejected'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $report->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $report->admin_notes,
            'handled_by' => Auth::id(),
        ]);

        AdminActivityLog::create([
            'admin_id' => Auth::id(),
            'action_type' => 'Update Report',
            'action_description' => "Updated report #{$report->id} to status: {$validated['status']}",
            'target_type' => 'report',
            'target_id' => $report->id,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

        return back()->with('status', 'Report status updated successfully!');
    }
}
