@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-6">

    <h2 class="text-xl font-bold">
        Monthly Report ({{ $month }}/{{ $year }})
    </h2>

    <!-- SUMMARY -->
    <div class="grid grid-cols-2 gap-4">

        <div class="bg-green-100 p-4 rounded-xl">
            Income: KES {{ number_format($incomeTotal, 2) }}
        </div>

        <div class="bg-red-100 p-4 rounded-xl">
            Expenses: KES {{ number_format($expenseTotal, 2) }}
        </div>

    </div>

    <!-- NET -->
    <div class="bg-blue-100 p-4 rounded-xl">
        Net: KES {{ number_format($incomeTotal - $expenseTotal, 2) }}
    </div>

</div>

@endsection