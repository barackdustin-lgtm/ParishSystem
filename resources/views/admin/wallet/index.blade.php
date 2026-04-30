@extends('admin.layouts.app')

@section('content')

<div class="p-6 space-y-6 max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="bg-white p-5 rounded-2xl shadow">
        <h1 class="text-2xl font-bold">💰 Church Wallet</h1>
        <p class="text-gray-500">Central parish financial system</p>
    </div>

    <!-- SUMMARY -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-green-50 p-4 rounded-xl">
            <p>Total Income</p>
            <h2 class="text-xl font-bold text-green-700">
                KES {{ number_format($income, 2) }}
            </h2>
        </div>

        <div class="bg-red-50 p-4 rounded-xl">
            <p>Total Expenses</p>
            <h2 class="text-xl font-bold text-red-700">
                KES {{ number_format($expense, 2) }}
            </h2>
        </div>

        <div class="bg-blue-50 p-4 rounded-xl">
            <p>Wallet Balance</p>
            <h2 class="text-xl font-bold text-blue-700">
                KES {{ number_format($wallet->balance ?? 0, 2) }}
            </h2>
        </div>

    </div>

    <!-- RECENT TRANSACTIONS -->
    <div class="bg-white p-4 rounded-xl shadow">

        <h2 class="font-bold mb-3">Recent Transactions</h2>

        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th class="text-left p-2">Type</th>
                    <th class="text-left p-2">Category</th>
                    <th class="text-left p-2">Amount</th>
                    <th class="text-left p-2">Date</th>
                </tr>
            </thead>

            <tbody>

                @foreach($transactions as $t)
                <tr class="border-b">

                    <td class="p-2">
                        <span class="{{ $t->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ ucfirst($t->type) }}
                        </span>
                    </td>

                    <td class="p-2">{{ $t->category }}</td>

                    <td class="p-2 font-bold">
                        KES {{ number_format($t->amount, 2) }}
                    </td>

                    <td class="p-2">{{ $t->date }}</td>

                </tr>
                @endforeach

            </tbody>
        </table>

    </div>

</div>

@endsection