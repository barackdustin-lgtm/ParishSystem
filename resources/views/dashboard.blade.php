@extends('layouts.app')

@section('content')

<div class="p-4 space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
            📊 Financial Dashboard
        </h1>
        <p class="text-gray-500 text-sm">
            Overview of church finances
        </p>
    </div>

    <!-- CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        <!-- TOTAL FUNDS -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-700 text-white p-5 rounded-2xl shadow-lg">
            <h2 class="text-sm opacity-80">Total Funds</h2>
            <p class="text-3xl font-bold mt-2">
                KES {{ number_format($totalFunds ?? 0, 2) }}
            </p>
        </div>

        <!-- TOTAL INCOME -->
        <div class="bg-gradient-to-r from-green-500 to-green-700 text-white p-5 rounded-2xl shadow-lg">
            <h2 class="text-sm opacity-80">Total Income</h2>
            <p class="text-3xl font-bold mt-2">
                KES {{ number_format($totalIncome ?? 0, 2) }}
            </p>
        </div>

        <!-- EXPENSES -->
        <div class="bg-gradient-to-r from-red-500 to-red-700 text-white p-5 rounded-2xl shadow-lg">
            <h2 class="text-sm opacity-80">Expenses</h2>
            <p class="text-3xl font-bold mt-2">
                KES {{ number_format($totalExpenses ?? 0, 2) }}
            </p>
        </div>

    </div>

    <!-- QUICK STATS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="bg-white p-5 rounded-2xl shadow">
            <h3 class="font-semibold text-gray-700 mb-2">Net Balance</h3>
            <p class="text-2xl font-bold text-gray-900">
                KES {{ number_format(($totalIncome - $totalExpenses) ?? 0, 2) }}
            </p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow">
            <h3 class="font-semibold text-gray-700 mb-2">Financial Status</h3>

            @php
                $balance = ($totalIncome - $totalExpenses) ?? 0;
            @endphp

            <p class="text-lg font-bold
                {{ $balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ $balance >= 0 ? 'Stable' : 'Deficit' }}
            </p>
        </div>

    </div>

</div>

@endsection