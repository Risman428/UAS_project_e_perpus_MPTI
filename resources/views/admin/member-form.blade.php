<x-layouts.app title="Data anggota">
    <h1 class="mb-4 text-3xl font-extrabold">Data anggota</h1>
    <x-ui.alert />
    <form method="POST" class="card max-w-md space-y-4"
          action="{{ $member->exists ? route('admin.members.update', $member) : route('admin.members.store') }}">
        @csrf
        @if ($member->exists) @method('PUT') @endif
        <x-ui.input label="NIM" name="username" :value="$member->username" required />
        <x-ui.input label="Nama" name="name" :value="$member->name" required />
        <x-ui.input label="Program studi" name="study_program" :value="$member->study_program" />
        <x-ui.input label="Email" name="email" type="email" :value="$member->email" />
        <x-ui.input :label="$member->exists ? 'Password baru (opsional)' : 'Password'" name="password" type="password" autocomplete="new-password" />
        <button class="btn btn-primary">Simpan</button>
    </form>
</x-layouts.app>
