@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-4">

    <h2 class="text-xl font-bold">Yearly Report ({{ $year }})</h2>

    <p>Total Income: {{ $incomes->sum('amount') }}</p>
    <p>Total Expenses: {{ $expenses->sum('amount') }}</p>
    <p>Net: {{ $incomes->sum('amount') - $expenses->sum('amount') }}</p>

</div>

@endsection