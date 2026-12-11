<x-layouts.app title="Karya Ilmiah">
    <h1 class="mb-4 text-3xl font-extrabold">Karya Ilmiah</h1>
    <x-ui.alert />
    <a href="{{ route('admin.repository.create') }}" class="btn btn-primary mb-4 inline-block">Tambah karya</a>
    <form method="GET" class="mb-5 flex gap-3">
        <input name="q" value="{{ $search }}" placeholder="Judul atau penulis" aria-label="Judul atau penulis" class="input">
        <button class="btn btn-plain">Cari</button>
    </form>
    <x-ui.table>
        <x-slot:head><th>Judul</th><th>Kategori</th><th>PDF</th><th>Aksi</th></x-slot:head>
        @forelse ($items as $item)
            <tr>
                <td><strong>{{ $item->title }}</strong><br><small>{{ $item->author }}</small></td>
                <td>{{ $item->category?->name ?? '-' }}</td>
                <td>
                    @if ($item->file_path)
                        <a href="{{ route('repository.file', $item) }}" target="_blank" class="font-bold underline">Buka</a>
                    @else
                        -
                    @endif
                </td>
                <td class="space-x-2 whitespace-nowrap">
                    <a href="{{ route('admin.repository.edit', $item) }}" class="btn btn-plain">Edit</a>
                    <x-ui.confirm :action="route('admin.repository.destroy', $item)" method="DELETE" title="Hapus karya?" button="Hapus">{{ $item->title }}</x-ui.confirm>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada karya ilmiah.</td></tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.app>
