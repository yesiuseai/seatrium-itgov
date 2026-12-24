@extends('layouts.app')

@section('title', 'SOP-01 Perencanaan Strategis, Aset & Anggaran — Seatrium YardGov')

@section('content')
@php $user = auth()->user(); @endphp
<div class="p-6 space-y-6">
    <div>
        <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">SOP-MGT-IT-01 · APO02 / APO06</div>
        <h1 class="text-2xl font-extrabold text-navy">Perencanaan Strategis, Aset & Anggaran IT/OT</h1>
        <p class="text-sm text-slate-500">Inventaris aset zona IT/OT & perencanaan anggaran RAB (CAPEX/OPEX).</p>
    </div>

    <div class="flex gap-2 border-b border-[#E2E8F0]">
        <button onclick="switchTab('tab-assets', this)" class="tab-btn px-4 py-2.5 text-sm font-bold text-maritime border-b-2 border-maritime">Inventaris Aset</button>
        <button onclick="switchTab('tab-budget', this)" class="tab-btn px-4 py-2.5 text-sm font-bold text-slate-400 border-b-2 border-transparent hover:text-slate-600">Perencanaan Anggaran RAB</button>
    </div>

    <div id="tab-assets" class="space-y-4">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                <form method="GET" action="{{ route('sop01') }}" class="flex flex-wrap gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Zona</label>
                        <select name="zone" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                            <option value="">Semua</option>
                            <option value="Zona_IT" {{ request('zone') === 'Zona_IT' ? 'selected' : '' }}>Zona IT</option>
                            <option value="Zona_OT" {{ request('zone') === 'Zona_OT' ? 'selected' : '' }}>Zona OT</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lifecycle</label>
                        <select name="lifecycle" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                            <option value="">Semua</option>
                            <option value="Active" {{ request('lifecycle') === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Approaching_EoL" {{ request('lifecycle') === 'Approaching_EoL' ? 'selected' : '' }}>Approaching EoL</option>
                            <option value="End_of_Life" {{ request('lifecycle') === 'End_of_Life' ? 'selected' : '' }}>End of Life</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Kritikalitas IIV</label>
                        <select name="criticality" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                            <option value="">Semua</option>
                            <option value="Vital_IIV" {{ request('criticality') === 'Vital_IIV' ? 'selected' : '' }}>Vital (IIV)</option>
                            <option value="High" {{ request('criticality') === 'High' ? 'selected' : '' }}>High</option>
                            <option value="Medium" {{ request('criticality') === 'Medium' ? 'selected' : '' }}>Medium</option>
                        </select>
                    </div>
                    <button class="px-4 py-2 rounded-lg bg-navy text-white text-sm font-bold">Filter</button>
                </form>
                <button onclick="openModal('modal-asset')" class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold hover:bg-sky-700">+ Registrasi Aset</button>
            </div>
        </div>

        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Nama Aset</th><th class="px-4 py-3">Zona</th>
                        <th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Kritikalitas</th><th class="px-4 py-3">EoL</th>
                        <th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Biaya Penggantian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($assets as $asset)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-4 py-3 font-bold text-navy">{{ $asset->asset_code }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $asset->asset_name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $asset->location }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $asset->zone === 'Zona_OT' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700' }}">{{ str_replace('_', ' ', $asset->zone) }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $asset->category }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $asset->criticality === 'Vital_IIV' ? 'bg-rose-100 text-rose-700' : ($asset->criticality === 'High' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ str_replace('_', ' ', $asset->criticality) }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $asset->eol_date->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3">
                                @if ($asset->lifecycle_status === 'Active')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">Active</span>
                                @elseif ($asset->lifecycle_status === 'Approaching_EoL')
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">Approaching EoL</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold">End of Life</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-semibold">{{ number_format($asset->estimated_replacement_cost, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-slate-400">Tidak ada aset yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-budget" class="hidden space-y-4">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-navy">Usulan Anggaran (CAPEX/OPEX)</h2>
                <p class="text-xs text-slate-500">Prioritas 1 (tertinggi) — 5. Reprioritisasi ke arah redundansi jaringan produksi & DRC.</p>
            </div>
            <button onclick="openModal('modal-budget')" class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold hover:bg-sky-700">+ Usulan Anggaran</button>
        </div>

        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Program</th><th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Prio</th><th class="px-4 py-3">Diajukan</th><th class="px-4 py-3">Disetujui</th><th class="px-4 py-3">Status</th>
                        @if (in_array($user->role, ['head_of_it', 'vp_gm_yard']))<th class="px-4 py-3">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($budgets as $budget)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-4 py-3 font-bold text-navy">{{ $budget->budget_code }}<div class="text-[11px] text-slate-400">FY {{ $budget->fiscal_year }}</div></td>
                            <td class="px-4 py-3"><div class="font-semibold">{{ $budget->program_name }}</div><div class="text-[11px] text-slate-400">{{ $budget->asset->asset_name ?? '—' }}</div></td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $budget->budget_type === 'CAPEX' ? 'bg-violet-100 text-violet-700' : 'bg-teal-100 text-teal-700' }}">{{ $budget->budget_type }}</span></td>
                            <td class="px-4 py-3"><span class="px-2 py-1 rounded-md bg-slate-100 font-bold text-slate-600 text-xs">{{ $budget->priority_rank }}</span></td>
                            <td class="px-4 py-3">{{ number_format($budget->requested_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">{{ $budget->approved_amount ? number_format($budget->approved_amount, 0, ',', '.') : '—' }}</td>
                            <td class="px-4 py-3">
                                @php $bcolors = ['Draft' => 'bg-slate-100 text-slate-600', 'Submitted_to_Yard' => 'bg-sky-100 text-sky-700', 'Approved' => 'bg-emerald-100 text-emerald-700', 'Reprioritized' => 'bg-amber-100 text-amber-700']; @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $bcolors[$budget->status] ?? 'bg-slate-100 text-slate-600' }}">{{ str_replace('_', ' ', $budget->status) }}</span>
                            </td>
                            @if (in_array($user->role, ['head_of_it', 'vp_gm_yard']))
                            <td class="px-4 py-3">
                                @if ($budget->status !== 'Approved')
                                <div class="flex gap-1.5">
                                    <form method="POST" action="{{ route('budgets.approve', $budget) }}" class="flex gap-1.5">
                                        @csrf
                                        <input type="number" name="approved_amount" value="{{ (int) $budget->requested_amount }}" min="0" step="1" class="w-24 px-2 py-1 rounded-lg border border-[#E2E8F0] text-xs">
                                        <button class="px-2 py-1 rounded-lg bg-emerald-600 text-white text-[11px] font-bold">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('budgets.reprioritize', $budget) }}" class="flex gap-1.5">
                                        @csrf
                                        <select name="priority_rank" class="px-1 py-1 rounded-lg border border-[#E2E8F0] text-xs">
                                            @for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}" {{ $budget->priority_rank == $i ? 'selected' : '' }}>{{ $i }}</option>@endfor
                                        </select>
                                        <button class="px-2 py-1 rounded-lg bg-amber-500 text-white text-[11px] font-bold">Reprioritas</button>
                                    </form>
                                </div>
                                @endif
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-slate-400">Belum ada usulan anggaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal-asset" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('modal-asset')"></div>
    <div class="relative bg-white rounded-2xl max-w-lg w-full p-6">
        <h3 class="font-extrabold text-navy mb-4">Registrasi Aset IT/OT</h3>
        <form method="POST" action="{{ route('assets.store') }}" class="space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <input name="asset_code" required placeholder="Kode Aset (mis. AST-IT-009)" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                <input name="asset_name" required placeholder="Nama Aset" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <select name="zone" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option value="Zona_IT">Zona IT</option><option value="Zona_OT">Zona OT</option>
                </select>
                <select name="category" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option>Server/ERP</option><option>Core Network</option><option>Yard Wi-Fi/Fiber</option>
                    <option>SCADA/PLC Kran</option><option>Mesin Pemotong Plat</option><option>Sensor IoT Galangan</option><option>Software Lisensi</option>
                </select>
            </div>
            <input name="location" required placeholder="Lokasi (mis. Dermaga 2, Gedung IT)" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            <div class="grid grid-cols-3 gap-3">
                <select name="criticality" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option value="Vital_IIV">Vital (IIV)</option><option value="High">High</option><option value="Medium">Medium</option>
                </select>
                <input type="number" name="purchase_year" required placeholder="Thn Beli" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                <input type="date" name="eol_date" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
            </div>
            <input type="number" name="estimated_replacement_cost" placeholder="Estimasi Biaya Penggantian" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-asset')" class="px-4 py-2 rounded-lg text-slate-500 text-sm font-bold">Batal</button>
                <button class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-budget" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('modal-budget')"></div>
    <div class="relative bg-white rounded-2xl max-w-lg w-full p-6">
        <h3 class="font-extrabold text-navy mb-4">Usulan Anggaran Baru</h3>
        <form method="POST" action="{{ route('budgets.store') }}" class="space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="fiscal_year" required placeholder="Tahun Anggaran" value="{{ now()->year }}" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                <select name="budget_type" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    <option value="CAPEX">CAPEX</option><option value="OPEX">OPEX</option>
                </select>
            </div>
            <input name="program_name" required placeholder="Nama Program" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
            <select name="asset_id" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full">
                <option value="">— Tanpa aset terkait —</option>
                @foreach ($assets as $asset)<option value="{{ $asset->id }}">{{ $asset->asset_code }} — {{ $asset->asset_name }}</option>@endforeach
            </select>
            <div class="grid grid-cols-2 gap-3">
                <select name="priority_rank" required class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
                    @for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}">Prioritas {{ $i }}</option>@endfor
                </select>
                <input type="number" name="requested_amount" required placeholder="Jumlah Diajukan" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm">
            </div>
            <textarea name="justification" required rows="2" placeholder="Justifikasi kebutuhan" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-sm w-full"></textarea>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-budget')" class="px-4 py-2 rounded-lg text-slate-500 text-sm font-bold">Batal</button>
                <button class="px-4 py-2 rounded-lg bg-maritime text-white text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchTab(id, btn) {
        document.getElementById('tab-assets').classList.add('hidden');
        document.getElementById('tab-budget').classList.add('hidden');
        document.getElementById(id).classList.remove('hidden');
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('text-maritime', 'border-maritime');
            b.classList.add('text-slate-400', 'border-transparent');
        });
        btn.classList.remove('text-slate-400', 'border-transparent');
        btn.classList.add('text-maritime', 'border-maritime');
    }
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
</script>
@endpush
