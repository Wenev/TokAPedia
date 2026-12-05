<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $transactions = $request->user()->transactions()->orderBy("id", "desc")->paginate(10);

        return view("transactions.index", ["transactions" => $transactions]);
    }

    public function show(Request $request, Transaction $transaction): View
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);

        return view("transactions.show", ["transaction" => $transaction->load("details")]);
    }
}
