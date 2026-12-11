<x-layouts.app title="Denda">
    <h1 class="mb-4 text-3xl font-extrabold">Denda</h1>
    <x-ui.alert />

    <form method="GET" class="mb-5 flex gap-3">
        <select name="status" aria-label="Status" class="input sm:w-56">
            <option value="">Semua (riwayat)</option>
            <option value="belum_dibayar" @selected($status === 'belum_dibayar')>Belum Dibayar</option>
            <option value="lunas" @selected($status === 'lunas')>Lunas</option>
        </select>
        <button class="btn btn-primary">Tampilkan</button>
    </form>

    <x-ui.table>
        <x-slot:head><th>Mahasiswa</th><th>Buku</th><th>Denda</th><th>Status</th><th>Aksi</th></x-slot:head>
        @forelse ($fines as $fine)
            <tr>
                <td>{{ $fine->loanDetail->loan->user->name }}<br><small>{{ $fine->loanDetail->loan->user->username }}</small></td>
                <td>{{ $fine->loanDetail->book->title }}</td>
                <td class="whitespace-nowrap">Rp{{ number_format($fine->amount, 0, ',', '.') }}<br><small>{{ $fine->late_days }} hari</small></td>
                <td><x-ui.badge :status="$fine->payment_status" />
                    @if ($fine->paid_at) <br><small>{{ $fine->paid_at->translatedFormat('d M Y') }}</small> @endif
                </td>
                <td>
                    @if ($fine->payment_status === \App\Enums\PaymentStatus::Unpaid)
                        <x-ui.confirm :action="route('admin.fines.pay', $fine)" method="PATCH" title="Tandai lunas?" button="Lunas">
                            Pastikan uang denda sudah diterima.
                        </x-ui.confirm>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada denda.</td></tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $fines->links() }}</div>
</x-layouts.app>
