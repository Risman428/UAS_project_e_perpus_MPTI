<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\LoanStatus;
use App\Models\LoanDetail;
use App\Services\ReturnService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->string('q'));

        $details = LoanDetail::with(['book', 'loan.user'])
            ->whereNull('returned_at')
            ->whereHas('loan', fn ($q) => $q->where('status', LoanStatus::Borrowed)
                ->when($search !== '', fn ($w) => $w->whereHas('user', fn ($u) => $u
                    ->where(fn ($x) => $x->where('name', 'like', "%{$search}%")->orWhere('username', 'like', "%{$search}%")))))
            ->paginate(10)->withQueryString();

        return view('admin.returns', compact('details', 'search'));
    }

    public function store(Request $request, LoanDetail $detail, ReturnService $service)
    {
        $data = $request->validate(['returned_at' => ['required', 'date']]);

        $fine = $service->process($detail, Carbon::parse($data['returned_at'])->startOfDay());

        $message = $fine
            ? 'Buku dikembalikan. Denda Rp'.number_format($fine->amount, 0, ',', '.').' dicatat.'
            : 'Buku dikembalikan tepat waktu.';

        return back()->with('success', $message);
    }
}
