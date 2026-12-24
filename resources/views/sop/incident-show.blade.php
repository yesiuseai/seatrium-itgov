@extends('layouts.app')

@section('title', $incident->incident_code.' — War-Room — Seatrium YardGov')

@section('content')
@php $user = auth()->user(); @endphp
<div class="p-6 space-y-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('sop05') }}" class="p-2 rounded-lg border border-[#E2E8F0] text-slate-500 hover:bg-slate-50">←</a>
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2 py-1 rounded-md bg-navy text-white text-xs font-extrabold">{{ $incident->incident_code }}</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">{{ str_replace('_', ' ', $incident->bssn_severity) }}</span>
            </div>
            <h1 class="text-xl font-extrabold text-navy mt-1">{{ $incident->title }}</h1>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
                <h2 class="text-xs font-bold text-slate-400 uppercase mb-3">Detail Insiden</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Kategori</dt><dd class="font-semibold">{{ str_replace('_', ' ', $incident->incident_category) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Zona</dt><dd class="font-semibold">{{ str_replace('_', ' ', $incident->affected_zone) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Terdeteksi</dt><dd class="font-semibold">{{ $incident->detected_at->format('d M Y H:i') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Dilaporkan oleh</dt><dd class="font-semibold">{{ $incident->reporter->name ?? '—' }}</dd></div>
                </dl>
            </div>

            @if ($incident->incident_status !== 'Resolved' && $incident->escalation_status === 'Pending_Escalation')
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-rose-200 p-5">
                <div class="text-xs font-bold text-rose-600 uppercase">Sisa Waktu Eskalasi</div>
                <div class="countdown font-mono text-3xl font-extrabold text-rose-600 mt-1" data-deadline="{{ $incident->escalation_deadline->toIso8601String() }}">--:--:--</div>
                @if ($user->role === 'head_of_it')
                <form method="POST" action="{{ route('incidents.escalate', $incident) }}" class="mt-3">
                    @csrf
                    <button class="w-full px-4 py-2.5 rounded-lg bg-rose-600 text-white text-sm font-bold hover:bg-rose-700">Eskalasi ke VP/GM & HQ</button>
                </form>
                @endif
            </div>
            @endif

            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5 text-sm">
                <h2 class="text-xs font-bold text-slate-400 uppercase mb-2">Kronologi</h2>
                <p class="text-slate-600">{{ $incident->chronology }}</p>
                <h2 class="text-xs font-bold text-slate-400 uppercase mb-2 mt-4">Tindakan Segera</h2>
                <p class="text-slate-600">{{ $incident->immediate_action }}</p>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] flex flex-col" style="height: calc(100vh - 140px);">
            <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <h2 class="font-bold text-navy">War-Room Live Chat</h2>
                </div>
                <span class="text-[11px] text-slate-400">Polling 3 detik</span>
            </div>
            <div id="chatMessages" class="flex-1 overflow-y-auto p-5 space-y-3 bg-slate-50/50"></div>
            <form id="chatForm" class="p-4 border-t border-[#E2E8F0] flex gap-2">
                @csrf
                <input id="chatInput" type="text" placeholder="Ketik pesanan/update penanganan insiden..." class="flex-1 px-4 py-2.5 rounded-lg border border-[#E2E8F0] text-sm focus:ring-2 focus:ring-maritime outline-none">
                <button class="px-5 py-2.5 rounded-lg bg-maritime text-white text-sm font-bold hover:bg-sky-700">Kirim</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const incidentId = {{ $incident->id }};
    const chatBox = document.getElementById('chatMessages');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let lastCount = 0;

    function roleBadge(role) {
        const map = { head_of_it: 'bg-sky-100 text-sky-700', technical_team: 'bg-slate-100 text-slate-600', vp_gm_yard: 'bg-amber-100 text-amber-700', evp_cyber_hq: 'bg-violet-100 text-violet-700' };
        return '<span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase ' + (map[role] || 'bg-slate-100 text-slate-600') + '">' + role.replace(/_/g, ' ') + '</span>';
    }

    function renderMessage(m) {
        const div = document.createElement('div');
        div.className = 'flex ' + (m.is_self ? 'justify-end' : 'justify-start');
        div.innerHTML =
            '<div class="max-w-[75%] rounded-2xl px-4 py-2.5 ' + (m.is_self ? 'bg-maritime text-white rounded-br-sm' : 'bg-white border border-[#E2E8F0] rounded-bl-sm') + '">' +
                '<div class="flex items-center gap-1.5 mb-0.5">' +
                    '<span class="font-bold text-xs ' + (m.is_self ? 'text-white' : 'text-navy') + '">' + m.user + '</span>' +
                    roleBadge(m.role) +
                '</div>' +
                '<div class="text-sm whitespace-pre-wrap">' + m.message + '</div>' +
                '<div class="text-[10px] mt-1 ' + (m.is_self ? 'text-sky-100' : 'text-slate-400') + '">' + m.created_at + '</div>' +
            '</div>';
        return div;
    }

    async function loadMessages() {
        const res = await fetch('/api/incidents/' + incidentId + '/messages', { headers: { 'Accept': 'application/json' } });
        const messages = await res.json();
        if (messages.length !== lastCount) {
            chatBox.innerHTML = '';
            messages.forEach(m => chatBox.appendChild(renderMessage(m)));
            chatBox.scrollTop = chatBox.scrollHeight;
            lastCount = messages.length;
        }
    }

    document.getElementById('chatForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        const input = document.getElementById('chatInput');
        const message = input.value.trim();
        if (!message) return;
        const res = await fetch('/api/incidents/' + incidentId + '/messages', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ message: message })
        });
        if (res.ok) {
            input.value = '';
            await loadMessages();
        }
    });

    function tick() {
        const el = document.querySelector('.countdown');
        if (!el) return;
        const diff = new Date(el.dataset.deadline).getTime() - Date.now();
        if (diff <= 0) { el.textContent = '00:00:00'; return; }
        const h = Math.floor(diff / 3600000), m = Math.floor((diff % 3600000) / 60000), s = Math.floor((diff % 60000) / 1000);
        el.textContent = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    }
    tick(); setInterval(tick, 1000);
    loadMessages(); setInterval(loadMessages, 3000);
</script>
@endpush
