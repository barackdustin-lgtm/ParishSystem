@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-6">

    <h2 class="text-xl font-bold">Expense Breakdown</h2>

    <canvas id="expenseChart"></canvas>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('expenseChart');

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: {!! json_encode($data->pluck('name')) !!},
        datasets: [{
            data: {!! json_encode($data->pluck('expenses_sum_amount')) !!}
        }]
    }
});
</script>

@endsection