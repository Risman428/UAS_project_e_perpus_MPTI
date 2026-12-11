<x-layouts.app title="Pengembalian">
    <h1 class="mb-4 text-3xl font-extrabold">Pengembalian</h1>
    <x-ui.alert />

    <form method="GET" class="mb-5 flex gap-3">
        <input name="q" value="{{ $search }}" placeholder="Nama atau NIM" aria-label="Cari nama atau NIM" class="input">
        <button class="btn btn-primary">Cari</button>
    </form>

    <x-ui.table>
        <x-slot:head><th>Mahasiswa</th><th>Buku</th><th>Jatuh tempo</th><th>Tanggal kembali</th></x-slot:head>
        @forelse ($details as $detail)
            <tr>
                <td>{{ $detail->loan->user->name }}<br><small>{{ $detail->loan->user->username }}</small></td>
                <td>{{ $detail->book->title }}</td>
                <td class="whitespace-nowrap">{{ $detail->loan->due_date->translatedFormat('d M Y') }}
                    @if ($detail->loan->isOverdue()) <br><x-ui.badge status="terlambat" /> @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.returns.store', $detail) }}" class="flex gap-2"
                          x-data @submit="if (! confirm('Proses pengembalian buku ini?')) $event.preventDefault()">
                        @csrf
                        @method('PATCH')
                        <input type="date" name="returned_at" aria-label="Tanggal kembali" class="input w-40"
                               value="{{ today()->toDateString() }}" max="{{ today()->toDateString() }}"
                               min="{{ $detail->loan->loan_date->toDateString() }}" required>
                        <button class="btn btn-primary">Proses</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Tidak ada buku yang sedang dipinjam.</td></tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $details->links() }}</div>
</x-layouts.app>
