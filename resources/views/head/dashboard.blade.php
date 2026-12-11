<x-layouts.app>
    <h1 class="mb-4 text-3xl font-extrabold">Dashboard</h1>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($stats as [$label, $value, $icon])
            <x-ui.stat :label="$label" :value="$value" :icon="$icon" />
        @endforeach
    </div>
    <div class="mt-6"><x-ui.chart :data="$chart" /></div>
    <h2 class="mt-8 mb-3 text-xl font-extrabold">Aktivitas terbaru</h2>
    <x-ui.table>
        <x-slot:head><th>Mahasiswa</th><th>Waktu</th><th>Status</th></x-slot:head>
        @foreach ($recent as $loan)
            <tr><td>{{ $loan->user->name }}</td><td>{{ $loan->updated_at->translatedFormat('d M Y H:i') }}</td>
                <td><x-ui.badge :status="$loan->isOverdue() ? 'terlambat' : $loan->status" /></td></tr>
        @endforeach
    </x-ui.table>
</x-layouts.app>
