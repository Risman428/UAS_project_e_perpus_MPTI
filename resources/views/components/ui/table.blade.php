{{-- Bisa digeser ke samping di layar HP. --}}
<div class="overflow-x-auto rounded-lg border-2 border-ink bg-white shadow-hard">
    <table class="w-full text-left [&_td]:border-t-2 [&_td]:border-ink/20 [&_td]:p-3 [&_th]:bg-paper [&_th]:p-3">
        <thead><tr>{{ $head }}</tr></thead>
        <tbody>{{ $slot }}</tbody>
    </table>
</div>
