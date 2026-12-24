@extends('layouts.app')

@section('title', 'SOP-05 Pelaporan Eksekutif & Eskalasi Insiden Kritis — Seatrium YardGov')

@section('content')
@php $user = auth()->user(); @endphp
<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">SOP-MGT-IT-05 · EDM01 · Peraturan BSSN No. 8/2020 & 10/2020</div>
            <h1 class="text-2xl font-extrabold text-navy">Pelaporan Eksekutif & Eskalasi Insiden Kritis</h1>
            <p class="text-sm text-slate-500">Flash report P1/P2/P3 dengan batas eskalasi 24 jam (CSIRT).</p>
        </div>
        <button onclick="openModal('modal-incident')" class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold hover:bg-sky-700">+ Laporkan Insiden</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach ($incidents as $incident)
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0]">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-1 rounded-md bg-navy text-white text-xs font-extrabold">{{ $incident->incident_code }}</span>
                            @php $sc = ['Kritikal_P1' => 'bg-rose-100 text-rose-700', 'Tinggi_P2' => 'bg-orange-100 text-orange-700', 'Sedang_P3' => 'bg-amber-100 text-amber-700']; @endphp
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $sc[$incident->bssn_severity] ?? 'bg-slate-100' }}">{{ str_replace('_', ' ', $incident->bssn_severity) }}</span>
                        </div>
                        <h2 class="mt-2 font-bold text-navy">{{ $incident->title }}</h2>
                        <div class="text-xs text-slate-500 mt-1">{{ str_replace('_', ' ', $incident->incident_category) }} · {{ str_replace('_', ' ', $incident->affected_zone) }} · Terdeteksi {{ $incident->detected_at->translatedFormat('d M Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <div class="p-5 space-y-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500">Status insiden</span>
                    @php $is = ['Active_Investigation' => 'bg-sky-100 text-sky-700', 'Containment' => 'bg-amber-100 text-amber-700', 'Resolved' => 'bg-emerald-100 text-emerald-700']; @endphp
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $is[$incident->incident_status] ?? 'bg-slate-100' }}">{{ str_replace('_', ' ', $incident->incident_status) }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500">Status eskalasi</span>
                    @php $es = ['Pending_Escalation' => 'bg-slate-100 text-slate-600', 'Escalated_On_Time' => 'bg-emerald-100 text-emerald-700', 'Escalation_Overdue' => 'bg-rose-100 text-rose-700']; @endphp
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $es[$incident->escalation_status] ?? 'bg-slate-100' }}">{{ str_replace('_', ' ', $incident->escalation_status) }}</span>
                </div>

                @if ($incident->incident_status !== 'Resolved' && $incident->escalation_status === 'Pending_Escalation')
                <div class="rounded-lg bg-rose-50 border border-rose-200 p-3 flex items-center justify-between">
                    <div class="text-xs">
                        <div class="font-bold text-rose-700">Sisa waktu eskalasi (24 jam)</div>
                        <div class="countdown font-mono text-lg font-extrabold text-rose-600" data-deadline="{{ $incident->escalation_deadline->toIso8601String() }}">--:--:--</div>
                    </div>
                </div>
                @endif

                @if ($user->role === 'head_of_it' && $incident->escalation_status === 'Pending_Escalation' && $incident->incident_status !== 'Resolved')
                <form method="POST" action="{{ route('incidents.escalate', $incident) }}">
                    @csrf
                    <button class="w-full px-4 py-2.5 rounded-lg bg-rose-600 text-white text-sm font-bold hover:bg-rose-700">Eskalasi Flash Report ke VP/GM Yard & HQ Cybersecurity</button>
                </form>
                @endif

                <div class="flex gap-2">
                    <a href="{{ route('incidents.show', $incident) }}" class="flex-1 px-3 py-2 rounded-lg bg-navy text-white text-xs font-bold text-center hover:bg-navy-light">Buka War-Room Chat</a>
                    @if (in_array($user->role, ['head_of_it', 'technical_team']))
                    <form method="POST" action="{{ route('incidents.status', $incident) }}" class="flex-1 flex gap-1">
                        @csrf
                        <select name="incident_status" class="flex-1 px-2 py-2 rounded-lg border border-[#E2E8F0] text-xs">
                            <option value="Active_Investigation" {{ $incident->incident_status === 'Active_Investigation' ? 'selected' : '' }}>Investigasi</option>
                            <option value="Containment" {{ $incident->incident_status === 'Containment' ? 'selected' : '' }}>Containment</option>
                            <option value="Resolved" {{ $incident->incident_status === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                        <button class="px-2 py-2 rounded-lg border border-[#E2E8F0] text-xs font-bold text-navy">Update</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div id="modal-incident" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('modal-incident')"></div>
    <div class="relative bg-white rounded-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6">
        <h3 class="font-extrabold text-navy mb-4">Flash Report Insiden Kritis</h3>
        <form method="POST" action="{{ route('incidents.store') }}" class="space-y-3">
            @csrf
            <input name="title" required placeholder="Judul insiden" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            <div class="grid grid-cols-2 gap-3">
                <select name="incident_category" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option>Ransomware</option><option>Core_Network_Down_Over_1H</option><option>OT_Crane_Production_Malfunction</option><option>Data_Breach_Suspected</option>
                </select>
                <select name="bssn_severity" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option value="Kritikal_P1">Kritikal (P1)</option><option value="Tinggi_P2">Tinggi (P2)</option><option value="Sedang_P3">Sedang (P3)</option>
                </select>
            </div>
            <select name="affected_zone" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                <option value="Zona_IT">Zona IT</option><option value="Zona_OT">Zona OT</option><option value="Both">Both (IT & OT)</option>
            </select>
            <textarea name="chronology" required rows="2" placeholder="Kronologi kejadian" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            <textarea name="immediate_action" required rows="2" placeholder="Tindakan segera yang diambil" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-[11px] font-bold text-slate-500 uppercase">Waktu Terdeteksi</label><input type="date" name="detected_at" required value="{{ now()->toDateString() }}" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></div>
                <div><label class="text-[11px] font-bold text-slate-500 uppercase">Status Awal</label>
                    <select name="incident_status" required class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                        <option value="Active_Investigation">Active Investigation</option><option value="Containment">Containment</option><option value="Resolved">Resolved</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-incident')" class="px-4 py-2 rounded-lg text-slate-500 text-sm font-bold">Batal</button>
                <button class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold">Laporkan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    function tick() {
        document.querySelectorAll('.countdown').forEach(function (el) {
            const diff = new Date(el.dataset.deadline).getTime() - Date.now();
            if (diff <= 0) { el.textContent = '00:00:00'; el.classList.add('text-rose-800'); return; }
            const h = Math.floor(diff / 3600000), m = Math.floor((diff % 3600000) / 60000), s = Math.floor((diff % 60000) / 1000);
            el.textContent = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        });
    }
    tick(); setInterval(tick, 1000);
</script>
@endpush
