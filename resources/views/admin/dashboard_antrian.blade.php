<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meja Kendali Antrian — Administrator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Instrument Sans', system-ui, sans-serif; background-color: #F5F4F0; color: #141413; }
        .font-mono-num { font-family: 'JetBrains Mono', monospace; font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="min-h-screen pb-24 lg:pb-0 flex flex-col antialiased">

    <!-- HEADER PANEL ADMINISTRATOR -->
    <header class="bg-[#141413] text-[#F5F4F0] px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between shrink-0 border-b border-[#2C2C29]">
        <div class="flex items-center gap-3">
            <span class="w-2.5 h-2.5 bg-[#0D5C63]"></span>
            <span class="font-bold text-sm tracking-tight uppercase">Meja Kendali Antrian</span>
            <span class="hidden sm:inline-block text-[11px] font-mono-num bg-[#232320] text-[#D6D3CD] px-2 py-0.5 border border-[#3A3A36]">
                {{ auth()->user()->name ?? 'Admin Klinik' }} &bull; Loket Utama
            </span>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('publik.utama') }}" target="_blank"
               class="text-xs font-medium text-[#D6D3CD] hover:text-white border border-[#3A3A36] px-2.5 py-1 transition-colors">
                Layar Publik &#8599;
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-xs font-semibold bg-[#991B1B] hover:bg-[#7F1D1D] text-white px-3 py-1 transition-colors cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    @if(session('pesan_sukses'))
        <div class="bg-[#0D5C63] text-white px-4 py-2 text-center text-xs font-medium">
            &#10003; {{ session('pesan_sukses') }}
        </div>
    @endif

    <!-- LAYOUT UTAMA -->
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 max-w-[1440px] w-full mx-auto">

        <!-- SIDEBAR KIRI: Ringkasan & Input Pasien Manual -->
        <aside class="lg:col-span-3 bg-white border-b lg:border-b-0 lg:border-r border-[#D6D3CD] p-4 sm:p-6 space-y-6">

            <!-- Ringkasan Statistik -->
            <div class="grid grid-cols-3 gap-2 text-center">
                <div class="border border-[#D6D3CD] p-2.5 bg-[#F5F4F0]">
                    <span class="block text-[10px] font-mono-num uppercase text-[#6B6860]">Total</span>
                    <span class="font-mono-num text-xl font-bold text-[#141413] mt-0.5 block">{{ $daftarAntrian->count() }}</span>
                </div>
                <div class="border border-[#FCD34D] p-2.5 bg-[#FEF3C7]">
                    <span class="block text-[10px] font-mono-num uppercase text-[#92400E]">Menunggu</span>
                    <span class="font-mono-num text-xl font-bold text-[#92400E] mt-0.5 block">{{ $daftarAntrian->where('status', 'menunggu')->count() }}</span>
                </div>
                <div class="border border-[#D6D3CD] p-2.5 bg-[#EFECE6]">
                    <span class="block text-[10px] font-mono-num uppercase text-[#6B6860]">Selesai</span>
                    <span class="font-mono-num text-xl font-bold text-[#141413] mt-0.5 block">{{ $daftarAntrian->where('status', 'selesai')->count() }}</span>
                </div>
            </div>

            <!-- Form Registrasi Manual -->
            <div>
                <div class="border-b border-[#E5E2DC] pb-2.5 mb-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#141413]">Input Antrian Manual</h2>
                    <p class="text-[11px] text-[#6B6860] mt-0.5">Pendaftaran langsung dari meja loket</p>
                </div>

                <form action="{{ route('panel.antrian.tambah') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#6B6860] mb-1">Nama Pasien</label>
                        <input type="text" name="nama_pasien" required placeholder="Masukkan nama pasien"
                            class="w-full border border-[#C8C4BC] bg-white px-3 py-2 text-sm text-[#141413] focus:outline-none focus:border-[#141413]">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#6B6860] mb-1">Unit Poli</label>
                        <select name="jenis_poli" class="w-full border border-[#C8C4BC] bg-white px-3 py-2 text-sm text-[#141413] focus:outline-none focus:border-[#141413]">
                            <option value="Poli Umum">Poli Umum</option>
                            <option value="Poli Gigi">Poli Gigi</option>
                            <option value="Poli Anak">Poli Anak</option>
                            <option value="Farmasi / Obat">Farmasi / Obat</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-[#141413] hover:bg-[#2C2C29] text-white text-xs font-bold uppercase tracking-wider py-2.5 transition-colors cursor-pointer">
                        + Tambah Antrian
                    </button>
                </form>
            </div>

        </aside>

        <!-- WORKSPACE KANAN: Kontrol Panggilan & Tabel Antrian -->
        <main class="lg:col-span-9 p-4 sm:p-6 lg:p-8 space-y-6">

            <!-- PANEL KONTROL PANGGILAN AKTIF -->
            <div class="bg-white border border-[#D6D3CD] p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6">

                <div class="flex items-start sm:items-center gap-5">
                    <div class="{{ $antrianAktif ? 'bg-[#0D5C63]' : 'bg-[#141413]' }} text-white px-5 py-4 min-w-[140px] text-center">
                        <span class="block text-[10px] font-mono-num uppercase tracking-widest text-[#D6D3CD]">
                            {{ $antrianAktif ? 'Dipanggil' : 'Standby' }}
                        </span>
                        <span class="font-mono-num text-4xl font-extrabold tracking-tight block mt-1">
                            {{ $antrianAktif ? $antrianAktif->kode_antrian : '---' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-[11px] font-mono-num font-bold uppercase tracking-wider text-[#8E8A82]">Pasien Saat Ini</span>
                        <h3 class="text-lg font-bold text-[#141413] mt-0.5">
                            {{ $antrianAktif ? $antrianAktif->nama_pasien : 'Belum ada nomor yang dipanggil' }}
                        </h3>
                        <div class="flex flex-wrap items-center gap-2 mt-1.5">
                            <span class="text-xs text-[#6B6860]">
                                {{ $antrianAktif ? ($antrianAktif->jenis_poli ?? 'Poli Umum') : 'Tekan tombol Panggil Antrian untuk memulai' }}
                            </span>
                            @if($antrianAktif)
                                <form action="{{ route('panel.antrian.lewati', $antrianAktif->id) }}" method="POST" class="inline ml-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-[11px] font-mono-num font-bold uppercase text-[#92400E] bg-[#FEF3C7] hover:bg-[#FDE68A] border border-[#FCD34D] px-2 py-0.5 cursor-pointer">
                                        Lewati (Skip)
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- TOMBOL KONTROL DESKTOP -->
                <div class="hidden lg:flex items-center gap-2.5 shrink-0">
                    <form action="{{ route('panel.antrian.sebelumnya') }}" method="POST">
                        @csrf
                        <button type="submit" class="border border-[#C8C4BC] bg-white hover:bg-[#F5F4F0] text-[#141413] text-xs font-bold uppercase tracking-wider px-4 py-3.5 transition-colors cursor-pointer">
                            &larr; Prev
                        </button>
                    </form>

                    @if($antrianAktif)
                        <form action="{{ route('panel.antrian.selesai', $antrianAktif->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-[#0D5C63] hover:bg-[#094348] text-white text-xs font-bold uppercase tracking-wider px-6 py-3.5 transition-colors cursor-pointer">
                                &#10003; Selesai Pelayanan
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('panel.antrian.selanjutnya') }}" method="POST">
                        @csrf
                        <button type="submit" class="{{ $antrianAktif ? 'bg-[#141413] hover:bg-[#2C2C29] text-white' : 'bg-[#0D5C63] hover:bg-[#094348] text-white' }} text-xs font-bold uppercase tracking-wider px-6 py-3.5 transition-colors cursor-pointer">
                            {{ $antrianAktif ? 'Lanjutkan Next' : 'Panggil Antrian' }} &rarr;
                        </button>
                    </form>
                </div>

            </div>

            <!-- DAFTAR ANTRIAN -->
            <div class="bg-white border border-[#D6D3CD]">
                <div class="px-5 py-3.5 border-b border-[#D6D3CD] flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#141413]">Daftar Antrian Hari Ini</h2>
                    <span class="text-xs font-mono-num text-[#6B6860]">{{ now()->format('d/m/Y') }}</span>
                </div>

                <!-- 1. TABEL KHUSUS DESKTOP -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead class="bg-[#F5F4F0] border-b border-[#D6D3CD] text-[11px] font-mono-num uppercase text-[#6B6860]">
                            <tr>
                                <th class="py-3 px-5 w-20 font-semibold">Urut</th>
                                <th class="py-3 px-5 w-28 font-semibold">Kode</th>
                                <th class="py-3 px-5 font-semibold">Nama Pasien</th>
                                <th class="py-3 px-5 font-semibold">Poli</th>
                                <th class="py-3 px-5 font-semibold">Status</th>
                                <th class="py-3 px-5 font-semibold">Waktu Panggil</th>
                                <th class="py-3 px-5 text-right font-semibold">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E2DC]">
                            @forelse($daftarAntrian as $item)
                                <tr class="{{ $item->status === 'dipanggil' ? 'bg-[#E6F2F2] font-semibold' : 'hover:bg-[#FAF9F6]' }}">
                                    <td class="py-3 px-5 font-mono-num text-xs text-[#6B6860]">#{{ $item->nomor_urut }}</td>
                                    <td class="py-3 px-5 font-mono-num font-bold text-[#141413]">{{ $item->kode_antrian }}</td>
                                    <td class="py-3 px-5 text-[#141413]">{{ $item->nama_pasien }}</td>
                                    <td class="py-3 px-5 text-xs text-[#6B6860]">{{ $item->jenis_poli ?? 'Poli Umum' }}</td>
                                    <td class="py-3 px-5">
                                        @if($item->status === 'dipanggil')
                                            <span class="font-mono-num text-[11px] font-bold uppercase px-2 py-0.5 bg-[#0D5C63] text-white">DIPANGGIL</span>
                                        @elseif($item->status === 'menunggu')
                                            <span class="font-mono-num text-[11px] font-semibold uppercase px-2 py-0.5 bg-[#FEF3C7] text-[#92400E] border border-[#FCD34D]">MENUNGGU</span>
                                        @elseif($item->status === 'dilewati')
                                            <span class="font-mono-num text-[11px] font-semibold uppercase px-2 py-0.5 bg-[#FEE2E2] text-[#991B1B]">DILEWATI</span>
                                        @else
                                            <span class="font-mono-num text-[11px] uppercase px-2 py-0.5 bg-[#EFECE6] text-[#6B6860]">SELESAI</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-5 font-mono-num text-xs text-[#6B6860]">
                                        {{ $item->waktu_dipanggil ? \Carbon\Carbon::parse($item->waktu_dipanggil)->format('H:i:s') : '--:--' }}
                                    </td>
                                    <td class="py-3 px-5 text-right">
                                        <form action="{{ route('panel.antrian.hapus', $item->id) }}" method="POST" data-confirm-delete data-antrian-code="{{ $item->kode_antrian }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-mono-num font-semibold text-[#991B1B] hover:underline cursor-pointer">HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-xs font-mono-num text-[#8E8A82]">BELUM ADA DATA ANTRIAN HARI INI</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 2. LIST KARTU KHUSUS MOBILE -->
                <div class="lg:hidden divide-y divide-[#E5E2DC]">
                    @forelse($daftarAntrian as $item)
                        <div class="p-4 flex items-center justify-between {{ $item->status === 'dipanggil' ? 'bg-[#E6F2F2] border-l-4 border-l-[#0D5C63]' : '' }}">
                            <div class="flex items-center gap-3">
                                <span class="font-mono-num text-base font-extrabold text-[#141413]">{{ $item->kode_antrian }}</span>
                                <div>
                                    <p class="text-sm font-semibold text-[#141413]">{{ $item->nama_pasien }}</p>
                                    <span class="text-[11px] text-[#6B6860]">{{ $item->jenis_poli ?? 'Poli Umum' }} &bull; {{ strtoupper($item->status) }}</span>
                                </div>
                            </div>
                            <form action="{{ route('panel.antrian.hapus', $item->id) }}" method="POST" data-confirm-delete data-antrian-code="{{ $item->kode_antrian }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-mono-num text-[#991B1B] border border-[#FECACA] px-2.5 py-1 cursor-pointer">HAPUS</button>
                            </form>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs font-mono-num text-[#8E8A82]">BELUM ADA DATA ANTRIAN HARI INI</div>
                    @endforelse
                </div>

            </div>

        </main>

    </div>

    <!-- DOCK CONTROLLER KHUSUS MOBILE OPERATOR -->
    <div class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t-2 border-[#141413] p-3 grid grid-cols-2 gap-2.5 z-30">
        <form action="{{ route('panel.antrian.sebelumnya') }}" method="POST">
            @csrf
            <button type="submit" class="w-full border border-[#C8C4BC] bg-[#F5F4F0] text-[#141413] font-bold text-xs uppercase py-3.5 cursor-pointer">
                &larr; Prev
            </button>
        </form>

        @if($antrianAktif)
            <form action="{{ route('panel.antrian.selesai', $antrianAktif->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="w-full bg-[#0D5C63] text-white font-bold text-xs uppercase py-3.5 cursor-pointer">
                    &#10003; Selesai
                </button>
            </form>
        @else
            <form action="{{ route('panel.antrian.selanjutnya') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-[#0D5C63] text-white font-bold text-xs uppercase py-3.5 cursor-pointer">
                    Next (Panggil) &rarr;
                </button>
            </form>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();

                const antrianCode = form.dataset.antrianCode;
                Swal.fire({
                    title: 'Hapus antrian?',
                    text: `Antrian ${antrianCode} akan dihapus.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#991B1B',
                    cancelButtonColor: '#6B6860',
                }).then((result) => {
                    if (result.isConfirmed) {
                        HTMLFormElement.prototype.submit.call(form);
                    }
                });
            });
        });
    </script>
</body>
</html>
