<x-layouts.app title="Profil">
    <h1 class="mb-4 text-3xl font-extrabold">Profil</h1>
    <x-ui.alert />
    <div class="grid max-w-3xl gap-5 md:grid-cols-2">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="card space-y-4">
            @csrf @method('PUT')
            <p>Username: <strong>{{ auth()->user()->username }}</strong></p>
            <x-ui.input label="Nama" name="name" :value="auth()->user()->name" required />
            <x-ui.input label="Email" name="email" type="email" :value="auth()->user()->email" />
            <button class="btn btn-primary">Simpan profil</button>
        </form>
        <form method="POST" action="{{ route('admin.profile.password') }}" class="card space-y-4">
            @csrf @method('PUT')
            <x-ui.input label="Password sekarang" name="current_password" type="password" required />
            <x-ui.input label="Password baru" name="password" type="password" required />
            <x-ui.input label="Ulangi password baru" name="password_confirmation" type="password" required />
            <button class="btn btn-primary">Ganti password</button>
        </form>
    </div>
</x-layouts.app>
