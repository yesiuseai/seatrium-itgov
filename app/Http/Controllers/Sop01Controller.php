<?php

namespace App\Http\Controllers;

use App\Models\BudgetPlan;
use App\Models\ItOtAsset;
use App\Support\AuditTrail;
use Illuminate\Http\Request;

class Sop01Controller extends Controller
{
    public function index(Request $request)
    {
        $assets = ItOtAsset::query()
            ->when($request->filled('zone'), fn ($q) => $q->where('zone', $request->zone))
            ->when($request->filled('lifecycle'), fn ($q) => $q->where('lifecycle_status', $request->lifecycle))
            ->when($request->filled('criticality'), fn ($q) => $q->where('criticality', $request->criticality))
            ->orderBy('zone')
            ->orderBy('asset_code')
            ->get();

        $budgets = BudgetPlan::with(['asset', 'submitter', 'approver'])
            ->orderBy('fiscal_year')
            ->orderBy('priority_rank')
            ->get();

        return view('sop.sop01', compact('assets', 'budgets'));
    }

    public function storeAsset(Request $request)
    {
        $validated = $request->validate([
            'asset_code' => ['required', 'string', 'unique:it_ot_assets,asset_code'],
            'asset_name' => ['required', 'string'],
            'zone' => ['required', 'in:Zona_IT,Zona_OT'],
            'category' => ['required', 'string'],
            'location' => ['required', 'string'],
            'criticality' => ['required', 'in:Vital_IIV,High,Medium'],
            'purchase_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'eol_date' => ['required', 'date'],
            'estimated_replacement_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['lifecycle_status'] = $this->detectLifecycle($validated['eol_date']);

        ItOtAsset::create($validated);

        AuditTrail::log('CREATE', 'IT/OT Asset', $validated['asset_code'], "Registrasi aset {$validated['asset_name']}");

        return back()->with('success', "Aset {$validated['asset_code']} berhasil didaftarkan.");
    }

    public function storeBudget(Request $request)
    {
        $validated = $request->validate([
            'fiscal_year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'asset_id' => ['nullable', 'exists:it_ot_assets,id'],
            'program_name' => ['required', 'string'],
            'budget_type' => ['required', 'in:CAPEX,OPEX'],
            'priority_rank' => ['required', 'integer', 'min:1', 'max:5'],
            'justification' => ['required', 'string'],
            'requested_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $validated['budget_code'] = $this->generateCode('BUD', BudgetPlan::count());
        $validated['status'] = 'Draft';
        $validated['submitted_by_id'] = $request->user()->id;

        BudgetPlan::create($validated);

        AuditTrail::log('CREATE', 'Budget Plan', $validated['budget_code'], "Usulan anggaran {$validated['program_name']}");

        return back()->with('success', "Usulan anggaran {$validated['budget_code']} berhasil dibuat.");
    }

    public function approveBudget(Request $request, BudgetPlan $budget)
    {
        $validated = $request->validate([
            'approved_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $budget->update([
            'approved_amount' => $validated['approved_amount'],
            'approved_by_id' => $request->user()->id,
            'status' => 'Approved',
        ]);

        AuditTrail::log('APPROVE', 'Budget Plan', $budget->budget_code, "Anggaran disetujui sebesar {$validated['approved_amount']}");

        return back()->with('success', "Anggaran {$budget->budget_code} berhasil disetujui.");
    }

    public function reprioritizeBudget(Request $request, BudgetPlan $budget)
    {
        $validated = $request->validate([
            'priority_rank' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $budget->update([
            'priority_rank' => $validated['priority_rank'],
            'status' => 'Reprioritized',
        ]);

        AuditTrail::log('UPDATE', 'Budget Plan', $budget->budget_code, "Reprioritisasi ke peringkat {$validated['priority_rank']}");

        return back()->with('success', "Prioritas {$budget->budget_code} diperbarui.");
    }

    private function detectLifecycle(string $eolDate): string
    {
        $now = now()->startOfDay();
        $eol = \Illuminate\Support\Carbon::parse($eolDate)->startOfDay();

        if ($eol->lt($now)) {
            return 'End_of_Life';
        }

        if ($eol->diffInMonths($now) <= 12) {
            return 'Approaching_EoL';
        }

        return 'Active';
    }

    private function generateCode(string $prefix, int $count): string
    {
        return $prefix.'-'.now()->format('Y').'-'.str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }
}
