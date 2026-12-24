<?php

namespace App\Http\Controllers;

use App\Models\BudgetPlan;
use App\Models\CriticalIncident;
use App\Models\ItOtAsset;
use App\Models\RfcRequest;
use App\Models\RiskAssessment;
use App\Models\SlaLog;
use App\Models\SopDocument;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAssets = ItOtAsset::count();
        $eolAssets = ItOtAsset::whereIn('lifecycle_status', ['Approaching_EoL', 'End_of_Life'])->count();

        $pendingRfcs = RfcRequest::where('status', 'Pending_Review')->count();
        $latestSla = SlaLog::orderByDesc('evaluation_date')->first();

        $activeIncidents = CriticalIncident::where('incident_status', '!=', 'Resolved')
            ->orderByDesc('detected_at')
            ->get();
        $activeIncidentCount = $activeIncidents->count();

        $budgetRequested = BudgetPlan::sum('requested_amount');
        $budgetApproved = BudgetPlan::whereNotNull('approved_amount')->sum('approved_amount');

        $slaLogs = SlaLog::orderBy('evaluation_date')->take(6)->get();
        $slaTrendLabels = $slaLogs->pluck('evaluation_week')->all();
        $slaTrendUptime = $slaLogs->pluck('uptime_percentage')->all();
        $slaTrendResponse = $slaLogs->pluck('p1_response_minutes')->all();

        $lifecycleStatuses = ['Active', 'Approaching_EoL', 'End_of_Life'];
        $assetLifecycleIt = [];
        $assetLifecycleOt = [];
        foreach ($lifecycleStatuses as $status) {
            $assetLifecycleIt[] = ItOtAsset::where('zone', 'Zona_IT')->where('lifecycle_status', $status)->count();
            $assetLifecycleOt[] = ItOtAsset::where('zone', 'Zona_OT')->where('lifecycle_status', $status)->count();
        }

        $riskLevels = ['Low', 'Medium', 'High', 'Critical'];
        $riskDistribution = [];
        foreach ($riskLevels as $level) {
            $riskDistribution[] = RiskAssessment::where('risk_level', $level)->count();
        }

        $cobitDocuments = SopDocument::orderBy('sop_code')->get();

        return view('dashboard', compact(
            'totalAssets',
            'eolAssets',
            'pendingRfcs',
            'latestSla',
            'activeIncidents',
            'activeIncidentCount',
            'budgetRequested',
            'budgetApproved',
            'slaTrendLabels',
            'slaTrendUptime',
            'slaTrendResponse',
            'lifecycleStatuses',
            'assetLifecycleIt',
            'assetLifecycleOt',
            'riskLevels',
            'riskDistribution',
            'cobitDocuments',
        ));
    }
}
