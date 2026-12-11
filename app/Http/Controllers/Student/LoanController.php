<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Services\LoanService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $loans = $request->user()->loans()->with(['details.book', 'details.fine'])->latest('id')->paginate(10);

        return view('student.loans', compact('loans'));
    }

    public function store(Request $request, LoanService $service)
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer'],
            'second_book_id' => ['nullable', 'integer', 'different:book_id'],
            'duration_days' => ['required', 'integer', 'between:1,'.Loan::MAX_DAYS],
        ]);

        $service->request(
            $request->user(),
            array_filter([$data['book_id'], $data['second_book_id'] ?? null]),
            (int) $data['duration_days'],
        );

        return redirect()->route('student.loans.index')->with('success', 'Pengajuan terkirim. Tunggu persetujuan Admin.');
    }
}
