@extends('layouts.app')

@section('content')

<div class="space-y-6 max-w-6xl mx-auto p-4">

    <!-- HEADER -->
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-800">
            📊 Financial Reports
        </h1>
        <p class="text-sm text-gray-500">
            Track parish expenses and financial activity
        </p>
    </div>

    <!-- FILTER -->
    <form method="GET"
          class="bg-white p-4 rounded-xl shadow grid md:grid-cols-3 gap-3">

        <input type="date" name="start_date"
               value="{{ $start }}"
               class="border rounded-xl p-2">

        <input type="date" name="end_date"
               value="{{ $end }}"
               class="border rounded-xl p-2">

        <button class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl p-2">
            Filter
        </button>

    </form>

    <!-- SUMMARY -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-gray-500">Total Expenses</p>
            <p class="text-red-600 text-xl font-bold">
                KES {{ number_format($totalExpenses ?? 0, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-gray-500">Records Count</p>
            <p class="text-blue-600 text-xl font-bold">
                {{ $expenses->count() }}
            </p>
        </div>

    </div>

    <!-- EXPENSES TABLE -->
    <div class="bg-white p-4 rounded-xl shadow overflow-x-auto">

        <h2 class="font-bold mb-3">💸 Expense Records</h2>

        <table class="w-full text-sm">

            <thead class="bg-gray-100 text-gray-700 text-xs uppercase">
                <tr>
                    <th class="p-3 text-left">💰 Amount</th>
                    <th class="p-3 text-left">📅 Date</th>
                    <th class="p-3 text-left">📝 Description</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse($expenses as $expense)

                <tr class="hover:bg-gray-50">
                    <td class="p-3 font-bold text-red-600">
                        KES {{ number_format($expense->amount, 2) }}
                    </td>

                    <td class="p-3">
                        {{ \Carbon\Carbon::parse($expense->date)->format('d M Y') }}
                    </td>

                    <td class="p-3">
                        {{ $expense->description ?? '-' }}
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="3" class="p-6 text-center text-gray-500">
                        No expenses found
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- PDF BUTTON -->
    <a href="{{ route('admin.reports.pdf', ['start_date' => $start, 'end_date' => $end]) }}"
       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl inline-block">
        📄 Download PDF
    </a>

</div>

@endsection