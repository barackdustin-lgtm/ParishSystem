@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">
        <h1 class="text-xl md:text-2xl font-bold">Parish Expenses</h1>

        <a href="{{ route('admin.expenses.create') }}"
           class="bg-red-600 text-white px-4 py-2 rounded-xl text-center">
            + Add Expense
        </a>
    </div>

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Category</th>
                    <th class="p-3 text-left">Sub Category</th>
                    <th class="p-3 text-left">Amount</th>
                    <th class="p-3 text-left">Description</th>
                    <th class="p-3 text-left">Payment Method</th>
                    <th class="p-3 text-left">Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($expenses as $expense)
                    <tr class="border-t">

                        <!-- CATEGORY (CATHOLIC STRUCTURE) -->
                        <td class="p-3 font-semibold">
                            @switch($expense->category)
                                @case('liturgical')
                                    🏛️ Liturgical
                                    @break

                                @case('maintenance')
                                    🏗️ Church Maintenance
                                    @break

                                @case('clergy')
                                    👨‍⚕️ Clergy Support
                                    @break

                                @case('events')
                                    🎉 Pastoral Events
                                    @break

                                @case('administration')
                                    📚 Administration
                                    @break

                                @case('charity')
                                    🤝 Charity / Social Work
                                    @break

                                @case('jumuia')
                                    🏘️ Jumuia Support
                                    @break

                                @default
                                    ⚪ Other
                            @endswitch
                        </td>

                        <!-- SUB CATEGORY -->
                        <td class="p-3 text-gray-700">
                            {{ $expense->sub_category ?? '-' }}
                        </td>

                        <!-- AMOUNT -->
                        <td class="p-3 text-red-600 font-bold">
                            KES {{ number_format($expense->amount, 2) }}
                        </td>

                        <!-- DESCRIPTION -->
                        <td class="p-3">
                            {{ $expense->description }}
                        </td>

                        <!-- PAYMENT METHOD -->
                        <td class="p-3">
                            @switch($expense->payment_method)
                                @case('cash')
                                    💵 Cash
                                    @break

                                @case('mpesa')
                                    📱 M-Pesa
                                    @break

                                @case('bank')
                                    🏦 Bank
                                    @break

                                @default
                                    -
                            @endswitch
                        </td>

                        <!-- DATE -->
                        <td class="p-3">
                            {{ $expense->date }}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            No parish expenses recorded yet
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection