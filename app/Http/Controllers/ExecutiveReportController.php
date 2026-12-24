<?php

namespace App\Http\Controllers;

use App\Models\BudgetPlan;
use App\Models\ComplianceAudit;
use App\Models\CriticalIncident;
use App\Models\ItOtAsset;
use App\Models\RfcRequest;
use App\Models\RiskAssessment;
use App\Models\SlaLog;
use App\Models\User;

class ExecutiveReportController extends Controller
{
    public function index()
    {
        $assets = ItOtAsset::orderBy('zone')->orderBy('asset_code')->get();
        $eolAssets = $assets->whereIn('lifecycle_status', ['Approaching_EoL', 'End_of_Life']);

        $budgets = BudgetPlan::with('asset')->orderBy('priority_rank')->get();
        $capexTotal = $budgets->where('budget_type', 'CAPEX')->sum('requested_amount');
        $opexTotal = $budgets->where('budget_type', 'OPEX')->sum('requested_amount');

        $rfcs = RfcRequest::with('requester')->orderByDesc('created_at')->get();

        $slaLogs = SlaLog::with('evaluator')->orderByDesc('evaluation_date')->get();
        $latestSla = $slaLogs->first();

        $risks = RiskAssessment::with('asset')->orderByDesc('risk_score')->get();

        $audits = ComplianceAudit::with('auditor')->orderBy('next_due_date')->get();

        $incidents = CriticalIncident::orderByDesc('detected_at')->get();

        $signatures = [
            'head' => User::where('employee_id', 'ST-IT-2026')->first(),
            'exec' => User::where('employee_id', 'ST-EXEC-01')->first(),
            'hq' => User::where('employee_id', 'ST-HQ-001')->first(),
        ];

        $period = now()->translatedFormat('F Y');

        return view('executive.report', compact(
            'assets',
            'eolAssets',
            'budgets',
            'capexTotal',
            'opexTotal',
            'rfcs',
            'slaLogs',
            'latestSla',
            'risks',
            'audits',
            'incidents',
            'signatures',
            'period',
        ));
    }
}
