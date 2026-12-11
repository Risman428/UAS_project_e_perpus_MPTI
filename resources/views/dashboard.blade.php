<x-layouts.app>
    <h1 class="mb-4 text-3xl font-extrabold">Halo, {{ auth()->user()->name }}</h1>
    <div class="card max-w-xl">
        <p>Anda masuk sebagai <strong>{{ auth()->user()->role->label() }}</strong>.</p>
    </div>

    @if (auth()->user()->role === \App\Enums\Role::Student)
        <section class="card mt-6 max-w-xl bg-stamp!">
            <h2 class="mb-2 text-xl font-extrabold">Aturan peminjaman</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li>Lama pinjam bisa dipilih sendiri, <strong>paling lama 7 hari</strong>.</li>
                <li>Maksimal <strong>2 buku</strong> yang dipinjam bersamaan.</li>
                <li>Pengajuan harus disetujui Admin Perpustakaan.</li>
                <li>Denda terlambat <strong>Rp1.000 per buku per hari</strong>, maksimal Rp10.000 per buku.</li>
                <li>Denda dibayar langsung ke Admin.</li>
            </ul>
        </section>
    @endif
</x-layouts.app>
