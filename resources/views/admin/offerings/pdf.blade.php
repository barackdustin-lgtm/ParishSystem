<!DOCTYPE html>
<html>
<head>
    <title>Offerings Report</title>
</head>
<body>

<h2>Sunday Offerings Report</h2>

<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>Amount</th>
        <th>Date</th>
        <th>Description</th>
    </tr>

    @foreach($offerings as $offering)
    <tr>
        <td>KES {{ number_format($offering->amount, 2) }}</td>
        <td>{{ $offering->date }}</td>
        <td>{{ $offering->description }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>