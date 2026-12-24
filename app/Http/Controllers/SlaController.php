<?php

namespace App\Http\Controllers;

use App\Models\SlaLog;
use App\Support\AuditTrail;
use Illuminate\Http\Request;

class SlaController extends Controller
{
    public function index()
    {
        $logs = SlaLog::with('evaluator')->orderByDesc('evaluation_date')->get();

        return view('sop.sop03', compact('logs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'evaluation_week' => ['required', 'string'],
            'evaluation_date' => ['required', 'date'],
            'uptime_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'p1_response_minutes' => ['required', 'integer', 'min:0'],
            'backup_success_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'total_tickets' => ['required', 'integer', 'min:0'],
            'resolved_tickets' => ['required', 'integer', 'min:0'],
            'personnel_evaluation_notes' => ['nullable', 'string'],
        ]);

        $uptime = (float) $validated['uptime_percentage'];
        $response = (int) $validated['p1_response_minutes'];
        $backup = (float) $validated['backup_success_percentage'];

        $validated['is_uptime_compliant'] = $uptime >= 99.9;
        $validated['is_response_compliant'] = $response < 15;
        $validated['is_backup_compliant'] = $backup == 100;
        $validated['overall_status'] = ($validated['is_uptime_compliant'] && $validated['is_response_compliant'] && $validated['is_backup_compliant'])
            ? 'Compliant'
            : 'Breach';
        $validated['evaluated_by_id'] = $request->user()->id;

        SlaLog::create($validated);

        AuditTrail::log('CREATE', 'SLA Evaluation', $validated['evaluation_week'], "Evaluasi SLA mingguan: {$validated['overall_status']}");

        return back()->with('success', "Evaluasi SLA {$validated['evaluation_week']} berhasil dicatat.");
    }
}
