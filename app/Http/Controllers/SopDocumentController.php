<?php

namespace App\Http\Controllers;

use App\Models\SopDocument;
use App\Support\AuditTrail;
use Illuminate\Http\Request;

class SopDocumentController extends Controller
{
    public function index()
    {
        $documents = SopDocument::with(['creator', 'reviewer', 'approver', 'revisions.reviser'])
            ->orderBy('sop_code')
            ->get();

        return view('sop.documents', compact('documents'));
    }

    public function review(Request $request, SopDocument $sop)
    {
        $sop->update([
            'reviewed_by_id' => $request->user()->id,
            'reviewed_at' => now(),
            'status' => 'Reviewed',
        ]);

        AuditTrail::log('APPROVE', 'SOP Document', $sop->sop_code, 'Ditinjau oleh VP/GM Yard');

        return back()->with('success', "Dokumen {$sop->sop_code} berhasil ditinjau (Reviewed).");
    }

    public function approve(Request $request, SopDocument $sop)
    {
        $sop->update([
            'approved_by_id' => $request->user()->id,
            'approved_at' => now(),
            'status' => 'Effective',
        ]);

        AuditTrail::log('APPROVE', 'SOP Document', $sop->sop_code, 'Disahkan oleh EVP Cyber IT & OT');

        return back()->with('success', "Dokumen {$sop->sop_code} berhasil disahkan (Effective).");
    }

    public function addRevision(Request $request, SopDocument $sop)
    {
        $validated = $request->validate([
            'version_number' => ['required', 'string', 'max:20'],
            'change_summary' => ['required', 'string'],
        ]);

        $sop->revisions()->create([
            'version_number' => $validated['version_number'],
            'change_summary' => $validated['change_summary'],
            'revised_by_id' => $request->user()->id,
            'revision_date' => now()->toDateString(),
        ]);

        $sop->update(['version' => $validated['version_number']]);

        AuditTrail::log('UPDATE', 'SOP Revision', $sop->sop_code, "Revisi {$validated['version_number']}: {$validated['change_summary']}");

        return back()->with('success', "Revisi {$validated['version_number']} untuk {$sop->sop_code} berhasil dicatat.");
    }
}
