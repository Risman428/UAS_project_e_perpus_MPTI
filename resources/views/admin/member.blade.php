<x-layouts.app title="Riwayat anggota">
    <h1 class="mb-4 text-3xl font-extrabold">Riwayat anggota</h1>
    <x-ui.alert />
    <p class="mb-4"><strong>{{ $member->name }}</strong> ({{ $member->username }})</p>
    <x-ui.table>
        <x-slot:head><th>Diajukan</th><th>Buku</th><th>Status</th></x-slot:head>
        @forelse ($loans as $loan)
            <tr><td>{{ $loan->request_date->translatedFormat('d M Y') }}</td>
                <td>{{ $loan->details->pluck('book.title')->join(', ') }}</td>
                <td><x-ui.badge :status="$loan->isOverdue() ? 'terlambat' : $loan->status" /></td></tr>
        @empty
            <tr><td colspan="3">Belum ada riwayat.</td></tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $loans->links() }}</div>
</x-layouts.app>
