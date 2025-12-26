<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HalaqahReport;
use Illuminate\Http\Request;

class HalaqahReportController extends Controller
{
    public function index()
    {
        $reports = HalaqahReport::with(['halaqah', 'ustadz'])
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate(15);

        return view('admin.halaqah-reports.index', compact('reports'));
    }

    public function updateStatus(Request $request, HalaqahReport $report)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,submitted'
        ]);

        $report->update(['status' => $request->status]);

        return back()->with('success', 'Status rekapan halaqah berhasil diperbarui.');
    }
}
