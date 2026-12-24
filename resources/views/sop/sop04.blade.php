@extends('layouts.app')

@section('title', 'SOP-04 Manajemen Risiko Siber & Kepatuhan Maritim — Seatrium YardGov')

@section('content')
@php $user = auth()->user(); @endphp
<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">SOP-MGT-IT-04 · APO12 / MEA03 · IEC 62443 · IMO MSC-FAL.1/Circ.3</div>
            <h1 class="text-2xl font-extrabold text-navy">Manajemen Risiko Siber & Kepatuhan Maritim</h1>
            <p class="text-sm text-slate-500">Register risiko siber IT/OT & pelacak drill DRP / audit SoD 6 bulanan.</p>
        </div>
        <div class="flex gap-2">
            <button onclick="openModal('modal-risk')" class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold hover:bg-sky-700">+ Risiko</button>
            <button onclick="openModal('modal-audit')" class="px-4 py-2 rounded-lg bg-navy text-white text-sm font-bold hover:bg-navy-light">+ Audit / Drill</button>
        </div>
    </div>

    <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0]"><h2 class="font-bold text-navy">IT/OT Cyber Risk Register</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Ancaman</th><th class="px-4 py-3">Zona</th>
                        <th class="px-4 py-3">L×I</th><th class="px-4 py-3">Level</th><th class="px-4 py-3">Standar</th><th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($risks as $risk)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-4 py-3 font-bold text-navy">{{ $risk->risk_code }}<div class="text-[11px] text-slate-400">{{ $risk->asset->asset_name ?? 'Aset umum' }}</div></td>
                            <td class="px-4 py-3 max-w-xs"><div class="font-semibold truncate" title="{{ $risk->threat_description }}">{{ $risk->threat_description }}</div><div class="text-[11px] text-slate-400 truncate">{{ $risk->mitigation_plan }}</div></td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $risk->zone === 'Zona_OT' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700' }}">{{ str_replace('_', ' ', $risk->zone) }}</span></td>
                            <td class="px-4 py-3"><span class="font-bold text-slate-700">{{ $risk->likelihood }}×{{ $risk->impact }}</span><div class="text-[11px] text-slate-400">Skor {{ $risk->risk_score }}</div></td>
                            <td class="px-4 py-3">
                                @php $rl = ['Low' => 'bg-emerald-100 text-emerald-700', 'Medium' => 'bg-amber-100 text-amber-700', 'High' => 'bg-orange-100 text-orange-700', 'Critical' => 'bg-rose-100 text-rose-700']; @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $rl[$risk->risk_level] ?? 'bg-slate-100 text-slate-600' }}">{{ $risk->risk_level }}</span>
                            </td>
                            <td class="px-4 py-3 text-[11px] text-slate-500">{{ $risk->standard_reference }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('risks.status', $risk) }}" class="flex items-center gap-1">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="px-1.5 py-1 rounded-md border border-[#E2E8F0] text-[11px] font-bold {{ $risk->status === 'Mitigated' ? 'text-emerald-600' : ($risk->status === 'Monitoring' ? 'text-amber-600' : 'text-rose-600') }}">
                                        <option value="Open" {{ $risk->status === 'Open' ? 'selected' : '' }}>Open</option>
                                        <option value="Mitigated" {{ $risk->status === 'Mitigated' ? 'selected' : '' }}>Mitigated</option>
                                        <option value="Monitoring" {{ $risk->status === 'Monitoring' ? 'selected' : '' }}>Monitoring</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada risiko terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0]"><h2 class="font-bold text-navy">Tracker Drill DRP & Audit SoD (6 Bulanan)</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Terakhir</th>
                        <th class="px-4 py-3">Jatuh Tempo</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($audits as $audit)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-4 py-3 font-bold text-navy">{{ $audit->audit_code }}<div class="text-[11px] text-slate-400">{{ $audit->title }}</div></td>
                            <td class="px-4 py-3 text-slate-500">{{ str_replace('_', ' ', $audit->audit_type) }}<div class="text-[11px] text-slate-400">{{ $audit->standard_ref }}</div></td>
                            <td class="px-4 py-3 text-slate-500">{{ $audit->last_execution_date->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $audit->next_due_date->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3">
                                @php $ac = ['Compliant' => 'bg-emerald-100 text-emerald-700', 'Due_Soon' => 'bg-amber-100 text-amber-700', 'Overdue' => 'bg-rose-100 text-rose-700', 'Action_Required' => 'bg-orange-100 text-orange-700']; @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $ac[$audit->compliance_status] ?? 'bg-slate-100 text-slate-600' }}">{{ str_replace('_', ' ', $audit->compliance_status) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <button onclick="openModal('audit-exec-{{ $audit->id }}')" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-[11px] font-bold hover:bg-emerald-700">Log Eksekusi</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada audit terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal-risk" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('modal-risk')"></div>
    <div class="relative bg-white rounded-2xl max-w-lg w-full p-6">
        <h3 class="font-extrabold text-navy mb-4">Registrasi Risiko Siber</h3>
        <form method="POST" action="{{ route('risks.store') }}" class="space-y-3">
            @csrf
            <select name="zone" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                <option value="Zona_IT">Zona IT</option><option value="Zona_OT">Zona OT</option>
            </select>
            <select name="asset_id" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                <option value="">— Aset terkait (opsional) —</option>
                @foreach ($assets as $asset)<option value="{{ $asset->id }}">{{ $asset->asset_code }} — {{ $asset->asset_name }}</option>@endforeach
            </select>
            <textarea name="threat_description" required rows="2" placeholder="Deskripsi ancaman" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Likelihood (1-5)</label>
                    <select name="likelihood" id="risk_likelihood" required class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                        @for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}">{{ $i }}</option>@endfor
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Impact (1-5)</label>
                    <select name="impact" id="risk_impact" required class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                        @for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}">{{ $i }}</option>@endfor
                    </select>
                </div>
            </div>
            <div class="px-3 py-2 rounded-lg bg-slate-50 text-xs font-semibold">
                Skor risiko: <span id="riskScorePreview" class="text-navy font-extrabold">1</span>
                <span id="riskLevelPreview" class="ml-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">Low</span>
            </div>
            <textarea name="mitigation_plan" required rows="2" placeholder="Rencana mitigasi" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            <div class="grid grid-cols-2 gap-3">
                <select name="standard_reference" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option>IEC 62443</option><option>SNI ISO 27001</option><option>IMO MSC-FAL.1/Circ.3</option><option>UU PDP</option>
                </select>
                <select name="status" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option value="Open">Open</option><option value="Mitigated">Mitigated</option><option value="Monitoring">Monitoring</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-risk')" class="px-4 py-2 rounded-lg text-slate-500 text-sm font-bold">Batal</button>
                <button class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-audit" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('modal-audit')"></div>
    <div class="relative bg-white rounded-2xl max-w-lg w-full p-6">
        <h3 class="font-extrabold text-navy mb-4">Registrasi Audit / Drill</h3>
        <form method="POST" action="{{ route('audits.store') }}" class="space-y-3">
            @csrf
            <select name="audit_type" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                <option value="DRP_Restore_Drill">DRP Restore Drill</option>
                <option value="SoD_Access_Audit">SoD Access Audit</option>
                <option value="Maritime_Cyber_Compliance">Maritime Cyber Compliance</option>
            </select>
            <input name="title" required placeholder="Judul audit/drill" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            <input name="standard_ref" required placeholder="Referensi standar" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-[11px] font-bold text-slate-500 uppercase">Terakhir Dieksekusi</label><input type="date" name="last_execution_date" required class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></div>
                <div><label class="text-[11px] font-bold text-slate-500 uppercase">Interval (bulan)</label><input type="number" name="interval_months" required value="6" min="1" max="12" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></div>
            </div>
            <textarea name="findings_summary" rows="2" placeholder="Ringkasan temuan" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-audit')" class="px-4 py-2 rounded-lg text-slate-500 text-sm font-bold">Batal</button>
                <button class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

@foreach ($audits as $audit)
<div id="audit-exec-{{ $audit->id }}" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('audit-exec-{{ $audit->id }}')"></div>
    <div class="relative bg-white rounded-2xl max-w-md w-full p-6">
        <h3 class="font-extrabold text-navy mb-2">Log Eksekusi — {{ $audit->audit_code }}</h3>
        <p class="text-xs text-slate-500 mb-4">Tanggal eksekusi akan diperbarui ke hari ini; jatuh tempo dihitung ulang +{{ $audit->interval_months }} bulan.</p>
        <form method="POST" action="{{ route('audits.execute', $audit) }}" class="space-y-3">
            @csrf
            <textarea name="findings_summary" required rows="3" placeholder="Ringkasan temuan eksekusi terbaru" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">{{ $audit->findings_summary }}</textarea>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal('audit-exec-{{ $audit->id }}')" class="px-4 py-2 rounded-lg text-slate-500 text-sm font-bold">Batal</button>
                <button class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-bold">Catat Eksekusi</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    function updateRiskScore() {
        const l = parseInt(document.getElementById('risk_likelihood').value) || 1;
        const i = parseInt(document.getElementById('risk_impact').value) || 1;
        const score = l * i;
        document.getElementById('riskScorePreview').textContent = score;
        let level, cls;
        if (score <= 4) { level = 'Low'; cls = 'bg-emerald-100 text-emerald-700'; }
        else if (score <= 9) { level = 'Medium'; cls = 'bg-amber-100 text-amber-700'; }
        else if (score <= 16) { level = 'High'; cls = 'bg-orange-100 text-orange-700'; }
        else { level = 'Critical'; cls = 'bg-rose-100 text-rose-700'; }
        const el = document.getElementById('riskLevelPreview');
        el.textContent = level;
        el.className = 'ml-1 px-2 py-0.5 rounded text-[10px] font-bold ' + cls;
    }
    document.getElementById('risk_likelihood').addEventListener('change', updateRiskScore);
    document.getElementById('risk_impact').addEventListener('change', updateRiskScore);
</script>
@endpush
