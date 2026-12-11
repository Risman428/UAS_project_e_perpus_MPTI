@props(['label', 'name', 'type' => 'text', 'value' => null])
@php($id = $attributes->get('id', $name))
<div>
    <label for="{{ $id }}" class="block font-bold">{{ $label }}</label>

    @if ($type === 'password')
        {{-- Tombol mata: tampilkan atau sensor password. --}}
        <div x-data="{ show: false }" class="relative mt-1">
            <input id="{{ $id }}" type="password" :type="show ? 'text' : 'password'" name="{{ $name }}" {{ $attributes->except('id')->merge(['class' => 'input pr-12 font-normal']) }}>
            <button type="button" @click="show = ! show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'" aria-label="Tampilkan password"
                    class="absolute inset-y-0 right-0 flex w-12 cursor-pointer items-center justify-center rounded-r-md focus-visible:outline-4 focus-visible:outline-brand">
                <span x-show="! show"><i data-lucide="eye" class="size-5"></i></span>
                <span x-show="show" x-cloak><i data-lucide="eye-off" class="size-5"></i></span>
            </button>
        </div>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes->except('id')->merge(['class' => 'input mt-1 font-normal']) }}>
    @endif

    @error($name)
        <span class="mt-1 block text-sm text-red-700">{{ $message }}</span>
    @enderror
</div>
