<?php

namespace App\Http\Controllers;

use App\Models\ComplianceAudit;
use App\Models\RiskAssessment;
use App\Support\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RiskController extends Controller
{
    public function index()
    {
        $risks = RiskAssessment::with('asset')->orderByDesc('risk_score')->get();
        $assets = \App\Models\ItOtAsset::orderBy('asset_code')->get();
        $audits = ComplianceAudit::with('auditor')->orderBy('next_due_date')->get();

        return view('sop.sop04', compact('risks', 'assets', 'audits'));
    }

    public function storeRisk(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => ['nullable', 'exists:it_ot_assets,id'],
            'zone' => ['required', 'in:Zona_IT,Zona_OT'],
            'threat_description' => ['required', 'string'],
            'likelihood' => ['required', 'integer', 'min:1', 'max:5'],
            'impact' => ['required', 'integer', 'min:1', 'max:5'],
            'mitigation_plan' => ['required', 'string'],
            'standard_reference' => ['required', 'in:IEC 62443,SNI ISO 27001,IMO MSC-FAL.1/Circ.3,UU PDP'],
            'status' => ['required', 'in:Open,Mitigated,Monitoring'],
        ]);

        $score = (int) $validated['likelihood'] * (int) $validated['impact'];

        $validated['risk_code'] = $this->generateCode('RSK', RiskAssessment::count());
        $validated['risk_score'] = $score;
        $validated['risk_level'] = RiskAssessment::levelForScore($score);

        RiskAssessment::create($validated);

        AuditTrail::log('CREATE', 'Risk Assessment', $validated['risk_code'], "Registrasi risiko level {$validated['risk_level']}");

        return back()->with('success', "Risiko {$validated['risk_code']} berhasil dicatat (skor {$score}).");
    }

    public function updateRiskStatus(Request $request, RiskAssessment $risk)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Open,Mitigated,Monitoring'],
        ]);

        $risk->update(['status' => $validated['status']]);

        AuditTrail::log('UPDATE', 'Risk Assessment', $risk->risk_code, "Status risiko diubah menjadi {$validated['status']}");

        return back()->with('success', "Status risiko {$risk->risk_code} diperbarui.");
    }

    public function storeAudit(Request $request)
    {
        $validated = $request->validate([
            'audit_type' => ['required', 'in:DRP_Restore_Drill,SoD_Access_Audit,Maritime_Cyber_Compliance'],
            'title' => ['required', 'string'],
            'standard_ref' => ['required', 'string'],
            'last_execution_date' => ['required', 'date'],
            'interval_months' => ['required', 'integer', 'min:1', 'max:12'],
            'findings_summary' => ['nullable', 'string'],
        ]);

        $validated['audit_code'] = $this->generateCode('AUD', ComplianceAudit::count());
        $validated['next_due_date'] = Carbon::parse($validated['last_execution_date'])->addMonths($validated['interval_months'])->toDateString();
        $validated['compliance_status'] = $this->dueStatus($validated['next_due_date']);
        $validated['auditor_id'] = $request->user()->id;

        ComplianceAudit::create($validated);

        AuditTrail::log('CREATE', 'Compliance Audit', $validated['audit_code'], "Registrasi audit {$validated['title']}");

        return back()->with('success', "Audit {$validated['audit_code']} berhasil dicatat.");
    }

    public function executeAudit(Request $request, ComplianceAudit $audit)
    {
        $validated = $request->validate([
            'findings_summary' => ['required', 'string'],
        ]);

        $nextDue = now()->addMonths($audit->interval_months)->toDateString();

        $audit->update([
            'last_execution_date' => now()->toDateString(),
            'next_due_date' => $nextDue,
            'findings_summary' => $validated['findings_summary'],
            'compliance_status' => $this->dueStatus($nextDue),
        ]);

        AuditTrail::log('UPDATE', 'Compliance Audit', $audit->audit_code, 'Eksekusi drill/audit dicatat ulang');

        return back()->with('success', "Eksekusi {$audit->audit_code} berhasil dicatat.");
    }

    private function dueStatus(string $nextDueDate): string
    {
        $days = now()->startOfDay()->diffInDays(Carbon::parse($nextDueDate)->startOfDay(), false);

        if ($days < 0) {
            return 'Overdue';
        }

        if ($days <= 60) {
            return 'Due_Soon';
        }

        return 'Compliant';
    }

    private function generateCode(string $prefix, int $count): string
    {
        return $prefix.'-'.now()->format('Y').'-'.str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }
}
