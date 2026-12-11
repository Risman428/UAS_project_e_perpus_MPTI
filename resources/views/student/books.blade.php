<x-layouts.app title="Katalog">
    <h1 class="mb-4 text-3xl font-extrabold">Katalog buku</h1>

    <form method="GET" class="mb-6 flex flex-col gap-3 sm:flex-row">
        <input name="q" value="{{ $search }}" placeholder="Judul atau penulis" aria-label="Cari judul atau penulis" class="input">
        <select name="category" aria-label="Kategori" class="input sm:w-56">
            <option value="">Semua kategori</option>
            @foreach ($categories as $item)
                <option value="{{ $item->id }}" @selected($category === $item->id)>{{ $item->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($books as $book)
            <a href="{{ route('student.books.show', $book) }}" class="card block">
                @if ($book->cover)
                    <img src="{{ asset('storage/'.$book->cover) }}" alt="Sampul {{ $book->title }}" class="mb-3 aspect-3/4 w-full rounded object-cover">
                @else
                    <div class="mb-3 flex aspect-3/4 items-center justify-center rounded border-2 border-ink bg-paper">
                        <i data-lucide="book" class="size-10 text-brand"></i>
                    </div>
                @endif
                <h2 class="font-extrabold">{{ $book->title }}</h2>
                <p class="text-sm">{{ $book->author }}</p>
                <p class="text-sm text-slate-600">{{ $book->category->name }}</p>
                <p class="mt-2 font-bold {{ $book->stock ? 'text-green-700' : 'text-red-700' }}">
                    {{ $book->stock ? "Tersedia ({$book->stock})" : 'Stok habis' }}
                </p>
            </a>
        @empty
            <p>Buku tidak ditemukan. Coba kata kunci atau kategori lain.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $books->links() }}</div>

    @if ($works)
        <h2 class="mt-10 mb-3 text-2xl font-extrabold">Karya ilmiah repository</h2>
        <p class="mb-4 text-sm">Hanya informasi karya, tidak bisa dipinjam.</p>
        @forelse ($works as $work)
            <a href="{{ route('student.repository.show', $work) }}" class="card mb-3 block">
                <strong>{{ $work->title }}</strong><br>
                <span class="text-sm">{{ $work->author }}</span>
                @if ($work->is_simulation)
                    <span class="ml-2 rounded border-2 border-ink bg-stamp px-2 text-sm font-bold">Simulasi</span>
                @endif
            </a>
        @empty
            <p>Tidak ada karya ilmiah yang cocok.</p>
        @endforelse
        {{ $works->links() }}
    @endif
</x-layouts.app>
