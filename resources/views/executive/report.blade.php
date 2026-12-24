@extends('layouts.app')

@section('title', 'Laporan Eksekutif Bulanan — Seatrium YardGov')

@section('content')
<style>
    @media print {
        aside, header, #toastContainer, .no-print { display: none !important; }
        main { margin-left: 0 !important; padding-top: 0 !important; }
        body { background: #fff !important; }
        .print-page { box-shadow: none !important; border: none !important; }
    }
</style>

<div class="p-6 space-y-6">
    <div class="flex items-center justify-between no-print">
        <div>
            <h1 class="text-2xl font-extrabold text-navy">Laporan Eksekutif Bulanan</h1>
            <p class="text-sm text-slate-500">Rekap tata kelola IT/OT periode {{ $period }}.</p>
        </div>
        <button onclick="window.print()" class="px-5 py-2.5 rounded-lg bg-maritime text-white text-sm font-bold hover:bg-sky-700 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="print-page bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-8 space-y-8">
        <div class="border-b-2 border-navy pb-6">
            <div class="flex items-start justify-between">
                <div>
                    <div class="h-12 w-12 rounded-xl bg-navy text-white flex items-center justify-center font-extrabold mb-3">SG</div>
                    <h1 class="text-2xl font-extrabold text-navy">Laporan Eksekutif Tata Kelola IT/OT</h1>
                    <p class="text-sm text-slate-500 mt-1">PT Seatrium Batam Yard · Periode {{ $period }}</p>
                </div>
                <div class="text-right text-xs text-slate-500">
                    <div class="font-mono">MGT-SOP/IT-OT/STM-BTM/XI/2026</div>
                    <div class="mt-1">Kerangka: COBIT 2019</div>
                    <div>Kepatuhan: SNI ISO 27001 · IEC 62443 · IMO MSC-FAL.1/Circ.3</div>
                </div>
            </div>
        </div>

        <section class="rounded-xl bg-slate-50/80 border border-[#E2E8F0] p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xs font-extrabold text-navy uppercase tracking-wide">Profil Entitas &amp; Latar Belakang</h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">PT Seatrium Batam Yard merupakan fasilitas rekayasa galangan kapal &amp; konstruksi lepas pantai (shipyard &amp; offshore engineering) berskala global di Batam, Kepulauan Riau. Operasional galangan mengintegrasikan Information Technology korporat (SAP ERP, manajemen proyek, jaringan enterprise) dengan Operational Technology industri (SCADA/PLC kran berat dermaga, mesin pemotong plat CNC, sensor IoT, serta jaringan fiber/Wi-Fi area yard). Tata kelola berbasis COBIT 2019 (EDM, APO, BAI, MEA) diselaraskan dengan IEC 62443, IMO Maritime Cyber Risk Management, SNI ISO/IEC 27001:2022, PP No. 71 Tahun 2019 (PSTE), dan UU No. 27 Tahun 2022 (UU PDP).</p>
                </div>
                <div class="shrink-0 hidden md:block text-right text-xs text-slate-500 font-mono">
                    <div>MGT-SOP/IT-OT/STM-BTM/XI/2026</div>
                    <div class="mt-1">COBIT 2019 · IEC 62443 · IMO · ISO 27001:2022 · PP 71/2019 · UU PDP</div>
                </div>
            </div>
        </section>

        <section>
            <h2 class="text-sm font-extrabold text-navy uppercase tracking-wide mb-3">Ringkasan Eksekutif</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3 text-center">
                <div class="rounded-xl bg-slate-50 p-3">
                    <div class="text-2xl font-extrabold text-navy">{{ $assets->count() }}</div>
                    <div class="text-[11px] text-slate-500 font-semibold">Total Aset IT/OT</div>
                </div>
                <div class="rounded-xl bg-slate-50 p-3">
                    <div class="text-2xl font-extrabold text-amber-600">{{ $eolAssets->count() }}</div>
                    <div class="text-[11px] text-slate-500 font-semibold">Aset EoL</div>
                </div>
                <div class="rounded-xl bg-slate-50 p-3">
                    <div class="text-2xl font-extrabold text-navy">{{ $rfcs->count() }}</div>
                    <div class="text-[11px] text-slate-500 font-semibold">Total RFC</div>
                </div>
                <div class="rounded-xl bg-slate-50 p-3">
                    <div class="text-2xl font-extrabold {{ $latestSla && $latestSla->overall_status === 'Compliant' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $latestSla ? ($latestSla->overall_status === 'Compliant' ? 'SLA OK' : 'BREACH') : '—' }}</div>
                    <div class="text-[11px] text-slate-500 font-semibold">SLA Terkini</div>
                </div>
                <div class="rounded-xl bg-slate-50 p-3">
                    <div class="text-2xl font-extrabold text-navy">{{ $risks->count() }}</div>
                    <div class="text-[11px] text-slate-500 font-semibold">Risiko Terdaftar</div>
                </div>
            </div>
        </section>

        <section>
            <h2 class="text-sm font-extrabold text-navy uppercase tracking-wide mb-3">1. Inventaris Aset & Lifecycle</h2>
            <table class="w-full text-xs border border-[#E2E8F0]">
                <thead class="bg-slate-50 text-left uppercase text-slate-500">
                    <tr><th class="px-3 py-2">Kode</th><th class="px-3 py-2">Aset</th><th class="px-3 py-2">Zona</th><th class="px-3 py-2">Kritikalitas</th><th class="px-3 py-2">EoL</th><th class="px-3 py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @foreach ($assets as $asset)
                        <tr>
                            <td class="px-3 py-2 font-bold">{{ $asset->asset_code }}</td>
                            <td class="px-3 py-2">{{ $asset->asset_name }}</td>
                            <td class="px-3 py-2">{{ str_replace('_', ' ', $asset->zone) }}</td>
                            <td class="px-3 py-2">{{ str_replace('_', ' ', $asset->criticality) }}</td>
                            <td class="px-3 py-2">{{ $asset->eol_date->format('d M Y') }}</td>
                            <td class="px-3 py-2">{{ str_replace('_', ' ', $asset->lifecycle_status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section>
            <h2 class="text-sm font-extrabold text-navy uppercase tracking-wide mb-3">2. Perencanaan Anggaran (CAPEX/OPEX)</h2>
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div class="rounded-xl bg-violet-50 p-3"><div class="text-[11px] text-slate-500 font-semibold">Total CAPEX</div><div class="font-extrabold text-navy">Rp {{ number_format($capexTotal, 0, ',', '.') }}</div></div>
                <div class="rounded-xl bg-teal-50 p-3"><div class="text-[11px] text-slate-500 font-semibold">Total OPEX</div><div class="font-extrabold text-navy">Rp {{ number_format($opexTotal, 0, ',', '.') }}</div></div>
            </div>
            <table class="w-full text-xs border border-[#E2E8F0]">
                <thead class="bg-slate-50 text-left uppercase text-slate-500">
                    <tr><th class="px-3 py-2">Kode</th><th class="px-3 py-2">Program</th><th class="px-3 py-2">Tipe</th><th class="px-3 py-2">Prio</th><th class="px-3 py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @foreach ($budgets as $b)
                        <tr>
                            <td class="px-3 py-2 font-bold">{{ $b->budget_code }}</td>
                            <td class="px-3 py-2">{{ $b->program_name }}</td>
                            <td class="px-3 py-2">{{ $b->budget_type }}</td>
                            <td class="px-3 py-2">{{ $b->priority_rank }}</td>
                            <td class="px-3 py-2">{{ str_replace('_', ' ', $b->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section>
            <h2 class="text-sm font-extrabold text-navy uppercase tracking-wide mb-3">3. Manajemen Perubahan (RFC)</h2>
            <table class="w-full text-xs border border-[#E2E8F0]">
                <thead class="bg-slate-50 text-left uppercase text-slate-500">
                    <tr><th class="px-3 py-2">RFC</th><th class="px-3 py-2">Judul</th><th class="px-3 py-2">Risk</th><th class="px-3 py-2">H-3</th><th class="px-3 py-2">Rollback</th><th class="px-3 py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @foreach ($rfcs as $r)
                        <tr>
                            <td class="px-3 py-2 font-bold">{{ $r->rfc_number }}</td>
                            <td class="px-3 py-2">{{ $r->title }}</td>
                            <td class="px-3 py-2">{{ $r->risk_level }}</td>
                            <td class="px-3 py-2">{{ $r->is_h3_compliant ? 'OK' : 'Violation' }}</td>
                            <td class="px-3 py-2">{{ $r->is_rollback_valid ? 'OK' : 'Invalid' }}</td>
                            <td class="px-3 py-2">{{ str_replace('_', ' ', $r->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section>
            <h2 class="text-sm font-extrabold text-navy uppercase tracking-wide mb-3">4. Kinerja Operasional & SLA</h2>
            <table class="w-full text-xs border border-[#E2E8F0]">
                <thead class="bg-slate-50 text-left uppercase text-slate-500">
                    <tr><th class="px-3 py-2">Minggu</th><th class="px-3 py-2">Uptime</th><th class="px-3 py-2">P1</th><th class="px-3 py-2">Backup</th><th class="px-3 py-2">Overall</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @foreach ($slaLogs->take(6) as $s)
                        <tr>
                            <td class="px-3 py-2">{{ $s->evaluation_week }}</td>
                            <td class="px-3 py-2">{{ $s->uptime_percentage }}%</td>
                            <td class="px-3 py-2">{{ $s->p1_response_minutes }}m</td>
                            <td class="px-3 py-2">{{ $s->backup_success_percentage }}%</td>
                            <td class="px-3 py-2 font-bold {{ $s->overall_status === 'Compliant' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $s->overall_status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section>
            <h2 class="text-sm font-extrabold text-navy uppercase tracking-wide mb-3">5. Risiko Siber & Kepatuhan</h2>
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <h3 class="text-xs font-bold text-slate-500 uppercase mb-2">Register Risiko</h3>
                    <table class="w-full text-xs border border-[#E2E8F0]">
                        <thead class="bg-slate-50 text-left uppercase text-slate-500"><tr><th class="px-2 py-1.5">Kode</th><th class="px-2 py-1.5">Level</th><th class="px-2 py-1.5">Standar</th></tr></thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @foreach ($risks as $rk)
                                <tr><td class="px-2 py-1.5 font-bold">{{ $rk->risk_code }}</td><td class="px-2 py-1.5">{{ $rk->risk_level }}</td><td class="px-2 py-1.5">{{ $rk->standard_reference }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-slate-500 uppercase mb-2">Drill DRP & Audit SoD</h3>
                    <table class="w-full text-xs border border-[#E2E8F0]">
                        <thead class="bg-slate-50 text-left uppercase text-slate-500"><tr><th class="px-2 py-1.5">Kode</th><th class="px-2 py-1.5">Jatuh Tempo</th><th class="px-2 py-1.5">Status</th></tr></thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @foreach ($audits as $a)
                                <tr><td class="px-2 py-1.5 font-bold">{{ $a->audit_code }}</td><td class="px-2 py-1.5">{{ $a->next_due_date->format('d M Y') }}</td><td class="px-2 py-1.5">{{ str_replace('_', ' ', $a->compliance_status) }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section>
            <h2 class="text-sm font-extrabold text-navy uppercase tracking-wide mb-3">6. Insiden Kritis</h2>
            <table class="w-full text-xs border border-[#E2E8F0]">
                <thead class="bg-slate-50 text-left uppercase text-slate-500">
                    <tr><th class="px-3 py-2">Kode</th><th class="px-3 py-2">Judul</th><th class="px-3 py-2">Severity</th><th class="px-3 py-2">Eskalasi</th><th class="px-3 py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @foreach ($incidents as $inc)
                        <tr>
                            <td class="px-3 py-2 font-bold">{{ $inc->incident_code }}</td>
                            <td class="px-3 py-2">{{ $inc->title }}</td>
                            <td class="px-3 py-2">{{ str_replace('_', ' ', $inc->bssn_severity) }}</td>
                            <td class="px-3 py-2">{{ str_replace('_', ' ', $inc->escalation_status) }}</td>
                            <td class="px-3 py-2">{{ str_replace('_', ' ', $inc->incident_status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="pt-6">
            <div class="grid grid-cols-3 gap-8 text-center">
                @foreach ([['head', 'Disusun oleh', 'Head of IT'], ['exec', 'Ditinjau oleh', 'VP / GM Yard'], ['hq', 'Disahkan oleh', 'EVP Cyber IT & OT']] as [$key, $roleLabel, $jabatan])
                    <div>
                        <div class="text-xs text-slate-500 font-semibold">{{ $roleLabel }}</div>
                        <div class="text-sm font-extrabold text-navy mt-1">{{ $signatures[$key]->name ?? '—' }}</div>
                        <div class="text-xs text-slate-500">{{ $jabatan }}</div>
                        <div class="text-xs text-slate-400 font-mono mt-1">{{ $signatures[$key]->employee_id ?? '—' }}</div>
                        <div class="mt-10 border-t border-slate-300 pt-1 text-[10px] text-slate-400">Tanda Tangan & Tanggal</div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
