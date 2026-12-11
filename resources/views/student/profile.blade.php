<x-layouts.app title="Profil">
    @php($user = auth()->user())
    <h1 class="mb-4 text-3xl font-extrabold">Profil</h1>
    <x-ui.card class="max-w-md">
        <dl class="grid grid-cols-2 gap-3">
            <dt>NIM</dt><dd class="font-bold">{{ $user->username }}</dd>
            <dt>Nama</dt><dd class="font-bold">{{ $user->name }}</dd>
            <dt>Program studi</dt><dd>{{ $user->study_program ?? '-' }}</dd>
            <dt>Email</dt><dd class="break-all">{{ $user->email ?? '-' }}</dd>
            <dt>Status akun</dt><dd>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
        </dl>
    </x-ui.card>
</x-layouts.app>
