<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otentikasi Administrator — Klinik Medika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background-color: #F5F4F0;
            background-image: url("/images/bg-login.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #141413;
        }
        .font-mono-num { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 lg:p-8 antialiased">

    <div class="w-full max-w-4xl bg-white border border-[#141413] grid grid-cols-1 lg:grid-cols-12">

        <!-- PANEL KIRI (Khusus Desktop): Identitas Klinik -->
        <div class="hidden lg:flex lg:col-span-5 bg-[#141413] text-[#F5F4F0] p-8 sm:p-10 flex-col justify-between">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 bg-[#0D5C63]"></span>
                    <span class="font-mono-num text-xs uppercase tracking-widest text-[#A39F96]">Antrian Digital</span>
                </div>
                <h1 class="text-2xl font-bold tracking-tight mt-6 leading-snug text-white">
                    Sistem Manajemen Antrian Terpadu
                </h1>
                <p class="text-xs text-[#A39F96] mt-3 leading-relaxed">
                    Panel kendali pemanggilan nomor antrian pasien, pencatatan poli tujuan, dan pembaruan layar monitor publik secara langsung.
                </p>
            </div>

            <div class="border-t border-[#2C2C29] pt-5 text-xs text-[#A39F96]">
                <span class="block font-semibold text-white">Klinik Medika</span>
                <span class="text-[11px]">Sistem Antrian Pasien Terintegrasi</span>
            </div>
        </div>

        <!-- PANEL KANAN: Form Login -->
        <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between bg-white">
            <div>
                <div class="flex items-center justify-between border-b border-[#E5E2DC] pb-4 mb-6">
                    <div>
                        <h2 class="text-base font-bold uppercase tracking-wider text-[#141413]">Login Administrator</h2>
                        <p class="text-xs text-[#6B6860] mt-0.5">Silakan masukkan email dan kata sandi Anda</p>
                    </div>
                    <span class="font-mono-num text-[11px] bg-[#F5F4F0] border border-[#D6D3CD] px-2 py-1 text-[#6B6860]">AUTH</span>
                </div>

                @if($errors->any())
                    <div class="mb-4 border border-[#FCA5A5] bg-[#FEE2E2] text-[#991B1B] px-3.5 py-2.5 text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-[#141413] mb-1">
                            Alamat Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="nama@email.com"
                            class="w-full border border-[#C8C4BC] px-3.5 py-2.5 text-sm bg-white text-[#141413] focus:outline-none focus:border-[#141413]">
                    </div>

                    <div>
                        <label for="password" class="block text-[11px] font-bold uppercase tracking-wider text-[#141413] mb-1">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                placeholder="Masukkan kata sandi"
                                class="w-full border border-[#C8C4BC] pl-3.5 pr-16 py-2.5 text-sm bg-white text-[#141413] focus:outline-none focus:border-[#141413]">
                            <button type="button" onclick="toggleSandi()" id="btn-sandi"
                                class="absolute right-3 top-1/2 -translate-y-1/2 font-mono-num text-[11px] uppercase text-[#6B6860] hover:text-[#141413] font-bold cursor-pointer">
                                LIHAT
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-[#6B6860] cursor-pointer">
                            <input type="checkbox" name="ingat_saya" class="border-[#C8C4BC] text-[#141413] focus:ring-0">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#0D5C63] hover:bg-[#094348] text-white text-xs font-bold uppercase tracking-wider py-3.5 transition-colors mt-2 cursor-pointer">
                        Masuk ke Meja Kendali &rarr;
                    </button>
                </form>
            </div>

            <div class="mt-8 pt-4 border-t border-[#E5E2DC] flex items-center justify-between text-xs">
                <a href="{{ route('publik.utama') }}" class="font-medium text-[#6B6860] hover:text-[#141413] transition-colors">
                    &larr; Layar Monitor Publik
                </a>
                <span class="font-mono-num text-[11px] text-[#8E8A82]">Klinik Medika</span>
            </div>
        </div>

    </div>

    <script>
        function toggleSandi() {
            const input = document.getElementById('password');
            const btn = document.getElementById('btn-sandi');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'TUTUP';
            } else {
                input.type = 'password';
                btn.textContent = 'LIHAT';
            }
        }
    </script>
</body>
</html>
