<?php

namespace App\Http\Controllers;

use App\Models\RfcRequest;
use App\Support\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RfcController extends Controller
{
    public function index()
    {
        $rfcs = RfcRequest::with(['requester', 'approver'])->orderByDesc('created_at')->get();

        return view('sop.sop02', compact('rfcs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string'],
            'system_zone' => ['required', 'in:Zona_IT,Zona_OT,Hybrid_IT_OT'],
            'description' => ['required', 'string'],
            'yard_operational_impact' => ['required', 'string'],
            'risk_level' => ['required', 'in:Low,Medium,High'],
            'submission_date' => ['required', 'date'],
            'planned_execution_date' => ['required', 'date', 'after_or_equal:submission_date'],
            'rollback_plan' => ['required', 'string'],
            'rollback_duration_minutes' => ['required', 'integer', 'min:1'],
            'maintenance_window' => ['required_if:risk_level,High', 'nullable', 'string'],
        ]);

        $submission = Carbon::parse($validated['submission_date']);
        $planned = Carbon::parse($validated['planned_execution_date']);
        $leadTime = (int) $submission->diffInDays($planned, false);

        $validated['rfc_number'] = $this->generateCode('RFC', RfcRequest::count());
        $validated['lead_time_days'] = $leadTime;
        $validated['is_h3_compliant'] = $leadTime >= 3;
        $validated['rollback_duration_minutes'] = (int) $validated['rollback_duration_minutes'];
        $validated['is_rollback_valid'] = $validated['rollback_duration_minutes'] <= 30;
        $validated['status'] = 'Pending_Review';
        $validated['requested_by_id'] = $request->user()->id;

        RfcRequest::create($validated);

        AuditTrail::log('CREATE', 'RFC Request', $validated['rfc_number'], "Pengajuan RFC {$validated['title']}");

        return back()->with('success', "RFC {$validated['rfc_number']} berhasil diajukan untuk otorisasi.");
    }

    public function approve(Request $request, RfcRequest $rfc)
    {
        if (! $rfc->is_rollback_valid) {
            return back()->with('error', 'RFC tidak dapat disetujui karena rollback plan melebihi 30 menit. Kembalikan untuk revisi.');
        }

        $rfc->update([
            'status' => 'Approved',
            'approved_by_id' => $request->user()->id,
            'approved_at' => now(),
            'review_notes' => $request->input('review_notes'),
        ]);

        AuditTrail::log('APPROVE', 'RFC Request', $rfc->rfc_number, 'RFC disetujui oleh Head of IT');

        return back()->with('success', "RFC {$rfc->rfc_number} berhasil disetujui.");
    }

    public function return(Request $request, RfcRequest $rfc)
    {
        $request->validate(['review_notes' => ['required', 'string']]);

        $rfc->update([
            'status' => 'Returned_for_Revision',
            'review_notes' => $request->input('review_notes'),
        ]);

        AuditTrail::log('REJECT', 'RFC Request', $rfc->rfc_number, 'RFC dikembalikan untuk revisi');

        return back()->with('success', "RFC {$rfc->rfc_number} dikembalikan untuk revisi.");
    }

    public function reject(Request $request, RfcRequest $rfc)
    {
        $request->validate(['review_notes' => ['required', 'string']]);

        $rfc->update([
            'status' => 'Rejected',
            'review_notes' => $request->input('review_notes'),
            'approved_by_id' => $request->user()->id,
            'approved_at' => now(),
        ]);

        AuditTrail::log('REJECT', 'RFC Request', $rfc->rfc_number, 'RFC ditolak');

        return back()->with('success', "RFC {$rfc->rfc_number} ditolak.");
    }

    public function execute(Request $request, RfcRequest $rfc)
    {
        $rfc->update(['status' => 'Executed']);

        AuditTrail::log('UPDATE', 'RFC Request', $rfc->rfc_number, 'RFC dieksekusi');

        return back()->with('success', "RFC {$rfc->rfc_number} ditandai sebagai dieksekusi.");
    }

    private function generateCode(string $prefix, int $count): string
    {
        return $prefix.'-'.now()->format('Y').'-'.str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }
}
