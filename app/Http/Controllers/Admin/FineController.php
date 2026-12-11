<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\PaymentStatus;
use App\Models\Fine;
use Illuminate\Http\Request;

class FineController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->string('status');

        $fines = Fine::with(['loanDetail.book', 'loanDetail.loan.user'])
            ->when(PaymentStatus::tryFrom($status), fn ($q, $value) => $q->where('payment_status', $value))
            ->latest('id')->paginate(10)->withQueryString();

        return view('admin.fines', compact('fines', 'status'));
    }

    public function pay(Fine $fine)
    {
        // Hanya yang belum dibayar, supaya paid_at tidak tertimpa.
        Fine::whereKey($fine->id)->where('payment_status', PaymentStatus::Unpaid)
            ->update(['payment_status' => PaymentStatus::Paid, 'paid_at' => now()]);

        return back()->with('success', 'Denda ditandai lunas.');
    }
}
