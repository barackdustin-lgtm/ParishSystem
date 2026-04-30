<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Parish Expense Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 5px;
        }

        .meta {
            text-align: center;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .summary {
            padding: 10px;
            border: 1px solid #000;
            margin-bottom: 15px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 12px;
        }

        th {
            background: #f0f0f0;
        }

        .category-title {
            margin-top: 20px;
            font-weight: bold;
            background: #eee;
            padding: 5px;
        }

        @page {
            size: A4;
            margin: 15mm;
        }
    </style>
</head>

<body>

<h1>Parish Expense Report</h1>

<div class="meta">
    Catholic Church Financial Statement<br>
    @if($from && $to)
        Period: {{ $from }} → {{ $to }}
    @else
        Period: All Time
    @endif
</div>

<div class="summary">
    <strong>Total Expenses:</strong> KES {{ number_format($total, 2) }}
</div>

<!-- CATEGORY BREAKDOWN -->
@foreach($grouped as $category => $items)

    <div class="category-title">
        @switch($category)
            @case('liturgical')
                🏛️ Liturgical Expenses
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
                ⚪ Other Expenses
        @endswitch
    </div>

    <table>
        <tr>
            <th>Sub Category</th>
            <th>Amount</th>
            <th>Description</th>
            <th>Date</th>
            <th>Method</th>
        </tr>

        @foreach($items as $expense)
        <tr>
            <td>{{ $expense->sub_category ?? '-' }}</td>
            <td>{{ number_format($expense->amount, 2) }}</td>
            <td>{{ $expense->description }}</td>
            <td>{{ $expense->date }}</td>
            <td>{{ ucfirst($expense->payment_method) }}</td>
        </tr>
        @endforeach

    </table>

@endforeach

</body>
</html>