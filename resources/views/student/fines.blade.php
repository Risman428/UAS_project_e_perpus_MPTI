<x-layouts.app title="Denda">
    <h1 class="mb-4 text-3xl font-extrabold">Informasi denda</h1>
    <x-ui.table>
        <x-slot:head><th>Buku</th><th>Alasan</th><th>Jumlah</th><th>Status</th></x-slot:head>
        @forelse ($fines as $fine)
            <tr>
                <td>{{ $fine->loanDetail->book->title }}</td>
                <td>Terlambat {{ $fine->late_days }} hari</td>
                <td class="whitespace-nowrap">Rp{{ number_format($fine->amount, 0, ',', '.') }}</td>
                <td><x-ui.badge :status="$fine->payment_status" /></td>
            </tr>
        @empty
            <tr><td colspan="4">Tidak ada denda.</td></tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $fines->links() }}</div>
</x-layouts.app>
