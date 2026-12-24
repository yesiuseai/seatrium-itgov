@extends('layouts.app')

@section('title', 'Master Dokumen SOP — Seatrium YardGov IT/OT')

@section('content')
@php $user = auth()->user(); @endphp
<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-navy">Master Dokumen SOP & Pengesahan Berjenjang</h1>
            <p class="text-sm text-slate-500">Kontrol Dokumen (SNI ISO 9001:2015) · Tata Naskah MGT-SOP/IT-OT/STM-BTM/XI/2026</p>
        </div>
    </div>

    <div class="bg-navy rounded-2xl p-6 text-white">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="text-[11px] uppercase tracking-widest text-maritime font-bold">Buku Tata Kelola & SOP Manajerial IT/OT</div>
                <div class="text-2xl font-extrabold mt-1">PT Seatrium Batam Yard</div>
                <div class="text-sm text-slate-300 mt-2 font-mono">No. Dokumen: MGT-SOP/IT-OT/STM-BTM/XI/2026</div>
                <div class="text-sm text-slate-300 font-mono">Tanggal Efektif: 11 November 2026</div>
            </div>
            <div class="text-right space-y-1">
                <div class="px-4 py-2 rounded-lg bg-white/10 border border-white/10 text-xs font-semibold">Kerangka: COBIT 2019</div>
                <div class="px-4 py-2 rounded-lg bg-white/10 border border-white/10 text-xs font-semibold">ITIL 4 · IEC 62443 · ISO/IEC 27001:2022</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach ($documents as $doc)
        @php
            $steps = is_array($doc->operational_steps) ? $doc->operational_steps : json_decode($doc->operational_steps ?? '[]', true);
            $steps = is_array($steps) ? $steps : [];
        @endphp
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden flex flex-col">
            <div class="p-5 border-b border-[#E2E8F0] flex items-start justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-md bg-navy text-white text-xs font-extrabold">{{ $doc->sop_code }}</span>
                        @if ($doc->status === 'Effective')
                            <span class="px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-bold">Effective</span>
                        @elseif ($doc->status === 'Reviewed')
                            <span class="px-2 py-1 rounded-full bg-amber-100 text-amber-700 text-[11px] font-bold">Reviewed</span>
                        @else
                            <span class="px-2 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">Draft</span>
                        @endif
                    </div>
                    <h2 class="mt-2 font-bold text-navy leading-snug">{{ $doc->title }}</h2>
                    <div class="mt-1 text-xs text-slate-500">v{{ $doc->version }} · Efektif {{ $doc->effective_date->translatedFormat('d M Y') }}</div>
                </div>
                <div class="shrink-0 text-right">
                    <div class="px-2 py-1 rounded-md bg-sky-50 text-sky-700 text-[11px] font-bold">{{ $doc->cobit_domain }}</div>
                    <div class="mt-1 text-[10px] text-slate-400">{{ $doc->cobit_processes }}</div>
                </div>
            </div>

            <div class="p-5 flex-1">
                <div class="text-sm text-slate-600 line-clamp-3">{{ $doc->objective }}</div>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach (array_filter(array_map('trim', explode(',', $doc->external_standards))) as $std)
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-500 text-[10px] font-semibold">{{ $std }}</span>
                    @endforeach
                </div>
            </div>

            <div class="px-5 pb-5 space-y-2">
                <div class="flex items-center gap-3 text-[11px]">
                    <span class="text-slate-500">Dibuat:</span>
                    <span class="font-semibold">{{ $doc->creator->name ?? '—' }}</span>
                    <span class="text-emerald-500">✓</span>
                </div>
                <div class="flex items-center gap-3 text-[11px]">
                    <span class="text-slate-500">Ditinjau:</span>
                    <span class="font-semibold">{{ $doc->reviewer->name ?? '—' }}</span>
                    <span class="{{ $doc->reviewer ? 'text-emerald-500' : 'text-slate-300' }}">{{ $doc->reviewer ? '✓' : '•' }}</span>
                </div>
                <div class="flex items-center gap-3 text-[11px]">
                    <span class="text-slate-500">Disahkan:</span>
                    <span class="font-semibold">{{ $doc->approver->name ?? '—' }}</span>
                    <span class="{{ $doc->approver ? 'text-emerald-500' : 'text-slate-300' }}">{{ $doc->approver ? '✓' : '•' }}</span>
                </div>
            </div>

            <div class="px-5 pb-5 flex flex-wrap gap-2">
                <button onclick="openModal('modal-{{ $doc->id }}')" class="flex-1 px-3 py-2 rounded-lg bg-navy text-white text-xs font-bold hover:bg-navy-light">Detail & Alur Kerja</button>
                @if ($user->role === 'vp_gm_yard' && ! $doc->reviewed_by_id)
                    <form method="POST" action="{{ route('sop.review', $doc) }}">
                        @csrf
                        <button class="px-3 py-2 rounded-lg bg-amber-500 text-white text-xs font-bold hover:bg-amber-600">Ditinjau (VP/GM)</button>
                    </form>
                @endif
                @if ($user->role === 'evp_cyber_hq' && ! $doc->approved_by_id && $doc->reviewed_by_id)
                    <form method="POST" action="{{ route('sop.approve', $doc) }}">
                        @csrf
                        <button class="px-3 py-2 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">Disahkan (EVP)</button>
                    </form>
                @endif
            </div>
        </div>

        <div id="modal-{{ $doc->id }}" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/50" onclick="closeModal('modal-{{ $doc->id }}')"></div>
            <div class="relative bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-white border-b border-[#E2E8F0] px-6 py-4 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">{{ $doc->doc_number }}</div>
                        <h3 class="font-extrabold text-navy">{{ $doc->sop_code }} — {{ $doc->title }}</h3>
                    </div>
                    <button onclick="closeModal('modal-{{ $doc->id }}')" class="p-2 rounded-lg hover:bg-slate-100 text-slate-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wide text-slate-400 mb-2">Pemetaan COBIT 2019 & Standar</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-lg bg-slate-50 p-3">
                                <div class="text-[10px] font-bold text-slate-400 uppercase">Domain</div>
                                <div class="font-bold text-navy">{{ $doc->cobit_domain }}</div>
                            </div>
                            <div class="rounded-lg bg-slate-50 p-3">
                                <div class="text-[10px] font-bold text-slate-400 uppercase">Proses</div>
                                <div class="font-bold text-navy">{{ $doc->cobit_processes }}</div>
                            </div>
                            <div class="rounded-lg bg-slate-50 p-3 col-span-2">
                                <div class="text-[10px] font-bold text-slate-400 uppercase">Standar Eksternal</div>
                                <div class="text-sm text-slate-600">{{ $doc->external_standards }}</div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wide text-slate-400 mb-2">Tujuan</h4>
                        <p class="text-sm text-slate-600">{{ $doc->objective }}</p>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wide text-slate-400 mb-3">Alur Kerja Operasional</h4>
                        @if (count($steps))
                            <ol class="space-y-3">
                                @foreach ($steps as $i => $step)
                                    <li class="flex gap-3">
                                        <span class="h-6 w-6 shrink-0 rounded-full bg-maritime text-white text-xs font-bold flex items-center justify-center">{{ $i + 1 }}</span>
                                        <span class="text-sm text-slate-600">{{ $step }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="text-sm text-slate-400 italic">Belum ada alur kerja.</p>
                        @endif
                    </div>

                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wide text-slate-400 mb-2">Riwayat Revisi (SNI ISO 9001:2015)</h4>
                        <div class="rounded-lg border border-[#E2E8F0] overflow-hidden">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50 text-left text-xs text-slate-500">
                                    <tr><th class="px-4 py-2">Versi</th><th class="px-4 py-2">Ringkasan Perubahan</th><th class="px-4 py-2">Oleh</th><th class="px-4 py-2">Tanggal</th></tr>
                                </thead>
                                <tbody class="divide-y divide-[#E2E8F0]">
                                    @forelse ($doc->revisions as $rev)
                                        <tr>
                                            <td class="px-4 py-2 font-bold text-navy">v{{ $rev->version_number }}</td>
                                            <td class="px-4 py-2 text-slate-600">{{ $rev->change_summary }}</td>
                                            <td class="px-4 py-2 text-slate-500">{{ $rev->reviser->name ?? '—' }}</td>
                                            <td class="px-4 py-2 text-slate-500">{{ $rev->revision_date->translatedFormat('d M Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="px-4 py-3 text-slate-400 italic">Belum ada revisi.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if (in_array($user->role, ['head_of_it', 'evp_cyber_hq']))
                        <div class="rounded-xl border border-maritime/30 bg-sky-50/50 p-4">
                            <h4 class="text-sm font-bold text-navy mb-3">Catat Revisi Baru</h4>
                            <form method="POST" action="{{ route('sop.revision', $doc) }}" class="space-y-3">
                                @csrf
                                <div class="grid grid-cols-3 gap-3">
                                    <input name="version_number" required placeholder="Versi (mis. 1.1)" class="col-span-1 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm focus:ring-2 focus:ring-maritime outline-none">
                                    <input name="change_summary" required placeholder="Ringkasan perubahan" class="col-span-2 px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm focus:ring-2 focus:ring-maritime outline-none">
                                </div>
                                <button class="px-4 py-2 rounded-lg bg-maritime text-white text-xs font-bold hover:bg-sky-700">Simpan Revisi</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
</script>
@endpush
