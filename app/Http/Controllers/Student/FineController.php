<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use Illuminate\Http\Request;

class FineController extends Controller
{
    public function __invoke(Request $request)
    {
        $fines = Fine::with('loanDetail.book')
            ->whereHas('loanDetail.loan', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest('id')->paginate(10);

        return view('student.fines', compact('fines'));
    }
}
