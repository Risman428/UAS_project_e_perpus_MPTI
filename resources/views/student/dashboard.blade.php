<x-layouts.app>
    <h1 class="text-3xl font-extrabold">Halo, {{ auth()->user()->name }}</h1>
    <p class="mb-6">NIM {{ auth()->user()->username }}</p>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-ui.stat label="Buku dipinjam" :value="$active->count()" icon="book-open" />
        <x-ui.stat label="Terlambat" :value="$late->count()" icon="clock-alert" />
        <x-ui.stat label="Denda belum dibayar" :value="'Rp'.number_format($unpaid, 0, ',', '.')" icon="banknote" />
    </div>

    @if ($estimate)
        <p class="card mt-4 bg-red-100!">Perkiraan denda buku yang belum dikembalikan: <strong>Rp{{ number_format($estimate, 0, ',', '.') }}</strong></p>
    @endif

    <h2 class="mt-8 mb-3 text-xl font-extrabold">Peminjaman aktif</h2>
    @forelse ($active as $detail)
        <x-ui.card class="mb-3 flex flex-wrap justify-between gap-2">
            <div><strong>{{ $detail->book->title }}</strong><br>Jatuh tempo {{ $detail->loan->due_date->translatedFormat('d M Y') }}</div>
            <x-ui.badge :status="$detail->loan->isOverdue() ? 'terlambat' : 'dipinjam'" />
        </x-ui.card>
    @empty
        <p>Belum ada buku yang dipinjam. <a class="font-bold underline" href="{{ route('student.books.index') }}">Buka katalog</a></p>
    @endforelse

    <h2 class="mt-8 mb-3 text-xl font-extrabold">Koleksi terbaru</h2>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($newBooks as $book)
            <a href="{{ route('student.books.show', $book) }}" class="card block">
                <strong>{{ $book->title }}</strong><br><span class="text-sm">{{ $book->author }}</span>
            </a>
        @endforeach
    </div>

    <section class="card mt-8 max-w-xl bg-stamp!">
        <h2 class="mb-2 text-xl font-extrabold">Aturan peminjaman</h2>
        <ul class="list-disc space-y-1 pl-5">
            <li>Lama pinjam bisa dipilih sendiri, <strong>paling lama 7 hari</strong>.</li>
            <li>Maksimal <strong>2 buku</strong> bersamaan.</li>
            <li>Pengajuan harus disetujui Admin Perpustakaan.</li>
            <li>Denda <strong>Rp1.000 per buku per hari</strong>, maksimal Rp10.000 per buku, dibayar ke Admin.</li>
        </ul>
    </section>
</x-layouts.app>
