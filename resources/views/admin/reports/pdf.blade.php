<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Parish Financial Report</title>

    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        h1 { text-align: center; }
        h3 { background: #f3f4f6; padding: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; font-size: 12px; }
    </style>
</head>
<body>

<h1>Parish Financial Report</h1>

<p>
    Period:
    {{ $start ?? 'All' }} to {{ $end ?? 'All' }}
</p>

<h3>Summary</h3>
<p>Total Income: KES {{ number_format($totalIncome, 2) }}</p>
<p>Total Expenses: KES {{ number_format($totalExpenses, 2) }}</p>
<p>Net: KES {{ number_format($totalIncome - $totalExpenses, 2) }}</p>

<h3>Fund Balances</h3>
<table>
    <tr>
        <th>Fund</th>
        <th>Balance</th>
    </tr>
    @foreach($funds as $fund)
    <tr>
        <td>{{ $fund->name }}</td>
        <td>KES {{ number_format($fund->balance, 2) }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>