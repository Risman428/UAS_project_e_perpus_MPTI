<x-layouts.app title="Anggota">
    <h1 class="mb-4 text-3xl font-extrabold">Anggota</h1>
    <x-ui.alert />
    <a href="{{ route('admin.members.create') }}" class="btn btn-primary mb-4 inline-block">Tambah anggota</a>
    <form method="GET" class="mb-5 flex gap-3">
        <input name="q" value="{{ $search }}" placeholder="Cari" aria-label="Cari" class="input">
        <button class="btn btn-plain">Cari</button>
    </form>
    <x-ui.table>
        <x-slot:head><th>Mahasiswa</th><th>Status</th><th>Aksi</th></x-slot:head>
        @forelse ($members as $member)
            <tr>
                <td><strong>{{ $member->name }}</strong><br><small>{{ $member->username }}</small></td>
                <td>{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td class="space-x-2 whitespace-nowrap">
                    <a href="{{ route('admin.members.show', $member) }}" class="btn btn-plain">Riwayat</a>
                    <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-plain">Edit</a>
                    <x-ui.confirm :action="route('admin.members.toggle', $member)" method="PATCH" title="Ubah status akun?" :button="$member->is_active ? 'Nonaktifkan' : 'Aktifkan'">{{ $member->name }}</x-ui.confirm>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Anggota tidak ditemukan.</td></tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $members->links() }}</div>
</x-layouts.app>
