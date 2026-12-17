<x-layouts.base :title="'Laporan '.$title">
    <style>
        @page { size: A4; margin: 15mm; }
        @media print { body { background: #fff !important; } }
    </style>

    <div class="mx-auto max-w-4xl bg-white p-6 text-ink">
        <div class="mb-4 flex justify-end gap-3 print:hidden">
            <button type="button" onclick="window.print()" class="btn btn-primary">Cetak</button>
            <button type="button" onclick="window.close()" class="btn btn-plain">Tutup</button>
        </div>

        <header class="flex items-center gap-5 border-b-4 border-ink pb-4">
            {{-- Logo: simpan file di public/images/logo.png, otomatis tampil di sini. --}}
            @if (file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-24 w-24 object-contain">
            @else
                <div class="flex h-24 w-24 shrink-0 items-center justify-center border-2 border-dashed border-slate-400 text-sm text-slate-500">Logo</div>
            @endif
            <div>
                <p class="text-2xl font-extrabold">E-Perpus STMIK Mardira Indonesia</p>
                <p class="text-xl font-bold">Laporan {{ $title }}</p>
                <p class="text-sm">
                    Periode:
                    @if ($type === 'stok') kondisi saat ini
                    @elseif ($from || $to) {{ $from ? \Illuminate\Support\Carbon::parse($from)->translatedFormat('d M Y') : 'awal' }} sampai {{ $to ? \Illuminate\Support\Carbon::parse($to)->translatedFormat('d M Y') : 'sekarang' }}
                    @else semua data @endif
                </p>
            </div>
        </header>

        <p class="my-4 font-bold">{{ $summary }}</p>

        <table class="w-full border-collapse text-left text-sm [&_td]:border-2 [&_td]:border-ink [&_td]:p-2 [&_th]:border-2 [&_th]:border-ink [&_th]:bg-slate-200 [&_th]:p-2 print:[&_th]:bg-slate-200">
            <thead><tr>@foreach ($headers as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr class="break-inside-avoid">@foreach ($row as $cell)<td>{{ $cell ?? '-' }}</td>@endforeach</tr>
                @empty
                    <tr><td colspan="{{ count($headers) }}">Tidak ada data pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>

        <p class="mt-6 text-sm">Dicetak {{ now()->translatedFormat('d M Y H:i') }} oleh {{ auth()->user()->name }}</p>
    </div>

    <script>window.addEventListener('load', () => window.print());</script>
</x-layouts.base>
