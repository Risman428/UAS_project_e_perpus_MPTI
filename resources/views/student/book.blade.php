<x-layouts.app title="Detail buku">
    <a href="{{ route('student.books.index') }}" class="font-bold underline">Kembali ke katalog</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-2">
        <x-ui.card>
            <h1 class="text-2xl font-extrabold">{{ $book->title }}</h1>
            <p>{{ $book->author }}</p>
            <dl class="mt-4 grid grid-cols-2 gap-2">
                <dt>Kategori</dt><dd>{{ $book->category->name }}</dd>
                <dt>Penerbit</dt><dd>{{ $book->publisher ?? '-' }}</dd>
                <dt>Tahun</dt><dd>{{ $book->publication_year ?? '-' }}</dd>
                <dt>ISBN</dt><dd>{{ $book->isbn ?? '-' }}</dd>
                <dt>Stok</dt><dd class="font-bold">{{ $book->stock }}</dd>
            </dl>
            <p class="mt-4">{{ $book->description }}</p>
        </x-ui.card>

        <x-ui.card class="self-start">
            <h2 class="mb-3 text-xl font-extrabold">Ajukan peminjaman</h2>
            @if ($errors->any())
                <p role="alert" class="mb-3 rounded border-2 border-ink bg-red-100 p-3">{{ $errors->first() }}</p>
            @endif

            @if (! $book->stock)
                <p>Stok sedang habis.</p>
            @elseif (! $remaining)
                <p>Batas 2 buku sudah terpakai. Kembalikan buku atau tunggu pengajuan diproses.</p>
            @else
                <form method="POST" action="{{ route('student.loans.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                    <label class="block font-bold">Lama pinjam
                        <select name="duration_days" class="input mt-1">
                            @for ($day = 1; $day <= \App\Models\Loan::MAX_DAYS; $day++)
                                <option value="{{ $day }}" @selected((int) old('duration_days', 7) === $day)>{{ $day }} hari</option>
                            @endfor
                        </select>
                    </label>
                    @if ($remaining > 1)
                        <label class="block font-bold">Buku kedua (opsional)
                            <select name="second_book_id" class="input mt-1">
                                <option value="">Tidak ada</option>
                                @foreach ($others as $other)
                                    <option value="{{ $other->id }}">{{ $other->title }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    <button class="btn btn-primary w-full">Kirim pengajuan</button>
                </form>
            @endif
        </x-ui.card>
    </div>
</x-layouts.app>
