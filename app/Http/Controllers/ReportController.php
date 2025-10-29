<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'description' => 'required|string|min:10',
        ]);

        Report::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'description' => $validated['description'],
            'status' => 'Pending',
        ]);

        return response()->json(['success' => 'Report submitted successfully!']);
    }

    public function index()
    {
        $this->authorize('admin');

        $reports = Report::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        $this->authorize('admin');
        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'status' => 'required|in:Pending,In Progress,Resolved',
        ]);

        $report->update(['status' => $validated['status']]);
        return redirect()->back()->with('success', 'Report status updated!');
    }
}
