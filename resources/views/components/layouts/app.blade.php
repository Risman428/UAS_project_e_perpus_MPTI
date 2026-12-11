@props(['title' => 'Dashboard'])
@php
    $user = auth()->user();
    // [label, ikon, nama route]. Menu aktif otomatis saat route-nya sudah dibuat.
    $menu = match ($user->role) {
        \App\Enums\Role::Student => [
            ['Dashboard', 'layout-dashboard', 'student.dashboard'],
            ['Katalog', 'book-open', 'student.books.index'],
            ['Riwayat', 'history', 'student.loans.index'],
            ['Denda', 'banknote', 'student.fines.index'],
            ['Profil', 'user', 'student.profile'],
        ],
        \App\Enums\Role::Admin => [
            ['Dashboard', 'layout-dashboard', 'admin.dashboard'],
            ['Buku', 'book-open', 'admin.books.index'],
            ['Kategori', 'tags', 'admin.categories.index'],
            ['Karya Ilmiah', 'graduation-cap', 'admin.repository.index'],
            ['Anggota', 'users', 'admin.members.index'],
            ['Peminjaman', 'clipboard-check', 'admin.loans.index'],
            ['Pengembalian', 'undo-2', 'admin.returns.index'],
            ['Denda', 'banknote', 'admin.fines.index'],
            ['Laporan', 'file-text', 'admin.reports.index'],
            ['Profil', 'user', 'admin.profile'],
        ],
        \App\Enums\Role::Head => [
            ['Dashboard', 'layout-dashboard', 'head.dashboard'],
            ['Laporan', 'file-text', 'head.reports.index'],
        ],
    };
@endphp
<x-layouts.base :title="$title.' | E-Perpus'">
    <div x-data="{ open: false }" @keydown.escape.window="open = false" class="min-h-screen md:flex">
        <div x-cloak x-show="open" @click="open = false" class="fixed inset-0 z-20 bg-ink/50 md:hidden"></div>

        <aside :class="open ? 'translate-x-0' : 'max-md:-translate-x-full'"
               class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto border-r-2 border-ink bg-brand-dark p-5 text-white transition-transform md:static">
            <p class="mb-8 text-xl font-extrabold">E-Perpus Kampus</p>
            <nav class="space-y-2">
                @foreach ($menu as [$label, $icon, $route])
                    @if (Route::has($route))
                        <a href="{{ route($route) }}" @class([
                            'flex items-center gap-3 rounded-md border-2 px-3 py-2 font-bold',
                            'border-ink bg-stamp text-ink' => request()->routeIs($route),
                            'border-transparent hover:bg-white/10' => ! request()->routeIs($route),
                        ])>
                            <i data-lucide="{{ $icon }}" class="size-5"></i> {{ $label }}
                        </a>
                    @else
                        <span class="flex items-center gap-3 border-2 border-transparent px-3 py-2 text-white/50">
                            <i data-lucide="{{ $icon }}" class="size-5"></i> {{ $label }}
                            <small class="ml-auto">segera</small>
                        </span>
                    @endif
                @endforeach
            </nav>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="flex items-center gap-3 border-b-2 border-ink bg-white px-4 py-3">
                <button type="button" @click="open = true" class="btn btn-plain md:hidden" aria-label="Buka menu">
                    <i data-lucide="menu" class="size-5"></i>
                </button>
                <div class="ml-auto min-w-0 text-right">
                    <p class="truncate font-bold leading-tight">{{ $user->name }}</p>
                    <p class="text-sm text-slate-600">{{ $user->role->label() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-plain">Keluar</button>
                </form>
            </header>
            <main class="p-4 md:p-8">{{ $slot }}</main>
        </div>
    </div>
</x-layouts.base>
