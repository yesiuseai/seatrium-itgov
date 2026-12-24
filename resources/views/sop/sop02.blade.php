@extends('layouts.app')

@section('title', 'SOP-02 Otorisasi Manajemen Perubahan RFC — Seatrium YardGov')

@section('content')
@php $user = auth()->user(); @endphp
<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">SOP-MGT-IT-02 · BAI06 · ITIL 4 Change Enablement</div>
            <h1 class="text-2xl font-extrabold text-navy">Otorisasi Manajemen Perubahan (RFC)</h1>
            <p class="text-sm text-slate-500">Aturan H-3 lead time & rollback ≤ 30 menit ditegakkan otomatis.</p>
        </div>
        <button onclick="openModal('modal-rfc')" class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold hover:bg-sky-700">+ Ajukan RFC</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach ($rfcs as $rfc)
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-1 rounded-md bg-navy text-white text-xs font-extrabold">{{ $rfc->rfc_number }}</span>
                            @php $rcolors = ['Pending_Review' => 'bg-amber-100 text-amber-700', 'Returned_for_Revision' => 'bg-orange-100 text-orange-700', 'Approved' => 'bg-emerald-100 text-emerald-700', 'Rejected' => 'bg-rose-100 text-rose-700', 'Executed' => 'bg-sky-100 text-sky-700']; @endphp
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $rcolors[$rfc->status] ?? 'bg-slate-100 text-slate-600' }}">{{ str_replace('_', ' ', $rfc->status) }}</span>
                        </div>
                        <h2 class="mt-2 font-bold text-navy">{{ $rfc->title }}</h2>
                        <div class="text-xs text-slate-500 mt-1">{{ $rfc->system_zone }} · Risk: {{ $rfc->risk_level }} · Diajukan {{ $rfc->requester->name ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <div class="p-5 grid grid-cols-2 gap-3">
                <div class="rounded-lg border border-[#E2E8F0] p-3">
                    <div class="text-[10px] font-bold text-slate-400 uppercase">Lead Time (H-3)</div>
                    <div class="mt-1 font-extrabold {{ $rfc->is_h3_compliant ? 'text-emerald-600' : 'text-rose-600' }}">{{ $rfc->lead_time_days }} hari</div>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold {{ $rfc->is_h3_compliant ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $rfc->is_h3_compliant ? 'H-3 OK' : 'H-3 Violation' }}</span>
                </div>
                <div class="rounded-lg border border-[#E2E8F0] p-3">
                    <div class="text-[10px] font-bold text-slate-400 uppercase">Rollback (≤ 30m)</div>
                    <div class="mt-1 font-extrabold {{ $rfc->is_rollback_valid ? 'text-emerald-600' : 'text-rose-600' }}">{{ $rfc->rollback_duration_minutes }} menit</div>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold {{ $rfc->is_rollback_valid ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $rfc->is_rollback_valid ? 'Rollback OK' : 'Rollback Invalid' }}</span>
                </div>
                <div class="rounded-lg bg-slate-50 p-3 col-span-2">
                    <div class="text-[10px] font-bold text-slate-400 uppercase">Maintenance Window</div>
                    <div class="mt-1 text-sm font-semibold text-slate-700">{{ $rfc->maintenance_window ?: '—' }}</div>
                </div>
            </div>

            <div class="px-5 pb-5">
                @if ($rfc->review_notes)
                    <div class="mb-3 px-3 py-2 rounded-lg bg-orange-50 text-orange-700 text-xs">{{ $rfc->review_notes }}</div>
                @endif

                <button onclick="openModal('rfc-modal-{{ $rfc->id }}')" class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] text-navy text-xs font-bold hover:bg-slate-50">Detail & Tindakan</button>
            </div>
        </div>

        <div id="rfc-modal-{{ $rfc->id }}" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/50" onclick="closeModal('rfc-modal-{{ $rfc->id }}')"></div>
            <div class="relative bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-white border-b border-[#E2E8F0] px-6 py-4 flex items-center justify-between">
                    <h3 class="font-extrabold text-navy">{{ $rfc->rfc_number }} — {{ $rfc->title }}</h3>
                    <button onclick="closeModal('rfc-modal-{{ $rfc->id }}')" class="p-2 rounded-lg hover:bg-slate-100 text-slate-500">✕</button>
                </div>
                <div class="p-6 space-y-4 text-sm">
                    <div><div class="font-bold text-slate-400 text-xs uppercase">Deskripsi</div><p class="text-slate-600 mt-1">{{ $rfc->description }}</p></div>
                    <div><div class="font-bold text-slate-400 text-xs uppercase">Dampak Operasional Yard</div><p class="text-slate-600 mt-1">{{ $rfc->yard_operational_impact }}</p></div>
                    <div><div class="font-bold text-slate-400 text-xs uppercase">Rollback Plan</div><p class="text-slate-600 mt-1">{{ $rfc->rollback_plan }}</p></div>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-lg bg-slate-50 p-3"><span class="text-slate-400">Submission:</span> <b>{{ $rfc->submission_date->translatedFormat('d M Y') }}</b></div>
                        <div class="rounded-lg bg-slate-50 p-3"><span class="text-slate-400">Eksekusi:</span> <b>{{ $rfc->planned_execution_date->translatedFormat('d M Y') }}</b></div>
                    </div>

                    @if ($user->role === 'head_of_it' && $rfc->status === 'Pending_Review')
                    <div class="rounded-xl border {{ $rfc->is_rollback_valid ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50/50' }} p-4">
                        <div class="font-bold text-navy mb-3">Panel Otorisasi Head of IT</div>
                        @if (! $rfc->is_rollback_valid)
                            <div class="mb-3 px-3 py-2 rounded-lg bg-rose-100 text-rose-700 text-xs font-semibold">⚠ Rollback plan melebihi 30 menit. Tombol Approve dinonaktifkan — wajib kembalikan untuk revisi.</div>
                        @endif
                        <div class="flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('rfc.approve', $rfc) }}">
                                @csrf
                                <button type="submit" {{ $rfc->is_rollback_valid ? '' : 'disabled' }} class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 disabled:opacity-40 disabled:cursor-not-allowed">Approve RFC</button>
                            </form>
                            <button onclick="toggleNotes('rfc-notes-{{ $rfc->id }}')" class="px-4 py-2 rounded-lg bg-orange-500 text-white text-xs font-bold">Return for Revision</button>
                            <button onclick="toggleNotes('rfc-reject-{{ $rfc->id }}')" class="px-4 py-2 rounded-lg bg-rose-600 text-white text-xs font-bold">Reject</button>
                        </div>
                        <form id="rfc-notes-{{ $rfc->id }}" method="POST" action="{{ route('rfc.return', $rfc) }}" class="hidden mt-3 flex gap-2">
                            @csrf
                            <input name="review_notes" required placeholder="Catatan revisi..." class="flex-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                            <button class="px-3 py-2 rounded-lg bg-orange-500 text-white text-xs font-bold">Kirim</button>
                        </form>
                        <form id="rfc-reject-{{ $rfc->id }}" method="POST" action="{{ route('rfc.reject', $rfc) }}" class="hidden mt-3 flex gap-2">
                            @csrf
                            <input name="review_notes" required placeholder="Alasan penolakan..." class="flex-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                            <button class="px-3 py-2 rounded-lg bg-rose-600 text-white text-xs font-bold">Tolak</button>
                        </form>
                    </div>
                    @endif

                    @if (in_array($user->role, ['head_of_it', 'technical_team']) && $rfc->status === 'Approved')
                    <form method="POST" action="{{ route('rfc.execute', $rfc) }}">
                        @csrf
                        <button class="px-4 py-2 rounded-lg bg-navy text-white text-xs font-bold">Tandai Dieksekusi</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div id="modal-rfc" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('modal-rfc')"></div>
    <div class="relative bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6">
        <h3 class="font-extrabold text-navy mb-4">Formulir Pengajuan RFC</h3>
        <form method="POST" action="{{ route('rfc.store') }}" class="space-y-3">
            @csrf
            <input name="title" required placeholder="Judul Perubahan" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            <div class="grid grid-cols-2 gap-3">
                <select name="system_zone" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option value="Zona_IT">Zona IT</option><option value="Zona_OT">Zona OT</option><option value="Hybrid_IT_OT">Hybrid IT/OT</option>
                </select>
                <select name="risk_level" id="risk_level" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option value="Low">Low</option><option value="Medium">Medium</option><option value="High">High</option>
                </select>
            </div>
            <textarea name="description" required rows="2" placeholder="Deskripsi perubahan" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            <textarea name="yard_operational_impact" required rows="2" placeholder="Dampak operasional yard" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Tanggal Pengajuan</label>
                    <input type="date" name="submission_date" id="submission_date" required class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                </div>
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Tanggal Eksekusi</label>
                    <input type="date" name="planned_execution_date" id="planned_execution_date" required class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                </div>
            </div>
            <div class="px-3 py-2 rounded-lg bg-slate-50 text-xs font-semibold text-slate-600">
                Lead time terhitung: <span id="leadTimePreview" class="text-navy font-extrabold">—</span>
                <span id="h3Preview" class="ml-1 px-2 py-0.5 rounded text-[10px] font-bold"></span>
            </div>
            <textarea name="rollback_plan" required rows="2" placeholder="Rencana rollback" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Durasi Rollback (menit)</label>
                    <input type="number" name="rollback_duration_minutes" id="rollback_duration_minutes" required min="1" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                    <div id="rollbackPreview" class="mt-1 text-[11px] font-bold"></div>
                </div>
                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase">Maintenance Window <span class="text-rose-500">*</span></label>
                    <input type="text" name="maintenance_window" id="maintenance_window" placeholder="Wajib jika High risk" class="mt-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-rfc')" class="px-4 py-2 rounded-lg text-slate-500 text-sm font-bold">Batal</button>
                <button class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold">Ajukan RFC</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    function toggleNotes(id) { document.getElementById(id).classList.toggle('hidden'); }

    function updateRfcPreview() {
        const sub = document.getElementById('submission_date').value;
        const plan = document.getElementById('planned_execution_date').value;
        const leadEl = document.getElementById('leadTimePreview');
        const h3El = document.getElementById('h3Preview');
        if (sub && plan) {
            const days = Math.round((new Date(plan) - new Date(sub)) / 86400000);
            leadEl.textContent = days + ' hari';
            if (days >= 3) { h3El.textContent = 'H-3 OK'; h3El.className = 'ml-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700'; }
            else { h3El.textContent = 'H-3 Violation'; h3El.className = 'ml-1 px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700'; }
        } else { leadEl.textContent = '—'; h3El.textContent = ''; h3El.className = ''; }

        const rb = parseInt(document.getElementById('rollback_duration_minutes').value) || 0;
        const rbEl = document.getElementById('rollbackPreview');
        if (rb > 0) {
            if (rb <= 30) { rbEl.textContent = 'Rollback ≤ 30m OK'; rbEl.className = 'mt-1 text-[11px] font-bold text-emerald-600'; }
            else { rbEl.textContent = 'Rollback > 30m — Invalid'; rbEl.className = 'mt-1 text-[11px] font-bold text-rose-600'; }
        } else { rbEl.textContent = ''; }
    }
    document.getElementById('submission_date').addEventListener('change', updateRfcPreview);
    document.getElementById('planned_execution_date').addEventListener('change', updateRfcPreview);
    document.getElementById('rollback_duration_minutes').addEventListener('input', updateRfcPreview);
</script>
@endpush
