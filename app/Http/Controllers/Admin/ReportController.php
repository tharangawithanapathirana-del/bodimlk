<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('reporter', 'listing')
            ->latest()
            ->paginate(15);

        return view('admin.reports', compact('reports'));
    }

    public function resolve(Report $report, string $action)
    {
        abort_unless(in_array($action, ['dismiss', 'remove']), 422);

        if ($action === 'remove' && $report->listing) {
            $report->listing->delete();
            return back()->with('success', 'Listing removed.');
        }

        $report->update(['status' => 'resolved']);
        return back()->with('success', 'Report dismissed.');
    }
}