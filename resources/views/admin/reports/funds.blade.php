@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-4">

    <h2 class="text-xl font-bold">Fund Performance</h2>

    <table class="w-full border">

        <tr class="bg-gray-100">
            <th class="border p-2">Fund</th>
            <th class="border p-2">Income</th>
            <th class="border p-2">Expenses</th>
            <th class="border p-2">Balance</th>
        </tr>

        @foreach($funds as $fund)
        <tr>
            <td class="border p-2">{{ $fund->name }}</td>
            <td class="border p-2">{{ $fund->incomes->sum('amount') }}</td>
            <td class="border p-2">{{ $fund->expenses->sum('amount') }}</td>
            <td class="border p-2">
                {{ $fund->incomes->sum('amount') - $fund->expenses->sum('amount') }}
            </td>
        </tr>
        @endforeach

    </table>

</div>

@endsection