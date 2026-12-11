<x-layouts.app title="Komponen">
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <x-ui.stat label="Total buku" value="10" icon="book-open" />
        </div>

        <x-ui.table>
            <x-slot:head><th>Status</th></x-slot:head>
            @foreach (['menunggu', 'ditolak', 'dipinjam', 'terlambat', 'dikembalikan', 'belum_dibayar', 'lunas'] as $status)
                <tr><td><x-ui.badge :status="$status" /></td></tr>
            @endforeach
        </x-ui.table>

        <x-ui.card class="max-w-sm"><x-ui.input label="Judul buku" name="title" /></x-ui.card>

        {{-- Contoh saja: action ke halaman ini akan ditolak (405) kalau dikonfirmasi. --}}
        <x-ui.confirm action="/komponen" title="Hapus buku?" button="Coba modal">Ini hanya contoh.</x-ui.confirm>
    </div>
</x-layouts.app>
