<?php

namespace App\Http\Controllers;

use App\Models\CriticalIncident;
use App\Support\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class IncidentController extends Controller
{
    public function index()
    {
        $incidents = CriticalIncident::with(['reporter', 'escalator', 'messages.user'])
            ->orderByDesc('detected_at')
            ->get();

        return view('sop.sop05', compact('incidents'));
    }

    public function show(CriticalIncident $incident)
    {
        $incident->load(['reporter', 'escalator', 'messages.user']);

        return view('sop.incident-show', compact('incident'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string'],
            'incident_category' => ['required', 'in:Ransomware,Core_Network_Down_Over_1H,OT_Crane_Production_Malfunction,Data_Breach_Suspected'],
            'bssn_severity' => ['required', 'in:Kritikal_P1,Tinggi_P2,Sedang_P3'],
            'affected_zone' => ['required', 'in:Zona_IT,Zona_OT,Both'],
            'chronology' => ['required', 'string'],
            'immediate_action' => ['required', 'string'],
            'detected_at' => ['required', 'date'],
            'incident_status' => ['required', 'in:Active_Investigation,Containment,Resolved'],
        ]);

        $detectedAt = Carbon::parse($validated['detected_at']);

        $validated['incident_code'] = $this->generateCode('INC', CriticalIncident::count());
        $validated['escalation_deadline'] = $detectedAt->copy()->addHours(24);
        $validated['escalation_status'] = 'Pending_Escalation';
        $validated['reported_by_id'] = $request->user()->id;

        CriticalIncident::create($validated);

        AuditTrail::log('CREATE', 'Critical Incident', $validated['incident_code'], "Pelaporan insiden {$validated['title']}");

        return back()->with('success', "Insiden {$validated['incident_code']} berhasil dilaporkan.");
    }

    public function escalate(Request $request, CriticalIncident $incident)
    {
        $onTime = now()->lte($incident->escalation_deadline);

        $incident->update([
            'escalated_at' => now(),
            'escalated_by_id' => $request->user()->id,
            'escalation_status' => $onTime ? 'Escalated_On_Time' : 'Escalation_Overdue',
        ]);

        AuditTrail::log('ESCALATE', 'Critical Incident', $incident->incident_code, $onTime ? 'Eskalasi flash report tepat waktu' : 'Eskalasi flash report terlambat');

        $status = $onTime ? 'tepat waktu' : 'terlambat (overdue)';

        return back()->with('success', "Flash report {$incident->incident_code} berhasil dieskalasi ke VP/GM Yard & HQ Cybersecurity ({$status}).");
    }

    public function updateStatus(Request $request, CriticalIncident $incident)
    {
        $validated = $request->validate([
            'incident_status' => ['required', 'in:Active_Investigation,Containment,Resolved'],
        ]);

        $incident->update(['incident_status' => $validated['incident_status']]);

        AuditTrail::log('UPDATE', 'Critical Incident', $incident->incident_code, "Status insiden diubah menjadi {$validated['incident_status']}");

        return back()->with('success', "Status insiden {$incident->incident_code} diperbarui.");
    }

    private function generateCode(string $prefix, int $count): string
    {
        return $prefix.'-'.now()->format('Y').'-'.str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }
}
