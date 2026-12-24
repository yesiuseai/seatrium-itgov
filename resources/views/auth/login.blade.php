<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Seatrium YardGov IT/OT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: { navy: '#0F172A', 'navy-light': '#1E293B', maritime: '#0284C7' }
                }
            }
        };
    </script>
</head>
<body class="relative min-h-screen bg-navy font-sans antialiased">
    <div class="fixed inset-0 z-0 bg-cover bg-center" style="background-image: url('{{ asset('images/seatrium-shipyard-bg.svg') }}');"></div>
    <div class="fixed inset-0 z-0 bg-slate-950/85"></div>

    <div class="relative z-10 grid min-h-screen grid-cols-1 lg:grid-cols-2">
        <div class="hidden lg:flex flex-col justify-center px-14 py-12 text-white">
            <div class="flex items-center gap-3 mb-8">
                <div class="h-14 w-14 rounded-2xl bg-maritime flex items-center justify-center text-2xl font-extrabold">SG</div>
                <div>
                    <div class="text-xs uppercase tracking-widest text-maritime font-bold">Seatrium YardGov</div>
                    <div class="text-sm text-slate-300">IT/OT Governance · COBIT 2019</div>
                </div>
            </div>

            <h1 class="text-4xl font-extrabold leading-tight">Profil & Latar Belakang<br>Perusahaan</h1>
            <p class="mt-3 text-lg text-slate-300">PT Seatrium Batam Yard</p>

            <div class="mt-8 space-y-4">
                <div class="rounded-xl bg-white/5 border border-white/10 p-5">
                    <div class="text-[11px] uppercase tracking-widest text-maritime font-bold">Identitas & Sektor Operasi</div>
                    <p class="mt-2 text-sm text-slate-300 leading-relaxed">PT Seatrium Batam Yard merupakan fasilitas rekayasa galangan kapal dan konstruksi lepas pantai (shipyard &amp; offshore engineering) berskala global yang berlokasi di kawasan industri strategis Batam, Kepulauan Riau.</p>
                </div>
                <div class="rounded-xl bg-white/5 border border-white/10 p-5">
                    <div class="text-[11px] uppercase tracking-widest text-maritime font-bold">Konvergensi Ekosistem IT & OT</div>
                    <p class="mt-2 text-sm text-slate-300 leading-relaxed">Operasional galangan mengintegrasikan sistem Information Technology korporat (SAP ERP, manajemen proyek, dan jaringan enterprise) dengan Operational Technology industri di lapangan (sistem SCADA/PLC kran berat dermaga, mesin pemotong plat CNC otomatis, sensor IoT galangan, serta jaringan fiber/Wi-Fi area yard).</p>
                </div>
                <div class="rounded-xl bg-white/5 border border-white/10 p-5">
                    <div class="text-[11px] uppercase tracking-widest text-maritime font-bold">Urgensi Tata Kelola COBIT 2019 & Kepatuhan</div>
                    <p class="mt-2 text-sm text-slate-300 leading-relaxed">Mengingat tingginya risiko downtime produksi dan keselamatan kerja (HSE), Departemen IT/OT menerapkan tata kelola berbasis COBIT 2019 (Domain EDM, APO, BAI, MEA) yang diselaraskan dengan standar keamanan industri IEC 62443, IMO Maritime Cyber Risk Management, SNI ISO/IEC 27001:2022, PP No. 71 Tahun 2019 (PSTE), dan UU No. 27 Tahun 2022 (UU PDP).</p>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-3 text-sm">
                <div class="bg-white/10 rounded-xl p-4 border border-white/10">
                    <div class="text-[10px] uppercase tracking-widest text-maritime font-bold">Dokumen Acuan</div>
                    <div class="mt-1 font-semibold">MGT-SOP/IT-OT/STM-BTM/XI/2026</div>
                </div>
                <div class="bg-white/10 rounded-xl p-4 border border-white/10">
                    <div class="text-[10px] uppercase tracking-widest text-maritime font-bold">Tanggal Efektif</div>
                    <div class="mt-1 font-semibold">11 November 2026</div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-center p-6">
            <div class="w-full max-w-md bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl p-8">
                <div class="lg:hidden h-12 w-12 rounded-xl bg-maritime flex items-center justify-center text-white font-extrabold mb-4">SG</div>
                <h2 class="text-2xl font-extrabold text-navy">Masuk ke Sistem</h2>
                <p class="text-sm text-slate-500 mt-1">Gunakan akun resmi Seatrium Batam Yard.</p>

                @if ($errors->any())
                    <div class="mt-4 px-4 py-3 rounded-lg bg-rose-50 text-rose-700 text-sm border border-rose-200">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-2.5 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-maritime focus:border-maritime outline-none text-sm" placeholder="nama@seatrium.co.id">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                        <input type="password" name="password" id="password" required
                               class="w-full px-4 py-2.5 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-maritime focus:border-maritime outline-none text-sm" placeholder="••••••••">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-lg bg-maritime text-white font-bold text-sm hover:bg-sky-700 transition">
                        Masuk
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-[#E2E8F0]">
                    <div class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-3">Login Cepat Demo (4 Role)</div>
                    <div class="space-y-2">
                        @foreach ($demoUsers as $demo)
                            <button type="button" onclick="fillDemo('{{ $demo['email'] }}')"
                                    class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[#E2E8F0] hover:border-maritime hover:bg-sky-50 transition text-left">
                                <div>
                                    <div class="text-sm font-bold text-navy">{{ $demo['name'] }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $demo['employee_id'] }} · {{ $demo['label'] }}</div>
                                </div>
                                <svg class="w-4 h-4 text-maritime" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password123';
            document.getElementById('password').focus();
        }
    </script>
</body>
</html>
