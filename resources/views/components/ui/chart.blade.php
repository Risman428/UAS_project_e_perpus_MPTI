@props(['data'])
<x-ui.card>
    <h2 class="mb-3 text-xl font-extrabold">Aktivitas 6 bulan terakhir</h2>
    <div class="relative h-64">
        <canvas id="loan-chart" data-chart="{{ json_encode($data) }}" role="img" aria-label="Grafik buku dipinjam dan dikembalikan per bulan"></canvas>
    </div>
</x-ui.card>
