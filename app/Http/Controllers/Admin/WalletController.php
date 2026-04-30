<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    // DASHBOARD
    public function index()
    {
        $wallet = Wallet::first();

        $income = Transaction::where('type', 'income')->sum('amount');
        $expense = Transaction::where('type', 'expense')->sum('amount');

        $transactions = Transaction::latest()->take(20)->get();

        return view('admin.wallet.index', compact(
            'wallet',
            'income',
            'expense',
            'transactions'
        ));
    }

    // ADD INCOME
    public function addIncome(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'category' => 'required',
            'description' => 'nullable'
        ]);

        Transaction::create([
            'type' => 'income',
            'category' => $request->category,
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => now()
        ]);

        $wallet = Wallet::first();
        $wallet->increment('balance', $request->amount);

        return back()->with('success', 'Income added to wallet');
    }

    // ADD EXPENSE
    public function addExpense(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'category' => 'required',
            'description' => 'nullable'
        ]);

        Transaction::create([
            'type' => 'expense',
            'category' => $request->category,
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => now()
        ]);

        $wallet = Wallet::first();
        $wallet->decrement('balance', $request->amount);

        return back()->with('success', 'Expense recorded');
    }
}