@props(['status'])
@php
    $value = $status instanceof \BackedEnum ? $status->value : $status;
    [$label, $color] = match ($value) {
        'menunggu' => ['Menunggu', 'bg-amber-200'],
        'ditolak' => ['Ditolak', 'bg-red-200'],
        'dipinjam' => ['Dipinjam', 'bg-blue-200'],
        'terlambat' => ['Terlambat', 'bg-red-300'],
        'dikembalikan' => ['Dikembalikan', 'bg-green-200'],
        'belum_dibayar' => ['Belum Dibayar', 'bg-orange-200'],
        'lunas' => ['Lunas', 'bg-green-200'],
    };
@endphp
<span class="inline-block whitespace-nowrap rounded border-2 border-ink px-2 text-sm font-bold {{ $color }}">{{ $label }}</span>
