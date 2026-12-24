@extends('layouts.app')

@section('title', 'Dashboard — Seatrium YardGov IT/OT')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-navy">Executive Dashboard</h1>
            <p class="text-sm text-slate-500">Tata Kelola & SOP Manajerial IT/OT · PT Seatrium Batam Yard · {{ now()->translatedFormat('d F Y') }}</p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E2E8F0] text-xs font-semibold text-slate-600">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            Kerangka Kerja COBIT 2019 Aktif
        </div>
    </div>

    <details class="group bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <summary class="cursor-pointer list-none [&::-webkit-details-marker]:hidden flex items-center justify-between px-5 py-4 hover:bg-slate-50 transition">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-navy text-maritime flex items-center justify-center font-extrabold text-sm">SG</div>
                <div>
                    <div class="font-bold text-navy">Profil Entitas &amp; Mandat Tata Kelola IT/OT</div>
                    <div class="text-xs text-slate-500">PT Seatrium Batam Yard · MGT-SOP/IT-OT/STM-BTM/XI/2026</div>
                </div>
            </div>
            <svg class="w-5 h-5 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </summary>
        <div class="px-5 pb-5 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl bg-slate-50 p-4">
                <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">Identitas &amp; Sektor Operasi</div>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">Fasilitas rekayasa galangan kapal &amp; konstruksi lepas pantai (shipyard &amp; offshore engineering) berskala global yang berlokasi di kawasan industri strategis Batam, Kepulauan Riau.</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4">
                <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">Konvergensi Ekosistem IT &amp; OT</div>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">Integrasi IT korporat (SAP ERP, manajemen proyek, jaringan enterprise) dengan OT industri di lapangan (SCADA/PLC kran berat dermaga, mesin pemotong plat CNC, sensor IoT galangan, serta jaringan fiber/Wi-Fi area yard).</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4">
                <div class="text-[11px] font-bold text-maritime uppercase tracking-wide">Urgensi Tata Kelola &amp; Kepatuhan</div>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">Tata kelola berbasis COBIT 2019 (Domain EDM, APO, BAI, MEA) yang diselaraskan dengan IEC 62443, IMO Maritime Cyber Risk Management, SNI ISO/IEC 27001:2022, PP No. 71 Tahun 2019 (PSTE), dan UU No. 27 Tahun 2022 (UU PDP).</p>
            </div>
        </div>
    </details>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Aset IT/OT</span>
                <span class="h-9 w-9 rounded-lg bg-sky-50 text-maritime flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>
                </span>
            </div>
            <div class="mt-2 text-3xl font-extrabold text-navy">{{ $totalAssets }}</div>
            @if ($eolAssets > 0)
                <div class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-amber-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> {{ $eolAssets }} aset mendekati/akhir masa pakai
                </div>
            @else
                <div class="mt-1 text-xs text-emerald-600 font-semibold">Tidak ada peringatan EoL</div>
            @endif
        </div>

        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">RFC Pending Review</span>
                <span class="h-9 w-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-3xl font-extrabold text-navy">{{ $pendingRfcs }}</div>
            <div class="mt-1 text-xs text-slate-400">Menunggu otorisasi Head of IT (BAI06)</div>
        </div>

        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">SLA Terkini</span>
                <span class="h-9 w-9 rounded-lg {{ $latestSla && $latestSla->overall_status === 'Compliant' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
            </div>
            @if ($latestSla)
                <div class="mt-2 text-2xl font-extrabold {{ $latestSla->overall_status === 'Compliant' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $latestSla->overall_status === 'Compliant' ? 'MEMENUHI' : 'BREACH' }}</div>
                <div class="mt-1 text-xs text-slate-400">Uptime {{ $latestSla->uptime_percentage }}% · P1 {{ $latestSla->p1_response_minutes }}m</div>
            @else
                <div class="mt-2 text-2xl font-extrabold text-slate-300">—</div>
                <div class="mt-1 text-xs text-slate-400">Belum ada evaluasi</div>
            @endif
        </div>

        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Insiden Kritis Aktif</span>
                <span class="h-9 w-9 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-3xl font-extrabold text-navy">{{ $activeIncidentCount }}</div>
            <div class="mt-1 text-xs text-rose-600 font-semibold">Eskalasi 24 jam dipantau</div>
        </div>

        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Utilisasi Anggaran</span>
                <span class="h-9 w-9 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-3xl font-extrabold text-navy">{{ number_format($budgetApproved, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs text-slate-400">dari {{ number_format($budgetRequested, 0, ',', '.') }} diajukan</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-navy">Tren SLA Uptime & P1 Response (6 Minggu)</h2>
                <span class="text-[11px] font-semibold text-slate-400">MEA01</span>
            </div>
            <div class="h-72"><canvas id="slaTrendChart"></canvas></div>
        </div>

        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-navy">Distribusi Risiko</h2>
                <span class="text-[11px] font-semibold text-slate-400">APO12</span>
            </div>
            <div class="h-72"><canvas id="riskChart"></canvas></div>
        </div>
    </div>

    <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-navy">Lifecycle Aset: Zona IT vs Zona OT</h2>
            <span class="text-[11px] font-semibold text-slate-400">APO02</span>
        </div>
        <div class="h-64"><canvas id="assetChart"></canvas></div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <h2 class="font-bold text-navy mb-4">Matriks Tata Kelola COBIT 2019</h2>
            @php
                $domains = ['EDM', 'APO', 'BAI', 'MEA'];
                $domainColors = ['EDM' => 'bg-rose-50 text-rose-700 border-rose-200', 'APO' => 'bg-sky-50 text-sky-700 border-sky-200', 'BAI' => 'bg-amber-50 text-amber-700 border-amber-200', 'MEA' => 'bg-emerald-50 text-emerald-700 border-emerald-200'];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($domains as $domain)
                    <div class="rounded-xl border border-[#E2E8F0] p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2.5 py-1 rounded-md text-xs font-extrabold border {{ $domainColors[$domain] }}">{{ $domain }}</span>
                        </div>
                        <ul class="space-y-2">
                            @foreach ($cobitDocuments->where('cobit_domain', $domain) as $doc)
                                <li class="text-sm">
                                    <a href="{{ route('sop.documents') }}" class="font-semibold text-navy hover:text-maritime">{{ $doc->sop_code }}</a>
                                    <div class="text-xs text-slate-500">{{ $doc->cobit_processes }}</div>
                                </li>
                            @endforeach
                            @if ($cobitDocuments->where('cobit_domain', $domain)->isEmpty())
                                <li class="text-xs text-slate-400 italic">Tidak ada modul terpetakan</li>
                            @endif
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#E2E8F0] p-5">
            <h2 class="font-bold text-navy mb-4">Insiden Kritis Aktif</h2>
            @forelse ($activeIncidents as $incident)
                <a href="{{ route('incidents.show', $incident) }}" class="block rounded-xl border border-[#E2E8F0] p-4 mb-3 hover:border-maritime transition">
                    <div class="flex items-center justify-between">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-100 text-rose-700">{{ $incident->bssn_severity }}</span>
                        <span class="text-[11px] text-slate-400">{{ $incident->incident_code }}</span>
                    </div>
                    <div class="mt-2 text-sm font-semibold text-navy">{{ $incident->title }}</div>
                    <div class="mt-2 flex items-center gap-2 text-xs text-slate-500">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="countdown font-mono font-bold" data-deadline="{{ $incident->escalation_deadline->toIso8601String() }}">--:--:--</span>
                        <span>sisa eskalasi</span>
                    </div>
                </a>
            @empty
                <div class="text-sm text-slate-400 italic">Tidak ada insiden kritis aktif.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const slaTrend = new Chart(document.getElementById('slaTrendChart'), {
        type: 'line',
        data: {
            labels: @json($slaTrendLabels),
            datasets: [
                {
                    label: 'Uptime (%)',
                    data: @json($slaTrendUptime),
                    borderColor: '#0284C7',
                    backgroundColor: 'rgba(2,132,199,0.1)',
                    yAxisID: 'y',
                    tension: 0.3,
                    fill: true,
                },
                {
                    label: 'P1 Response (menit)',
                    data: @json($slaTrendResponse),
                    borderColor: '#f59e0b',
                    backgroundColor: 'transparent',
                    yAxisID: 'y1',
                    tension: 0.3,
                    borderDash: [5, 4],
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: false, min: 98, max: 100, ticks: { callback: v => v + '%' } },
                y1: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false } }
            },
            plugins: { legend: { position: 'bottom' } }
        }
    });

    const riskChart = new Chart(document.getElementById('riskChart'), {
        type: 'doughnut',
        data: {
            labels: @json($riskLevels),
            datasets: [{ data: @json($riskDistribution), backgroundColor: ['#10b981', '#f59e0b', '#f97316', '#e11d48'], borderWidth: 2, borderColor: '#fff' }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { position: 'bottom' } } }
    });

    const assetChart = new Chart(document.getElementById('assetChart'), {
        type: 'bar',
        data: {
            labels: @json($lifecycleStatuses),
            datasets: [
                { label: 'Zona IT', data: @json($assetLifecycleIt), backgroundColor: '#0284C7', borderRadius: 6 },
                { label: 'Zona OT', data: @json($assetLifecycleOt), backgroundColor: '#f59e0b', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            plugins: { legend: { position: 'bottom' } }
        }
    });

    function tick() {
        document.querySelectorAll('.countdown').forEach(function (el) {
            const deadline = new Date(el.dataset.deadline).getTime();
            const diff = deadline - Date.now();
            if (diff <= 0) { el.textContent = '00:00:00'; el.classList.add('text-rose-600'); return; }
            const h = Math.floor(diff / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);
            el.textContent = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        });
    }
    tick();
    setInterval(tick, 1000);
</script>
@endpush
