<x-layouts.base title="Akses ditolak | E-Perpus">
    <main class="flex min-h-screen items-center justify-center bg-brand-dark p-6">
        <div class="card w-full max-w-md text-center">
            <p class="inline-block -rotate-3 rounded-lg border-2 border-ink bg-stamp px-6 py-2 text-6xl font-extrabold shadow-hard">403</p>
            <h1 class="mt-6 text-2xl font-extrabold">Halaman ini bukan untuk akunmu</h1>
            <p class="mt-2">
                @auth
                    Kamu masuk sebagai {{ auth()->user()->role->label() }}, yang tidak punya akses ke halaman ini.
                @else
                    Silakan masuk dulu dengan akun yang sesuai.
                @endauth
            </p>
            <a href="{{ auth()->check() ? route(auth()->user()->role->dashboardRoute()) : route('login') }}" class="btn btn-primary mt-6 inline-block">
                {{ auth()->check() ? 'Kembali ke dashboard' : 'Masuk' }}
            </a>
        </div>
    </main>
</x-layouts.base>
