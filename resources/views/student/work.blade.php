<x-layouts.app title="Karya ilmiah">
    <a href="{{ route('student.books.index') }}" class="font-bold underline">Kembali ke katalog</a>
    <x-ui.card class="mt-4 max-w-2xl">
        @if ($item->is_simulation)
            <p class="mb-3 rounded border-2 border-ink bg-stamp p-2 font-bold">Data simulasi, bukan dari repository kampus.</p>
        @endif
        <h1 class="text-2xl font-extrabold">{{ $item->title }}</h1>
        <p>{{ $item->author }}</p>
        <p class="text-sm">Terbit: {{ $item->publication_date?->translatedFormat('d M Y') ?? $item->metadata['date'] ?? '-' }}</p>
        <p class="mt-4">{{ $item->abstract ?? 'Abstrak tidak tersedia.' }}</p>
        @if ($item->file_path)
            <a href="{{ route('repository.file', $item) }}" target="_blank" class="btn btn-primary mt-4 mr-3 inline-block">Baca PDF</a>
        @endif
        @if ($item->source_url)
            <a href="{{ $item->source_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary mt-4 inline-block">Buka sumber</a>
        @endif
    </x-ui.card>
</x-layouts.app>
