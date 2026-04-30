<!DOCTYPE html>
<html>
<head>
    <title>SCC Contributions Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f3f3f3; }
    </style>
</head>
<body>

<h2>⛪ SCC CONTRIBUTIONS REPORT</h2>

<p><strong>Total Contributions:</strong> KES {{ number_format($totalAmount ?? 0, 2) }}</p>

<table>
    <thead>
        <tr>
            <th>Member</th>
            <th>SCC</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @foreach($contributions as $c)
            <tr>
                <td>{{ $c->member->name ?? 'Unknown' }}</td>
                <td>{{ $c->jumuia->name ?? 'N/A' }}</td>
                <td>KES {{ number_format($c->amount, 2) }}</td>
                <td>{{ $c->date }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>