@extends('layouts.app')

@section('title', 'SOP-03 Pengawasan Kinerja & Evaluasi SLA — Seatrium YardGov')

@section('content')
@php $user = auth()->user(); @endphp
<div class="p-6 space-y-6">
    <div>
        <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">SOP-MGT-IT-03 · MEA01 · ITIL 4 Service Level Management</div>
        <h1 class="text-2xl font-extrabold text-navy">Pengawasan Kinerja Operasional & Evaluasi SLA</h1>
        <p class="text-sm text-slate-500">Ambang batas wajib: Uptime ≥ 99.9% · P1 Response < 15 menit · Backup 100%.</p>
    </div>

    @if (in_array($user->role, ['head_of_it', 'technical_team']))
    <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-6">
        <h2 class="font-bold text-navy mb-4">Form Evaluasi SLA Mingguan</h2>
        <form method="POST" action="{{ route('sla.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="text-[11px] font-bold text-slate-500 uppercase">Minggu Evaluasi</label>
                <input name="evaluation_week" required placeholder="Mis. Week 49" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            </div>
            <div>
                <label class="text-[11px] font-bold text-slate-500 uppercase">Tanggal Evaluasi</label>
                <input type="date" name="evaluation_date" required value="{{ now()->toDateString() }}" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            </div>
            <div>
                <label class="text-[11px] font-bold text-slate-500 uppercase">Uptime (%)</label>
                <input type="number" step="0.001" name="uptime_percentage" id="uptime_percentage" required value="99.900" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                <div id="uptimeStatus" class="mt-1 text-[11px] font-bold"></div>
            </div>
            <div>
                <label class="text-[11px] font-bold text-slate-500 uppercase">P1 Response (menit)</label>
                <input type="number" name="p1_response_minutes" id="p1_response_minutes" required value="8" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                <div id="responseStatus" class="mt-1 text-[11px] font-bold"></div>
            </div>
            <div>
                <label class="text-[11px] font-bold text-slate-500 uppercase">Backup Success (%)</label>
                <input type="number" step="0.01" name="backup_success_percentage" id="backup_success_percentage" required value="100" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                <div id="backupStatus" class="mt-1 text-[11px] font-bold"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Total Tiket</label>
                    <input type="number" name="total_tickets" required min="0" value="0" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                </div>
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Tiket Selesai</label>
                    <input type="number" name="resolved_tickets" required min="0" value="0" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="text-[11px] font-bold text-slate-500 uppercase">Catatan Coaching / Beban Kerja Personel</label>
                <textarea name="personnel_evaluation_notes" rows="2" placeholder="Evaluasi kinerja personel..." class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold hover:bg-sky-700">Simpan Evaluasi</button>
            </div>
        </form>
    </div>
    @endif

    <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0]"><h2 class="font-bold text-navy">Riwayat Evaluasi SLA</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Minggu</th><th class="px-4 py-3">Uptime</th><th class="px-4 py-3">P1 Resp.</th>
                        <th class="px-4 py-3">Backup</th><th class="px-4 py-3">Tiket</th><th class="px-4 py-3">Overall</th><th class="px-4 py-3">Evaluator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-4 py-3"><div class="font-bold text-navy">{{ $log->evaluation_week }}</div><div class="text-[11px] text-slate-400">{{ $log->evaluation_date->translatedFormat('d M Y') }}</div></td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $log->uptime_percentage }}%</div>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $log->is_uptime_compliant ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $log->is_uptime_compliant ? 'MEMENUHI' : 'BREACH' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $log->p1_response_minutes }}m</div>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $log->is_response_compliant ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $log->is_response_compliant ? 'MEMENUHI' : 'BREACH' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $log->backup_success_percentage }}%</div>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $log->is_backup_compliant ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $log->is_backup_compliant ? 'MEMENUHI' : 'BREACH' }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $log->resolved_tickets }}/{{ $log->total_tickets }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $log->overall_status === 'Compliant' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $log->overall_status === 'Compliant' ? 'MEMENUHI SLA' : 'BREACH SLA' }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $log->evaluator->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada evaluasi SLA.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function setBadge(el, ok, okText, badText) {
        el.textContent = ok ? okText : badText;
        el.className = 'mt-1 text-[11px] font-bold ' + (ok ? 'text-emerald-600' : 'text-rose-600');
    }
    function updateSlaPreview() {
        const uptime = parseFloat(document.getElementById('uptime_percentage').value);
        const resp = parseInt(document.getElementById('p1_response_minutes').value);
        const backup = parseFloat(document.getElementById('backup_success_percentage').value);
        setBadge(document.getElementById('uptimeStatus'), uptime >= 99.9, '✓ MEMENUHI (≥ 99.9%)', '✗ BREACH (< 99.9%)');
        setBadge(document.getElementById('responseStatus'), resp < 15, '✓ MEMENUHI (< 15m)', '✗ BREACH (≥ 15m)');
        setBadge(document.getElementById('backupStatus'), backup === 100, '✓ MEMENUHI (100%)', '✗ BREACH (≠ 100%)');
    }
    ['uptime_percentage', 'p1_response_minutes', 'backup_success_percentage'].forEach(id => {
        document.getElementById(id).addEventListener('input', updateSlaPreview);
    });
    updateSlaPreview();
</script>
@endpush
