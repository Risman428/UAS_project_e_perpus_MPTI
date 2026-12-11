<x-layouts.base title="E-Perpus Kampus">
    @php
        $target = auth()->check() ? route(auth()->user()->role->dashboardRoute()) : route('login');
        $cta = auth()->check() ? 'Ke dashboard' : 'Masuk';

        // [judul punggung buku, ikon, warna, tinggi, penjelasan]
        $shelf = [
            ['Cari buku', 'search', 'bg-stamp text-ink', 'h-60', 'Telusuri koleksi berdasarkan judul, penulis, atau kategori, lengkap dengan stoknya.'],
            ['Pinjam', 'book-up', 'bg-brand text-white', 'h-72', 'Ajukan peminjaman dari HP atau laptop, lalu pantau persetujuannya.'],
            ['Karya ilmiah', 'graduation-cap', 'bg-white text-ink', 'h-64', 'Baca karya ilmiah digital tanpa antre dan tanpa stok.'],
            ['Riwayat', 'history', 'bg-rose-300 text-ink', 'h-56', 'Cek jatuh tempo, riwayat pinjaman, dan denda di satu tempat.'],
        ];

        $steps = [
            ['Masuk', 'Gunakan NIM dan password.'],
            ['Pilih buku', 'Buka katalog dan pilih buku yang masih tersedia.'],
            ['Ajukan', 'Tentukan lama pinjam, lalu kirim pengajuan.'],
            ['Ambil', 'Setelah disetujui Admin, bukunya tercatat atas namamu.'],
            ['Kembalikan', 'Serahkan ke petugas sebelum jatuh tempo.'],
        ];
    @endphp

    <style>
        .grid-bg { background-image: linear-gradient(rgb(23 19 43 / .08) 2px, transparent 2px), linear-gradient(90deg, rgb(23 19 43 / .08) 2px, transparent 2px); background-size: 44px 44px; }
        .dot-bg { background-image: radial-gradient(rgb(23 19 43 / .18) 2px, transparent 2px); background-size: 24px 24px; }
        @keyframes float { 50% { translate: 0 -12px; } }
        @media (prefers-reduced-motion: no-preference) { .float { animation: float 4s ease-in-out infinite; } }
        @keyframes marquee { to { transform: translateX(-50%); } }
        @media (prefers-reduced-motion: no-preference) {
            .marquee { animation: marquee 18s linear infinite; }
            .marquee:hover { animation-play-state: paused; }
        }
    </style>

    <header class="flex items-center justify-between border-b-4 border-ink bg-white px-5 py-3">
        <p class="text-lg font-extrabold">E-Perpus Kampus</p>
        <a href="{{ $target }}" class="btn btn-primary">{{ $cta }}</a>
    </header>

    <main>
        <div class="grid-bg">
        <section class="mx-auto grid max-w-7xl items-center gap-14 px-5 py-14 lg:grid-cols-2 lg:py-24">
            <div>
                <p class="mb-5 inline-flex items-center gap-2 rounded-md border-4 border-ink bg-rose-300 px-3 py-1 font-bold shadow-hard">
                    <i data-lucide="library" class="size-5"></i> Perpustakaan digital kampus
                </p>
                <h1 class="text-5xl leading-tight font-extrabold uppercase md:text-7xl">
                    Cek stoknya,
                    <span class="mt-2 inline-block -rotate-2 border-4 border-ink bg-stamp px-3 shadow-hard">baru datang.</span>
                </h1>
                <p class="mt-6 max-w-md text-lg">Katalog dan peminjaman perpustakaan kampus dalam satu tempat.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ $target }}" class="btn btn-primary px-8 py-3 text-lg">{{ $cta }}</a>
                    <a href="#alur" class="btn btn-plain px-8 py-3 text-lg">Lihat caranya</a>
                </div>
            </div>

            {{-- Rak buku: ketuk punggung buku untuk melihat penjelasannya. --}}
            <div x-data="{ active: 0 }" class="relative rounded-lg border-4 border-ink bg-white p-5 shadow-[10px_10px_0_0_var(--color-ink)]">
                <div aria-hidden="true">
                    <div class="float absolute -top-8 -right-2 rotate-12 rounded-full border-4 border-ink bg-stamp p-4 shadow-hard lg:-right-7">
                        <i data-lucide="sparkles" class="size-8"></i>
                    </div>
                    <div class="float absolute -top-7 -left-2 -rotate-12 rounded-lg border-4 border-ink bg-emerald-300 p-3 shadow-hard [animation-delay:-2s] lg:-left-7">
                        <i data-lucide="bookmark" class="size-7"></i>
                    </div>
                </div>
                <div class="flex items-end justify-center gap-2 border-b-8 border-ink px-2 pt-6">
                    @foreach ($shelf as $i => [$title, $icon, $color, $height])
                        <button type="button" @click="active = {{ $i }}" :aria-pressed="active === {{ $i }}"
                                :class="active === {{ $i }} && '-translate-y-5'"
                                class="flex w-16 cursor-pointer flex-col items-center justify-between rounded-t-md border-4 border-b-0 border-ink py-4 font-extrabold transition-transform hover:-translate-y-2 focus-visible:outline-4 focus-visible:outline-brand sm:w-20 {{ $color }} {{ $height }}">
                            <i data-lucide="{{ $icon }}" class="size-6"></i>
                            <span class="rotate-180 [writing-mode:vertical-rl]">{{ $title }}</span>
                        </button>
                    @endforeach
                </div>
                <div class="card mt-5 min-h-32" aria-live="polite">
                    @foreach ($shelf as $i => [$title, $icon, $color, $height, $text])
                        <div x-show="active === {{ $i }}" @if ($i) x-cloak @endif>
                            <h2 class="text-xl font-extrabold">{{ $title }}</h2>
                            <p class="mt-1">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        </div>

        <div class="overflow-hidden border-y-4 border-ink bg-stamp py-3" aria-hidden="true">
            <div class="marquee flex w-max text-xl font-extrabold uppercase">
                @for ($copy = 0; $copy < 2; $copy++)
                    <span class="px-4 whitespace-nowrap">Cari buku ✦ Ajukan online ✦ Baca karya ilmiah ✦ Pantau jatuh tempo ✦ Cari buku ✦ Ajukan online ✦ Baca karya ilmiah ✦ Pantau jatuh tempo ✦</span>
                @endfor
            </div>
        </div>

        <section class="mx-auto max-w-6xl px-5 pt-16">
            <h2 class="mb-8 text-4xl font-extrabold uppercase">Yang bisa kamu lakukan</h2>
            <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['search', 'Katalog pintar', 'Cari lewat judul, penulis, atau kategori.', 'bg-stamp'],
                    ['package-check', 'Stok terlihat', 'Tahu buku tersedia sebelum datang.', 'bg-white'],
                    ['send', 'Ajukan online', 'Kirim pengajuan dan pantau statusnya.', 'bg-rose-300'],
                    ['file-text', 'Baca PDF', 'Karya ilmiah digital bisa dibaca setelah login.', 'bg-emerald-300'],
                    ['bell-ring', 'Info jatuh tempo', 'Tanggal kembali tampil jelas di dashboard.', 'bg-white'],
                    ['smartphone', 'Ramah HP', 'Nyaman dibuka dari ponsel maupun laptop.', 'bg-sky-300'],
                ] as $i => [$icon, $title, $text, $color])
                    <article class="rounded-lg border-4 border-ink p-6 shadow-[6px_6px_0_0_var(--color-ink)] transition-transform hover:-translate-y-2 hover:rotate-1 {{ $color }}">
                        <i data-lucide="{{ $icon }}" class="mb-4 size-10"></i>
                        <h3 class="text-2xl font-extrabold">{{ $title }}</h3>
                        <p class="mt-2">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="alur" x-data="{ step: 0 }" class="mx-auto max-w-4xl px-5 py-16">
            <h2 class="mb-6 text-3xl font-extrabold uppercase">Cara meminjam</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                @foreach ($steps as $i => [$title])
                    <button type="button" @click="step = {{ $i }}" :aria-pressed="step === {{ $i }}"
                            :class="step === {{ $i }} ? 'bg-brand text-white translate-x-1 translate-y-1' : 'bg-white shadow-hard'"
                            class="cursor-pointer rounded-md border-4 border-ink p-3 text-left font-extrabold">
                        <span class="block text-3xl">{{ $i + 1 }}</span>{{ $title }}
                    </button>
                @endforeach
            </div>
            <div class="card mt-6 text-lg" aria-live="polite">
                @foreach ($steps as $i => [$title, $text])
                    <p x-show="step === {{ $i }}" @if ($i) x-cloak @endif>{{ $text }}</p>
                @endforeach
                <button type="button" class="btn btn-plain mt-4" @click="step = (step + 1) % {{ count($steps) }}">Langkah berikutnya</button>
            </div>
        </section>
        <section class="border-y-4 border-ink bg-brand px-5 py-16 text-white">
            <div class="mx-auto max-w-6xl">
                <h2 class="mb-8 text-4xl font-extrabold uppercase">Satu sistem, tiga peran</h2>
                <div class="grid gap-7 md:grid-cols-3">
                    @foreach ([
                        ['graduation-cap', 'Mahasiswa', 'Cari, ajukan, baca, dan pantau pinjaman.'],
                        ['clipboard-check', 'Admin Perpustakaan', 'Kelola koleksi, anggota, pinjaman, dan denda.'],
                        ['chart-column', 'Kepala Perpustakaan', 'Pantau laporan dan aktivitas layanan.'],
                    ] as [$icon, $role, $text])
                        <div class="rounded-lg border-4 border-ink bg-white p-6 text-ink shadow-[6px_6px_0_0_var(--color-ink)]">
                            <span class="mb-4 inline-block -rotate-3 border-4 border-ink bg-stamp p-3"><i data-lucide="{{ $icon }}" class="size-8"></i></span>
                            <h3 class="text-xl font-extrabold">{{ $role }}</h3>
                            <p class="mt-2">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section x-data="{ open: 0 }" class="dot-bg px-5 py-16">
            <div class="mx-auto max-w-3xl">
                <h2 class="mb-8 text-4xl font-extrabold uppercase">Sering ditanyakan</h2>
                @foreach ([
                    ['Bagaimana cara mendapat akun?', 'Akun mahasiswa dibuat oleh Admin Perpustakaan dengan NIM.'],
                    ['Apakah karya ilmiah bisa dipinjam?', 'Tidak. Karya ilmiah dibaca secara digital setelah login.'],
                    ['Lupa password, bagaimana?', 'Hubungi Admin Perpustakaan untuk diganti.'],
                    ['Bisa dibuka dari HP?', 'Bisa, lewat browser. Tidak perlu memasang aplikasi.'],
                ] as $i => [$question, $answer])
                    <div class="mb-4 rounded-lg border-4 border-ink bg-white shadow-hard">
                        <button type="button" @click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="open === {{ $i }}"
                                class="flex w-full cursor-pointer items-center justify-between gap-3 p-4 text-left text-lg font-extrabold">
                            {{ $question }}
                            <span class="text-2xl" x-text="open === {{ $i }} ? '−' : '+'">+</span>
                        </button>
                        <p x-show="open === {{ $i }}" @if ($i) x-cloak @endif class="border-t-4 border-ink bg-stamp p-4">{{ $answer }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="border-t-4 border-ink bg-brand-dark px-5 pt-16 pb-6 text-center text-white">
        <p class="text-4xl font-extrabold uppercase md:text-5xl">Siap cari buku?</p>
        <a href="{{ $target }}" class="btn mt-6 inline-block bg-stamp px-10 py-3 text-lg text-ink">{{ $cta }}</a>
        <div class="mt-12 flex items-end justify-center gap-1 border-b-8 border-ink" aria-hidden="true">
            @foreach (['h-16 bg-rose-300', 'h-24 bg-stamp', 'h-20 bg-white', 'h-28 bg-brand', 'h-14 bg-emerald-300', 'h-24 bg-sky-300', 'h-20 bg-stamp', 'h-28 bg-white', 'h-16 bg-rose-300', 'h-24 bg-brand'] as $book)
                <span class="w-7 rounded-t border-4 border-b-0 border-ink sm:w-12 {{ $book }}"></span>
            @endforeach
        </div>
        <p class="mt-4 text-sm">E-Perpus Kampus, proyek Kelompok 1 STMIK Mardira Indonesia</p>
    </footer>
</x-layouts.base>
