<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\LoanStatus;
use App\Models\Loan;
use App\Services\LoanService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->string('status');
        $search = trim($request->string('q'));

        $loans = Loan::with(['user', 'details.book'])
            ->when($status === 'terlambat', fn ($q) => $q->where('status', LoanStatus::Borrowed)->whereDate('due_date', '<', today()))
            ->when(LoanStatus::tryFrom($status), fn ($q, $value) => $q->where('status', $value))
            ->when($search !== '', fn ($q) => $q->whereHas('user', fn ($u) => $u
                ->where('name', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")))
            ->latest('id')->paginate(10)->withQueryString();

        return view('admin.loans', compact('loans', 'status', 'search'));
    }

    public function approve(Request $request, Loan $loan, LoanService $service)
    {
        $service->approve($loan, $request->user());

        return back()->with('success', 'Pengajuan disetujui. Stok sudah dikurangi.');
    }

    public function reject(Request $request, Loan $loan, LoanService $service)
    {
        $data = $request->validate(
            ['rejection_reason' => ['required', 'string', 'max:500']],
            ['rejection_reason.required' => 'Isi alasan penolakan.'],
        );

        $service->reject($loan, $request->user(), $data['rejection_reason']);

        return back()->with('success', 'Pengajuan ditolak.');
    }
}
