<x-layouts.app title="Peminjaman">
    <h1 class="mb-4 text-3xl font-extrabold">Peminjaman</h1>
    <x-ui.alert />

    <form method="GET" class="mb-5 flex flex-col gap-3 sm:flex-row">
        <input name="q" value="{{ $search }}" placeholder="Nama atau NIM" aria-label="Cari nama atau NIM" class="input">
        <select name="status" aria-label="Status" class="input sm:w-52">
            <option value="">Semua status</option>
            @foreach (['menunggu', 'dipinjam', 'terlambat', 'dikembalikan', 'ditolak'] as $item)
                <option value="{{ $item }}" @selected($status === $item)>{{ ucfirst($item) }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>

    @forelse ($loans as $loan)
        <x-ui.card class="mb-4">
            <div class="flex flex-wrap justify-between gap-2">
                <p><strong>{{ $loan->user->name }}</strong> ({{ $loan->user->username }})</p>
                <x-ui.badge :status="$loan->isOverdue() ? 'terlambat' : $loan->status" />
            </div>
            <p class="text-sm">Diajukan {{ $loan->request_date->translatedFormat('d M Y') }}, {{ $loan->duration_days }} hari.
                Jatuh tempo: {{ $loan->due_date?->translatedFormat('d M Y') ?? '-' }}</p>
            <ul class="my-2 list-disc pl-5">
                @foreach ($loan->details as $detail)
                    <li>{{ $detail->book->title }} (stok {{ $detail->book->stock }})</li>
                @endforeach
            </ul>

            @if ($loan->status === \App\Enums\LoanStatus::Pending)
                <div x-data="{ reject: false }" class="space-y-3">
                    <div class="flex flex-wrap gap-3">
                        <x-ui.confirm :action="route('admin.loans.approve', $loan)" method="PATCH" title="Setujui pengajuan?" button="Setujui">
                            Stok akan berkurang dan masa pinjam mulai hari ini.
                        </x-ui.confirm>
                        <button type="button" @click="reject = ! reject" class="btn btn-plain">Tolak</button>
                    </div>
                    <form x-cloak x-show="reject" method="POST" action="{{ route('admin.loans.reject', $loan) }}" class="flex flex-col gap-3 sm:flex-row">
                        @csrf
                        @method('PATCH')
                        <input name="rejection_reason" required maxlength="500" placeholder="Alasan penolakan" aria-label="Alasan penolakan" class="input">
                        <button class="btn btn-primary">Kirim penolakan</button>
                    </form>
                </div>
            @elseif ($loan->rejection_reason)
                <p class="text-sm">Alasan ditolak: {{ $loan->rejection_reason }}</p>
            @endif
        </x-ui.card>
    @empty
        <p>Tidak ada data peminjaman.</p>
    @endforelse
    {{ $loans->links() }}
</x-layouts.app>
