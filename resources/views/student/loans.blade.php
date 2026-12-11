<x-layouts.app title="Riwayat">
    <h1 class="mb-4 text-3xl font-extrabold">Riwayat peminjaman</h1>
    @if (session('success'))
        <p role="status" class="card mb-4 bg-green-100!">{{ session('success') }}</p>
    @endif

    @forelse ($loans as $loan)
        <x-ui.card class="mb-4">
            <div class="flex flex-wrap justify-between gap-2">
                <p>Diajukan {{ $loan->request_date->translatedFormat('d M Y') }} untuk {{ $loan->duration_days }} hari</p>
                <x-ui.badge :status="$loan->isOverdue() ? 'terlambat' : $loan->status" />
            </div>
            <p class="text-sm">Dipinjam: {{ $loan->loan_date?->translatedFormat('d M Y') ?? '-' }}<br>
               Jatuh tempo: {{ $loan->due_date?->translatedFormat('d M Y') ?? '-' }}</p>

            @foreach ($loan->details as $detail)
                <div class="mt-3 border-t-2 border-ink/20 pt-3">
                    <strong>{{ $detail->book->title }}</strong>
                    <p class="text-sm">
                        Pengembalian: {{ $detail->returned_at?->translatedFormat('d M Y') ?? 'belum' }}
                        @if ($detail->fine)
                            <br>Denda: Rp{{ number_format($detail->fine->amount, 0, ',', '.') }}
                        @endif
                    </p>
                </div>
            @endforeach

            @if ($loan->rejection_reason)
                <p class="mt-3 rounded border-2 border-ink bg-red-100 p-3">Alasan ditolak: {{ $loan->rejection_reason }}</p>
            @endif
        </x-ui.card>
    @empty
        <p>Belum ada riwayat peminjaman.</p>
    @endforelse
    {{ $loans->links() }}
</x-layouts.app>
