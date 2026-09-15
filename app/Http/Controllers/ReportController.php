<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportRequest;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function create(): View
    {
        return view('reports.create');
    }

    public function store(ReportRequest $request): RedirectResponse
    {
        Report::create([
            'reporter_id' => Auth::id(),
            'report_type' => $request->string('report_type'),
            'reported_item_id' => $request->input('reported_item_id'),
            'reason' => $request->string('reason'),
            'description' => $request->string('description'),
            'status' => 'pending',
        ]);

        Log::info('Report submitted', ['user_id' => Auth::id(), 'type' => $request->input('report_type')]);

        return back()->with('status', 'Report submitted successfully! Our team will review it soon.');
    }
}
