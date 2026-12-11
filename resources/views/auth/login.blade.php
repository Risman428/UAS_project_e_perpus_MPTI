<x-layouts.base title="Login | E-Perpus">
    <style>
        .grid-bg { background-image: linear-gradient(rgb(255 255 255 / .08) 2px, transparent 2px), linear-gradient(90deg, rgb(255 255 255 / .08) 2px, transparent 2px); background-size: 44px 44px; }
        .dot-bg { background-image: radial-gradient(rgb(23 19 43 / .18) 2px, transparent 2px); background-size: 24px 24px; }
        @keyframes float { 50% { translate: 0 -10px; } }
        @keyframes slide { to { transform: translateX(-50%); } }
        @media (prefers-reduced-motion: no-preference) {
            .float { animation: float 4s ease-in-out infinite; }
            .slide { animation: slide 20s linear infinite; }
        }
    </style>

    <main class="grid min-h-screen lg:grid-cols-2">
        {{-- Panel kiri --}}
        <section class="grid-bg flex min-w-0 flex-col justify-between gap-8 border-b-4 border-ink bg-brand-dark text-white lg:border-r-4 lg:border-b-0">
            <div class="flex items-center justify-between gap-3 p-6 lg:px-12 lg:pt-10">
                <a href="{{ route('home') }}" class="btn btn-plain flex items-center gap-2">
                    <i data-lucide="arrow-left" class="size-5"></i> Beranda
                </a>
                <p class="font-extrabold">E-Perpus Kampus</p>
            </div>

            <div class="px-6 lg:px-12">
                <h1 class="text-5xl leading-tight font-extrabold uppercase xl:text-7xl">
                    Selamat
                    <span class="mt-2 block w-fit -rotate-2 border-4 border-ink bg-stamp px-3 text-ink shadow-hard">datang.</span>
                </h1>
                <p class="mt-6 max-w-md text-lg">Rak bukumu sudah menunggu. Masuk untuk mulai menjelajah.</p>
                <ul class="mt-5 flex flex-wrap gap-3">
                    @foreach ([['search', 'Cari buku', 'bg-white'], ['book-up', 'Ajukan pinjam', 'bg-rose-300'], ['graduation-cap', 'Karya ilmiah', 'bg-stamp']] as [$icon, $text, $color])
                        <li class="flex items-center gap-2 rounded-md border-4 border-ink px-3 py-1 font-bold text-ink shadow-hard {{ $color }}">
                            <i data-lucide="{{ $icon }}" class="size-5"></i> {{ $text }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="hidden lg:block" aria-hidden="true">
                <div class="flex items-end gap-1 border-b-8 border-ink px-12">
                    @foreach (['h-40 w-12 bg-rose-300', 'h-52 w-16 bg-stamp', 'h-44 w-10 bg-white', 'h-56 w-14 bg-brand', 'h-36 w-12 bg-emerald-300', 'h-48 w-16 bg-white', 'h-40 w-10 bg-stamp', 'h-52 w-12 bg-rose-300 rotate-6 origin-bottom-left ml-1'] as $book)
                        <div class="flex shrink flex-col justify-between rounded-t border-4 border-b-0 border-ink py-4 transition-transform hover:-translate-y-4 {{ $book }}">
                            <span class="block h-2 border-y-2 border-ink"></span>
                            <span class="block h-2 border-y-2 border-ink"></span>
                        </div>
                    @endforeach
                </div>
                <div class="overflow-hidden bg-stamp py-3 text-ink">
                    <div class="slide flex w-max font-extrabold uppercase">
                        @for ($copy = 0; $copy < 2; $copy++)
                            <span class="px-4 whitespace-nowrap">Cari ✦ Pinjam ✦ Baca ✦ Kembalikan ✦ Cari ✦ Pinjam ✦ Baca ✦ Kembalikan ✦ Cari ✦ Pinjam ✦ Baca ✦ Kembalikan ✦</span>
                        @endfor
                    </div>
                </div>
            </div>
        </section>

        {{-- Panel kanan --}}
        <section class="dot-bg flex items-center justify-center p-6 py-14">
            <div class="relative w-full max-w-md">
                <div aria-hidden="true">
                    <div class="float absolute -top-9 -right-2 z-10 rotate-12 rounded-full border-4 border-ink bg-stamp p-4 shadow-hard sm:-right-7">
                        <i data-lucide="book-open" class="size-8"></i>
                    </div>
                    <div class="float absolute -bottom-6 -left-2 z-10 -rotate-12 rounded-lg border-4 border-ink bg-rose-300 p-3 shadow-hard [animation-delay:-2s] sm:-left-8">
                        <i data-lucide="bookmark" class="size-7"></i>
                    </div>
                    <div class="absolute inset-0 rotate-3 rounded-lg border-4 border-ink bg-brand"></div>
                </div>

                <form method="POST" action="{{ route('login') }}" class="relative overflow-hidden rounded-lg border-4 border-ink bg-white shadow-[8px_8px_0_0_var(--color-ink)]">
                    @csrf
                    <div class="border-b-4 border-ink bg-stamp px-7 py-5">
                        <h2 class="text-3xl font-extrabold uppercase">Masuk</h2>
                        <p class="text-sm font-bold">Pakai akun perpustakaanmu</p>
                    </div>

                    <div class="space-y-5 p-7">
                        @error('username')
                            <p role="alert" class="rounded-md border-2 border-ink bg-red-100 p-3 text-sm">{{ $message }}</p>
                        @enderror

                        <div>
                            <label for="username" class="block font-bold">NIM atau username</label>
                            <input id="username" name="username" value="{{ old('username') }}" placeholder="Contoh: NIM kamu" class="input mt-1 py-3" required autofocus autocomplete="username">
                        </div>
                        <x-ui.input label="Password" name="password" type="password" placeholder="Ketik password" required autocomplete="current-password" />
                        <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="size-4 accent-brand"> Ingat saya</label>
                        <button class="btn btn-primary flex w-full items-center justify-center gap-2 py-3 text-lg">
                            Masuk <i data-lucide="arrow-right" class="size-5"></i>
                        </button>
                        <p class="border-t-2 border-dashed border-ink/40 pt-4 text-center text-sm">Lupa password? Hubungi Admin Perpustakaan.</p>
                    </div>
                </form>
            </div>
        </section>
    </main>
</x-layouts.base>
