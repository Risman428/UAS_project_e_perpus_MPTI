<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Models\Book;
use App\Models\Fine;
use App\Models\LoanDetail;
use App\Services\MonthlyStats;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private const TYPES = [
        'koleksi' => 'Koleksi buku',
        'stok' => 'Stok buku',
        'peminjaman' => 'Peminjaman',
        'pengembalian' => 'Pengembalian',
        'denda' => 'Denda',
    ];

    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['nullable', 'in:'.implode(',', array_keys(self::TYPES))],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', ...($request->filled('dari') ? ['after_or_equal:dari'] : [])],
        ]);

        $type = $data['jenis'] ?? 'peminjaman';
        $from = $data['dari'] ?? null;
        $to = $data['sampai'] ?? null;

        $period = fn (Builder $q, string $column) => $q
            ->when($from, fn ($w) => $w->whereDate($column, '>=', $from))
            ->when($to, fn ($w) => $w->whereDate($column, '<=', $to));

        [$headers, $query, $row] = $this->{$type}($period);

        $summary = 'Jumlah data: '.$query->count();

        if ($type === 'denda') {
            $total = (clone $query)->sum('amount');
            $paid = (clone $query)->where('payment_status', PaymentStatus::Paid)->sum('amount');
            $summary .= '. Total '.$this->rupiah($total).', sudah lunas '.$this->rupiah($paid);
        }

        // Mode cetak: semua baris sesuai filter, tanpa pagination.
        if ($request->boolean('cetak')) {
            return view('reports-print', [
                'title' => self::TYPES[$type],
                'rows' => $query->get()->map($row),
                ...compact('type', 'from', 'to', 'headers', 'summary'),
            ]);
        }

        $rows = $query->paginate(15)->withQueryString()->through($row);
        $chart = $request->user()->role === Role::Head ? MonthlyStats::chart() : null;

        return view('reports', [
            'types' => self::TYPES,
            ...compact('type', 'from', 'to', 'headers', 'rows', 'summary', 'chart'),
        ]);
    }

    private function koleksi(callable $period): array
    {
        return [
            ['Judul', 'Penulis', 'Kategori', 'Penerbit', 'Tahun'],
            $period(Book::with('category')->orderBy('title'), 'created_at'),
            fn ($b) => [$b->title, $b->author, $b->category->name, $b->publisher, $b->publication_year],
        ];
    }

    // Stok adalah kondisi saat ini, jadi tidak difilter periode.
    private function stok(callable $period): array
    {
        $query = Book::withCount(['loanDetails as borrowed_count' => fn ($q) => $q->whereNull('returned_at')
            ->whereHas('loan', fn ($l) => $l->where('status', 'dipinjam'))])->orderBy('title');

        return [
            ['Judul', 'Tersedia', 'Dipinjam', 'Total'],
            $query,
            fn ($b) => [$b->title, $b->stock, $b->borrowed_count, $b->stock + $b->borrowed_count],
        ];
    }

    private function peminjaman(callable $period): array
    {
        return [
            ['Diajukan', 'Mahasiswa', 'Buku', 'Jatuh tempo', 'Status'],
            LoanDetail::with(['book', 'loan.user'])->latest('id')
                ->whereHas('loan', fn ($q) => $period($q, 'request_date')),
            fn ($d) => [
                $this->date($d->loan->request_date), $d->loan->user->name, $d->book->title, $this->date($d->loan->due_date),
                $d->returned_at ? 'Dikembalikan' : ($d->loan->isOverdue() ? 'Terlambat' : ucfirst($d->loan->status->value)),
            ],
        ];
    }

    private function pengembalian(callable $period): array
    {
        return [
            ['Dikembalikan', 'Mahasiswa', 'Buku', 'Jatuh tempo', 'Terlambat'],
            $period(LoanDetail::with(['book', 'loan.user', 'fine'])->whereNotNull('returned_at')->latest('returned_at'), 'returned_at'),
            fn ($d) => [
                $this->date($d->returned_at), $d->loan->user->name, $d->book->title,
                $this->date($d->loan->due_date), ($d->fine?->late_days ?? 0).' hari',
            ],
        ];
    }

    private function denda(callable $period): array
    {
        return [
            ['Tanggal', 'Mahasiswa', 'Buku', 'Jumlah', 'Status'],
            $period(Fine::with(['loanDetail.book', 'loanDetail.loan.user'])->latest('id'), 'created_at'),
            fn ($f) => [
                $this->date($f->created_at), $f->loanDetail->loan->user->name, $f->loanDetail->book->title,
                $this->rupiah($f->amount), $f->payment_status === PaymentStatus::Paid ? 'Lunas' : 'Belum Dibayar',
            ],
        ];
    }

    private function date($value): string
    {
        return $value?->translatedFormat('d M Y') ?? '-';
    }

    private function rupiah(int|string $value): string
    {
        return 'Rp'.number_format((int) $value, 0, ',', '.');
    }
}
