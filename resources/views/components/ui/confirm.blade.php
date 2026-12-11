@props(['action', 'method' => 'POST', 'title', 'button', 'confirm' => 'Ya, lanjutkan'])
<div x-data="{ open: false }" @keydown.escape.window="open = false" class="inline-block">
    <button type="button" @click="open = true" class="btn btn-plain">{{ $button }}</button>

    <div x-cloak x-show="open" class="fixed inset-0 z-40 flex items-center justify-center bg-ink/60 p-4">
        <div role="dialog" aria-modal="true" aria-label="{{ $title }}" @click.outside="open = false" class="card w-full max-w-sm text-left">
            <h2 class="text-xl font-extrabold">{{ $title }}</h2>
            <p class="my-3">{{ $slot }}</p>
            <form method="POST" action="{{ $action }}" class="flex justify-end gap-3">
                @csrf
                @method($method)
                <button type="button" @click="open = false" class="btn btn-plain">Batal</button>
                <button class="btn btn-primary">{{ $confirm }}</button>
            </form>
        </div>
    </div>
</div>
