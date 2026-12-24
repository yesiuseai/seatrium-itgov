<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Seatrium YardGov IT/OT')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        navy: '#0F172A',
                        'navy-light': '#1E293B',
                        maritime: '#0284C7',
                    }
                }
            }
        };
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-collapsed .nav-label { display: none; }
        .sidebar-collapsed .nav-group-title { display: none; }
        .sidebar-collapsed aside { width: 72px; }
        .sidebar-collapsed main, .sidebar-collapsed .topbar { margin-left: 72px; }
        aside { width: 260px; transition: width .2s ease; }
        main, .topbar { margin-left: 260px; transition: margin-left .2s ease; }
        .toast { transition: opacity .4s ease, transform .4s ease; }
        .toast.hidden-toast { opacity: 0; transform: translateY(-12px); pointer-events: none; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">
    <div class="no-print fixed inset-0 pointer-events-none opacity-[0.06] bg-cover bg-bottom z-0" style="background-image: url('{{ asset('images/seatrium-shipyard-bg.svg') }}');"></div>

    @php $currentUser = auth()->user(); @endphp

    <aside class="fixed inset-y-0 left-0 z-40 bg-navy text-slate-300 flex flex-col">
        <div class="h-16 flex items-center gap-3 px-5 border-b border-white/10">
            <div class="h-9 w-9 rounded-lg bg-maritime flex items-center justify-center text-white font-extrabold text-sm shrink-0">SG</div>
            <div class="nav-label">
                <div class="text-white font-bold text-sm leading-tight">Seatrium YardGov</div>
                <div class="text-[10px] uppercase tracking-widest text-maritime font-semibold">IT/OT Governance</div>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-5">
            <div>
                <div class="nav-group-title px-3 text-[10px] uppercase tracking-widest text-slate-500 font-semibold mb-2">Executive Overview</div>
                <a href="{{ route('dashboard') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-navy-light text-white' : 'hover:bg-navy-light/60 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3m10-11v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
                    <span class="nav-label">Dashboard & KPI</span>
                </a>
            </div>

            <div>
                <div class="nav-group-title px-3 text-[10px] uppercase tracking-widest text-slate-500 font-semibold mb-2">Tata Naskah & Kontrol</div>
                <a href="{{ route('sop.documents') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('sop.documents') ? 'bg-navy-light text-white' : 'hover:bg-navy-light/60 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v12a2 2 0 01-2 2z"/></svg>
                    <span class="nav-label">Master Dokumen SOP</span>
                </a>
            </div>

            <div>
                <div class="nav-group-title px-3 text-[10px] uppercase tracking-widest text-slate-500 font-semibold mb-2">Modul SOP</div>
                @php
                    $sopNav = [
                        'sop01' => ['SOP-01: Perencanaan & Anggaran', 'APO02/APO06'],
                        'sop02' => ['SOP-02: Manajemen Perubahan RFC', 'BAI06'],
                        'sop03' => ['SOP-03: Evaluasi Kinerja SLA', 'MEA01'],
                        'sop04' => ['SOP-04: Risiko Siber & Kepatuhan', 'APO12/MEA03'],
                        'sop05' => ['SOP-05: Eskalasi Insiden Kritis', 'EDM01'],
                    ];
                @endphp
                @foreach ($sopNav as $route => $meta)
                    <a href="{{ route($route) }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs($route) ? 'bg-navy-light text-white' : 'hover:bg-navy-light/60 hover:text-white' }}">
                        <span class="w-5 h-5 shrink-0 rounded-md bg-maritime/20 text-maritime text-[10px] font-bold flex items-center justify-center">{{ substr($route, -2) }}</span>
                        <span class="nav-label">{{ $meta[0] }} <span class="block text-[10px] text-slate-500 font-normal">{{ $meta[1] }}</span></span>
                    </a>
                @endforeach
            </div>

            <div>
                <div class="nav-group-title px-3 text-[10px] uppercase tracking-widest text-slate-500 font-semibold mb-2">Kepatuhan & Pelaporan</div>
                <a href="{{ route('audit.logs') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('audit.logs') ? 'bg-navy-light text-white' : 'hover:bg-navy-light/60 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="nav-label">Audit Trail Elektronik</span>
                </a>
                <a href="{{ route('executive.report') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('executive.report') ? 'bg-navy-light text-white' : 'hover:bg-navy-light/60 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v12a2 2 0 01-2 2z"/></svg>
                    <span class="nav-label">Laporan Eksekutif</span>
                </a>
            </div>
        </nav>

        <div class="p-3 border-t border-white/10">
            <div class="nav-label px-3 py-2 text-[10px] text-slate-500 leading-relaxed">
                <span class="inline-block h-2 w-2 rounded-full bg-emerald-400 mr-1"></span>
                COBIT 2019 · SNI ISO 27001:2022<br>PP 71/2019 · UU PDP · IEC 62443
            </div>
        </div>
    </aside>

    <header class="topbar fixed top-0 inset-x-0 z-30 h-16 bg-white border-b border-[#E2E8F0] flex items-center justify-between px-5">
        <div class="flex items-center gap-3">
            <button id="sidebarToggle" class="p-2 rounded-lg hover:bg-slate-100 text-slate-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="hidden sm:block">
                <div class="text-xs text-slate-500">Sistem Informasi Tata Kelola & SOP Manajerial IT/OT</div>
                <div class="text-sm font-bold text-navy">PT Seatrium Batam Yard</div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Compliant · PP 71/2019
            </span>
            <div class="flex items-center gap-2.5">
                <div class="h-9 w-9 rounded-full bg-navy text-white flex items-center justify-center font-bold text-sm">{{ strtoupper(substr($currentUser->name, 0, 1)) }}</div>
                <div class="hidden sm:block leading-tight">
                    <div class="text-sm font-bold text-navy">{{ $currentUser->name }}</div>
                    <div class="text-[11px] text-slate-500">{{ $currentUser->employee_id }}</div>
                </div>
                <span class="hidden lg:inline-flex px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wide {{ $currentUser->role === 'evp_cyber_hq' ? 'bg-violet-100 text-violet-700' : ($currentUser->role === 'vp_gm_yard' ? 'bg-amber-100 text-amber-700' : ($currentUser->role === 'head_of_it' ? 'bg-sky-100 text-sky-700' : 'bg-slate-100 text-slate-600')) }}">
                    {{ str_replace('_', ' ', $currentUser->role) }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2 rounded-lg hover:bg-rose-50 text-slate-500 hover:text-rose-600" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="relative z-10 pt-16 min-h-screen">
        @yield('content')
    </main>

    <div id="toastContainer" class="fixed top-20 right-5 z-50 space-y-3 w-80">
        @if (session('success'))
            <div class="toast flex items-start gap-3 px-4 py-3 rounded-xl bg-emerald-600 text-white shadow-lg">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="text-sm font-medium">{{ session('success') }}</div>
            </div>
        @endif
        @if (session('error'))
            <div class="toast flex items-start gap-3 px-4 py-3 rounded-xl bg-rose-600 text-white shadow-lg">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="text-sm font-medium">{{ session('error') }}</div>
            </div>
        @endif
        @if ($errors->any())
            <div class="toast flex items-start gap-3 px-4 py-3 rounded-xl bg-amber-600 text-white shadow-lg">
                <div class="text-sm font-medium">{{ $errors->first() }}</div>
            </div>
        @endif
    </div>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.body.classList.toggle('sidebar-collapsed');
        });

        document.querySelectorAll('.toast').forEach(function (t) {
            setTimeout(function () {
                t.classList.add('hidden-toast');
                setTimeout(function () { t.remove(); }, 400);
            }, 4200);
        });
    </script>
    @stack('scripts')
</body>
</html>
