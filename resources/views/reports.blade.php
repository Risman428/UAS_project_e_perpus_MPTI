<x-layouts.app title="Laporan">
    <h1 class="mb-4 text-3xl font-extrabold">Laporan {{ mb_strtolower($types[$type]) }}</h1>
    <x-ui.alert />

    <form method="GET" class="mb-5 grid gap-3 sm:grid-cols-4 sm:items-end">
        <label class="block font-bold">Jenis
            <select name="jenis" class="input mt-1">
                @foreach ($types as $key => $label)
                    <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <x-ui.input label="Dari tanggal" name="dari" type="date" :value="$from" />
        <x-ui.input label="Sampai tanggal" name="sampai" type="date" :value="$to" />
        <button class="btn btn-primary">Tampilkan</button>
    </form>

    <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
        <p class="font-bold">{{ $summary }}</p>
        <a href="{{ request()->fullUrlWithQuery(['cetak' => 1, 'page' => null]) }}" target="_blank" class="btn btn-plain flex items-center gap-2">
            <i data-lucide="printer" class="size-5"></i> Cetak
        </a>
    </div>
    @if ($type === 'stok')
        <p class="mb-3 text-sm">Stok menampilkan kondisi saat ini, tanpa filter tanggal.</p>
    @endif

    <x-ui.table>
        <x-slot:head>@foreach ($headers as $header)<th>{{ $header }}</th>@endforeach</x-slot:head>
        @forelse ($rows as $row)
            <tr>@foreach ($row as $cell)<td>{{ $cell ?? '-' }}</td>@endforeach</tr>
        @empty
            <tr><td colspan="{{ count($headers) }}">Tidak ada data pada periode ini.</td></tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $rows->links() }}</div>

    @if ($chart)
        <div class="mt-6"><x-ui.chart :data="$chart" /></div>
    @endif
</x-layouts.app>
