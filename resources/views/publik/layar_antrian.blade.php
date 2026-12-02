<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Monitor Antrian — Klinik Medika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Instrument Sans', system-ui, sans-serif; background-color: #F5F4F0; color: #141413; }
        .font-mono-num { font-family: 'JetBrains Mono', monospace; font-variant-numeric: tabular-nums; }
        .scroll-clean::-webkit-scrollbar { width: 5px; }
        .scroll-clean::-webkit-scrollbar-track { background: #F5F4F0; }
        .scroll-clean::-webkit-scrollbar-thumb { background: #C8C4BC; }
    </style>
</head>
<body class="min-h-screen lg:h-screen lg:overflow-hidden flex flex-col antialiased selection:bg-[#0D5C63] selection:text-white">

    <!-- TOP BAR: Clinical Signage Header -->
    <header class="bg-white border-b border-[#D6D3CD] px-4 sm:px-6 lg:px-8 h-14 lg:h-16 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-[#0D5C63] text-white flex items-center justify-center font-mono-num font-bold text-sm">
                +
            </div>
            <div class="flex items-baseline gap-2.5">
                <span class="font-bold tracking-tight text-sm sm:text-base text-[#141413] uppercase">Klinik Medika</span>
                <span class="hidden md:inline-block text-xs text-[#6B6860] font-medium">/ Papan Informasi Antrian</span>
            </div>
        </div>

        <div class="flex items-center gap-2.5 sm:gap-3">
            <div class="flex items-center gap-2 bg-[#F5F4F0] border border-[#D6D3CD] px-2.5 py-1 text-xs font-mono-num font-semibold text-[#141413]">
                <span class="w-1.5 h-1.5 bg-[#0D5C63]"></span>
                <span id="jam-server">{{ now()->format('H:i:s') }}</span>
            </div>
            <a href="{{ route('panel.dashboard') }}"
               class="text-xs font-semibold text-[#141413] bg-white hover:bg-[#F5F4F0] border border-[#141413] px-3 py-1.5 transition-colors">
                Panel Admin &rarr;
            </a>
        </div>
    </header>

    <!-- MAIN WORKSPACE -->
    <main class="flex-1 grid grid-cols-1 lg:grid-cols-12 lg:divide-x lg:divide-[#D6D3CD] lg:overflow-hidden">

        <!-- KOLOM KIRI: Papan Panggilan & Form Kiosk -->
        <section class="lg:col-span-5 flex flex-col justify-between bg-white p-4 sm:p-6 lg:p-8 border-b lg:border-b-0 border-[#D6D3CD] gap-5">

            <!-- Papan Nomor Panggilan Aktif (Matte Architectural Signage) -->
            <div id="kartu-panggilan" class="bg-[#141413] text-[#F5F4F0] border border-[#141413] p-5 sm:p-7 lg:p-8 flex flex-col justify-between flex-1 transition-colors duration-200">
                <div class="flex items-center justify-between border-b border-[#2C2C29] pb-3.5">
                    <span class="text-[11px] font-mono-num uppercase tracking-widest text-[#A39F96]">
                        Panggilan Aktif
                    </span>
                    <span id="teks-info-loket" class="text-[11px] font-mono-num font-bold uppercase px-2.5 py-0.5 bg-[#0D5C63] text-white">
                        {{ $antrianSekarang ? 'LOKET UTAMA' : 'STANDBY' }}
                    </span>
                </div>

                <div class="my-5 sm:my-7 lg:my-auto py-2">
                    <div id="teks-kode-antrian" class="font-mono-num text-6xl sm:text-7xl lg:text-8xl font-extrabold tracking-tighter text-white leading-none">
                        {{ $antrianSekarang ? $antrianSekarang->kode_antrian : '---' }}
                    </div>

                    <div class="mt-5 pt-4 border-t border-[#2C2C29] flex items-end justify-between gap-3">
                        <div class="min-w-0">
                            <span class="block text-[10px] font-mono-num uppercase tracking-wider text-[#A39F96]">Nama Pasien</span>
                            <p id="teks-nama-pasien" class="text-lg sm:text-xl font-semibold text-white truncate mt-0.5">
                                {{ $antrianSekarang ? $antrianSekarang->nama_pasien : 'Belum ada panggilan aktif' }}
                            </p>
                        </div>
                        <span id="teks-poli-aktif" class="text-xs font-mono-num font-medium text-[#E5E2DC] border border-[#3A3A36] px-2.5 py-1 shrink-0">
                            {{ $antrianSekarang ? ($antrianSekarang->jenis_poli ?? 'Poli Umum') : '-' }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-3.5 border-t border-[#2C2C29] text-xs">
                    <div>
                        <span class="text-[#A39F96] block text-[11px]">Sisa Menunggu</span>
                        <span id="angka-menunggu" class="font-mono-num text-xl font-bold text-white mt-0.5 block">
                            {{ $jumlahMenunggu ?? 0 }} <span class="text-[11px] font-normal text-[#A39F96]">pasien</span>
                        </span>
                    </div>
                    <div class="text-right flex flex-col justify-end">
                        <span class="text-[#A39F96] block text-[11px]">Pembaruan</span>
                        <span class="font-mono-num text-[#6EE7B7] font-semibold text-[11px] mt-0.5">Otomatis / 2 dtk</span>
                    </div>
                </div>
            </div>

            <!-- Form Ambil Tiket Mandiri -->
            <div class="bg-[#F5F4F0] border border-[#D6D3CD] p-4 sm:p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#141413]">Ambil Tiket Antrian</h2>
                        <p class="text-[11px] text-[#6B6860] mt-0.5">Isi nama lengkap dan pilih unit poli tujuan</p>
                    </div>
                    <span class="hidden sm:inline-block text-[10px] font-mono-num uppercase font-bold text-[#0D5C63] border border-[#0D5C63] px-2 py-0.5">
                        Mandiri
                    </span>
                </div>

                <form id="form-ambil-tiket" class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                    <input type="text" id="input_nama_pasien" placeholder="Nama lengkap pasien..." required
                        class="sm:col-span-5 border border-[#C8C4BC] bg-white px-3 py-2.5 text-sm text-[#141413] placeholder:text-[#8E8A82] focus:outline-none focus:border-[#141413]">
                    
                    <select id="input_jenis_poli" class="sm:col-span-4 border border-[#C8C4BC] bg-white px-3 py-2.5 text-sm text-[#141413] focus:outline-none focus:border-[#141413]">
                        <option value="Poli Umum">Poli Umum</option>
                        <option value="Poli Gigi">Poli Gigi</option>
                        <option value="Poli Anak">Poli Anak</option>
                        <option value="Farmasi / Obat">Farmasi / Obat</option>
                    </select>

                    <button type="submit" id="btn-ambil-tiket"
                        class="sm:col-span-3 bg-[#0D5C63] hover:bg-[#094348] active:bg-[#073337] text-white font-bold text-xs uppercase tracking-wider py-3 sm:py-2.5 px-4 transition-colors cursor-pointer">
                        + Ambil Tiket
                    </button>
                </form>
            </div>

        </section>

        <!-- KOLOM KANAN: Daftar Antrian (Tabel di Desktop, List Kartu di Mobile) -->
        <section class="lg:col-span-7 flex flex-col bg-[#F5F4F0] lg:overflow-hidden">
            
            <div class="px-4 sm:px-6 lg:px-8 py-4 bg-white border-b border-[#D6D3CD] flex items-center justify-between shrink-0">
                <div>
                    <h2 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-[#141413]">Daftar Urutan Antrian</h2>
                    <p class="text-[11px] sm:text-xs text-[#6B6860]">Status diperbarui langsung tanpa muat ulang halaman</p>
                </div>
                <span class="text-xs font-mono-num font-semibold text-[#141413] bg-[#F5F4F0] border border-[#D6D3CD] px-2.5 py-1">
                    {{ now()->format('d/m/Y') }}
                </span>
            </div>

            <!-- 1. TAMPILAN DESKTOP: Tabel Presisi -->
            <div class="hidden lg:block flex-1 overflow-y-auto bg-white scroll-clean">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-[#F5F4F0] border-b border-[#D6D3CD] text-[11px] font-mono-num uppercase text-[#6B6860] sticky top-0 z-10">
                        <tr>
                            <th class="py-3 px-6 w-28 font-semibold">Kode</th>
                            <th class="py-3 px-6 font-semibold">Nama Pasien</th>
                            <th class="py-3 px-6 w-40 font-semibold">Poli</th>
                            <th class="py-3 px-6 w-36 font-semibold">Status</th>
                            <th class="py-3 px-6 w-28 text-right font-semibold">Pukul</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-antrian-desktop" class="divide-y divide-[#E5E2DC]">
                        @forelse($daftarAntrian as $item)
                            <tr class="{{ $item->status === 'dipanggil' ? 'bg-[#E6F2F2] font-semibold' : 'hover:bg-[#FAF9F6]' }}">
                                <td class="py-3.5 px-6 font-mono-num font-bold text-[#141413]">{{ $item->kode_antrian }}</td>
                                <td class="py-3.5 px-6 text-[#141413]">{{ $item->nama_pasien }}</td>
                                <td class="py-3.5 px-6 text-xs text-[#6B6860]">{{ $item->jenis_poli ?? 'Poli Umum' }}</td>
                                <td class="py-3.5 px-6">
                                    @if($item->status === 'dipanggil')
                                        <span class="inline-block font-mono-num text-[11px] font-bold uppercase px-2 py-0.5 bg-[#0D5C63] text-white">DIPANGGIL</span>
                                    @elseif($item->status === 'menunggu')
                                        <span class="inline-block font-mono-num text-[11px] font-semibold uppercase px-2 py-0.5 bg-[#FEF3C7] text-[#92400E] border border-[#FCD34D]">MENUNGGU</span>
                                    @elseif($item->status === 'selesai')
                                        <span class="inline-block font-mono-num text-[11px] uppercase px-2 py-0.5 bg-[#EFECE6] text-[#6B6860]">SELESAI</span>
                                    @else
                                        <span class="inline-block font-mono-num text-[11px] font-semibold uppercase px-2 py-0.5 bg-[#FEE2E2] text-[#991B1B]">DILEWATI</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-6 text-right font-mono-num text-xs text-[#6B6860]">
                                    {{ $item->waktu_dipanggil ? \Carbon\Carbon::parse($item->waktu_dipanggil)->format('H:i') : '--:--' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16 text-center text-[#8E8A82] text-xs font-mono-num">BELUM ADA DATA ANTRIAN HARI INI</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- 2. TAMPILAN MOBILE: Kartu Daftar Antrian -->
            <div id="list-antrian-mobile" class="lg:hidden p-4 space-y-2">
                @forelse($daftarAntrian as $item)
                    <div class="border {{ $item->status === 'dipanggil' ? 'border-l-4 border-l-[#0D5C63] border-[#D6D3CD] bg-[#E6F2F2]' : 'border-[#D6D3CD] bg-white' }} p-3.5 flex items-center justify-between">
                        <div class="flex items-center gap-3.5">
                            <span class="font-mono-num text-lg font-extrabold text-[#141413]">{{ $item->kode_antrian }}</span>
                            <div>
                                <p class="text-sm font-semibold text-[#141413] leading-tight">{{ $item->nama_pasien }}</p>
                                <span class="text-[11px] text-[#6B6860]">{{ $item->jenis_poli ?? 'Poli Umum' }}</span>
                            </div>
                        </div>
                        <div>
                            @if($item->status === 'dipanggil')
                                <span class="inline-block font-mono-num text-[10px] font-bold uppercase px-2 py-0.5 bg-[#0D5C63] text-white">DIPANGGIL</span>
                            @elseif($item->status === 'menunggu')
                                <span class="inline-block font-mono-num text-[10px] font-semibold uppercase px-2 py-0.5 bg-[#FEF3C7] text-[#92400E] border border-[#FCD34D]">MENUNGGU</span>
                            @elseif($item->status === 'selesai')
                                <span class="inline-block font-mono-num text-[10px] uppercase px-2 py-0.5 bg-[#EFECE6] text-[#6B6860]">SELESAI</span>
                            @else
                                <span class="inline-block font-mono-num text-[10px] font-semibold uppercase px-2 py-0.5 bg-[#FEE2E2] text-[#991B1B]">DILEWATI</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-[#8E8A82] text-xs font-mono-num">BELUM ADA DATA ANTRIAN HARI INI</div>
                @endforelse
            </div>

        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let kodeTerakhirDipanggil = null;

        function labelStatus(status, isMobile = false) {
            const size = isMobile ? 'text-[10px]' : 'text-[11px]';
            const peta = {
                'dipanggil': `<span class="inline-block font-mono-num ${size} font-bold uppercase px-2 py-0.5 bg-[#0D5C63] text-white">DIPANGGIL</span>`,
                'menunggu': `<span class="inline-block font-mono-num ${size} font-semibold uppercase px-2 py-0.5 bg-[#FEF3C7] text-[#92400E] border border-[#FCD34D]">MENUNGGU</span>`,
                'selesai': `<span class="inline-block font-mono-num ${size} uppercase px-2 py-0.5 bg-[#EFECE6] text-[#6B6860]">SELESAI</span>`,
                'dilewati': `<span class="inline-block font-mono-num ${size} font-semibold uppercase px-2 py-0.5 bg-[#FEE2E2] text-[#991B1B]">DILEWATI</span>`
            };
            return peta[status] || status;
        }

        async function muatDataAntrian() {
            try {
                const respon = await fetch("{{ route('publik.data') }}", {
                    headers: { 'Accept': 'application/json' }
                });
                if (!respon.ok) return;

                const data = await respon.json();

                document.getElementById('jam-server').textContent = data.jam_server;
                document.getElementById('angka-menunggu').innerHTML = `${data.jumlah_menunggu} <span class="text-[11px] font-normal text-[#A39F96]">pasien</span>`;

                const elKode = document.getElementById('teks-kode-antrian');
                const elPasien = document.getElementById('teks-nama-pasien');
                const elPoli = document.getElementById('teks-poli-aktif');
                const elLoket = document.getElementById('teks-info-loket');
                const elKartu = document.getElementById('kartu-panggilan');

                if (data.antrian_sekarang) {
                    elKode.textContent = data.antrian_sekarang.kode_antrian;
                    elPasien.textContent = data.antrian_sekarang.nama_pasien || 'Pasien Umum';
                    elPoli.textContent = data.antrian_sekarang.jenis_poli || 'Poli Umum';
                    elLoket.textContent = 'LOKET UTAMA';

                    if (kodeTerakhirDipanggil !== data.antrian_sekarang.kode_antrian) {
                        kodeTerakhirDipanggil = data.antrian_sekarang.kode_antrian;
                        elKartu.classList.remove('bg-[#141413]');
                        elKartu.classList.add('bg-[#0D5C63]');
                        setTimeout(() => {
                            elKartu.classList.remove('bg-[#0D5C63]');
                            elKartu.classList.add('bg-[#141413]');
                        }, 1000);
                    }
                } else {
                    elKode.textContent = '---';
                    elPasien.textContent = 'Belum ada panggilan aktif';
                    elPoli.textContent = '-';
                    elLoket.textContent = 'STANDBY';
                    kodeTerakhirDipanggil = null;
                }

                const tabelDesktop = document.getElementById('tabel-antrian-desktop');
                const listMobile = document.getElementById('list-antrian-mobile');

                if (data.daftar_antrian.length === 0) {
                    const kosongHtml = `<div class="py-16 text-center text-[#8E8A82] text-xs font-mono-num">BELUM ADA DATA ANTRIAN HARI INI</div>`;
                    tabelDesktop.innerHTML = `<tr><td colspan="5">${kosongHtml}</td></tr>`;
                    listMobile.innerHTML = kosongHtml;
                    return;
                }

                tabelDesktop.innerHTML = data.daftar_antrian.map(item => {
                    const barisAktif = item.status === 'dipanggil' ? 'bg-[#E6F2F2] font-semibold' : 'hover:bg-[#FAF9F6]';
                    const jamPanggil = item.waktu_dipanggil
                        ? new Date(item.waktu_dipanggil).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                        : '--:--';

                    return `
                        <tr class="${barisAktif}">
                            <td class="py-3.5 px-6 font-mono-num font-bold text-[#141413]">${item.kode_antrian}</td>
                            <td class="py-3.5 px-6 text-[#141413]">${item.nama_pasien}</td>
                            <td class="py-3.5 px-6 text-xs text-[#6B6860]">${item.jenis_poli || 'Poli Umum'}</td>
                            <td class="py-3.5 px-6">${labelStatus(item.status, false)}</td>
                            <td class="py-3.5 px-6 text-right font-mono-num text-xs text-[#6B6860]">${jamPanggil}</td>
                        </tr>
                    `;
                }).join('');

                listMobile.innerHTML = data.daftar_antrian.map(item => {
                    const borderAktif = item.status === 'dipanggil'
                        ? 'border-l-4 border-l-[#0D5C63] border-[#D6D3CD] bg-[#E6F2F2]'
                        : 'border-[#D6D3CD] bg-white';

                    return `
                        <div class="border ${borderAktif} p-3.5 flex items-center justify-between">
                            <div class="flex items-center gap-3.5">
                                <span class="font-mono-num text-lg font-extrabold text-[#141413]">${item.kode_antrian}</span>
                                <div>
                                    <p class="text-sm font-semibold text-[#141413] leading-tight">${item.nama_pasien}</p>
                                    <span class="text-[11px] text-[#6B6860]">${item.jenis_poli || 'Poli Umum'}</span>
                                </div>
                            </div>
                            <div>${labelStatus(item.status, true)}</div>
                        </div>
                    `;
                }).join('');

            } catch (err) {
                console.error('Gagal mengambil data realtime:', err);
            }
        }

        async function kirimAntrianBaru(nama, poli) {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch("{{ route('publik.ambil') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ nama_pasien: nama, jenis_poli: poli })
            });

            const hasil = await res.json();
            if (!res.ok) throw new Error(hasil.pesan || hasil.message || 'Gagal mengambil nomor antrian');
            muatDataAntrian();
            return hasil;
        }

        function tampilkanErrorAntrian(kesalahan) {
            const pesan = kesalahan.message || 'Terjadi kesalahan saat mengambil tiket.';
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Gagal Mengambil Nomor',
                    text: pesan,
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#991B1B'
                });
            } else {
                alert('Gagal Mengambil Nomor: ' + pesan);
            }
        }

        function tampilkanNomorAntrian(hasil) {
            const kode = hasil.data?.kode_antrian || 'Berhasil';
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Nomor Berhasil Diambil',
                    html: `Nomor antrian Anda: <b class="font-mono text-xl text-[#0D5C63]">${kode}</b>.<br><span class="text-sm text-slate-500">Silakan menunggu panggilan petugas loket.</span>`,
                    icon: 'success',
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#0D5C63'
                });
            } else {
                alert(`Nomor Berhasil Diambil!\nNomor antrian Anda: ${kode}.`);
            }
        }

        document.getElementById('form-ambil-tiket').addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('btn-ambil-tiket');
            const namaEl = document.getElementById('input_nama_pasien');
            const poliEl = document.getElementById('input_jenis_poli');

            const teksAsli = btn.innerHTML;
            btn.disabled = true;
            btn.textContent = 'Memproses...';

            try {
                const hasil = await kirimAntrianBaru(namaEl.value, poliEl.value);
                namaEl.value = '';
                tampilkanNomorAntrian(hasil);
            } catch (kesalahan) {
                tampilkanErrorAntrian(kesalahan);
            } finally {
                btn.disabled = false;
                btn.innerHTML = teksAsli;
            }
        });

        muatDataAntrian();
        setInterval(muatDataAntrian, 2000);
    </script>
</body>
</html>
