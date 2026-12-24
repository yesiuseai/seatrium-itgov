@extends('layouts.app')

@section('title', 'Audit Trail Elektronik — Seatrium YardGov')

@section('content')
<div class="p-6 space-y-6">
    <div>
        <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">PP No. 71/2019 · SNI ISO/IEC 27001:2022</div>
        <h1 class="text-2xl font-extrabold text-navy">Audit Trail Elektronik (Immutable)</h1>
        <p class="text-sm text-slate-500">Jejak audit elektronik tidak dapat diubah — read-only untuk seluruh aktivitas sistem.</p>
    </div>

    <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
        <form method="GET" action="{{ route('audit.logs') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Cari</label>
                <input name="search" value="{{ request('search') }}" placeholder="Nama, referensi, atau detail..." class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Modul</label>
                <select name="module" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option value="">Semua</option>
                    @foreach ($modules as $m)<option value="{{ $m }}" {{ request('module') === $m ? 'selected' : '' }}>{{ $m }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Aksi</label>
                <select name="action" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option value="">Semua</option>
                    @foreach ($actions as $a)<option value="{{ $a }}" {{ request('action') === $a ? 'selected' : '' }}>{{ $a }}</option>@endforeach
                </select>
            </div>
            <button class="px-4 py-2 rounded-lg bg-navy text-white text-sm font-bold">Filter</button>
            @if (request()->hasAny(['search', 'module', 'action']))<a href="{{ route('audit.logs') }}" class="px-4 py-2 rounded-lg text-slate-500 text-sm font-bold">Reset</a>@endif
        </form>
    </div>

    <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Pengguna</th><th class="px-4 py-3">Aksi</th>
                        <th class="px-4 py-3">Modul</th><th class="px-4 py-3">Referensi</th><th class="px-4 py-3">Detail</th><th class="px-4 py-3">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-navy">{{ $log->user_name ?? 'System' }}</div>
                                <div class="text-[10px] text-slate-400 uppercase">{{ $log->user_role ?? '—' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @php $acol = ['CREATE' => 'bg-sky-100 text-sky-700', 'UPDATE' => 'bg-amber-100 text-amber-700', 'APPROVE' => 'bg-emerald-100 text-emerald-700', 'REJECT' => 'bg-rose-100 text-rose-700', 'ESCALATE' => 'bg-orange-100 text-orange-700', 'LOGIN' => 'bg-slate-100 text-slate-600']; @endphp
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $acol[$log->action] ?? 'bg-slate-100 text-slate-600' }}">{{ $log->action }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $log->module }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $log->record_reference ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500 max-w-xs">{{ $log->details ?? '—' }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-400">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada entri audit.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-[#E2E8F0]">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
