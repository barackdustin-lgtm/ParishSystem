<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sunday Offerings Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
        }

        .header p {
            margin: 2px;
            font-size: 11px;
            color: #555;
        }

        .report-title {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
            font-weight: bold;
        }

        .date {
            text-align: right;
            font-size: 11px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f3f3f3;
        }

        .total {
            margin-top: 10px;
            text-align: right;
            font-weight: bold;
            font-size: 13px;
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature hr {
            margin-top: 40px;
        }

        /* PRINT BUTTON (hidden when printing) */
        .print-btn {
            margin-bottom: 10px;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- PRINT BUTTON -->
    <div class="print-btn">
        <button onclick="window.print()"
                style="padding:8px 15px; background:#16a34a; color:white; border:none; border-radius:5px;">
            🖨️ Print Report
        </button>
    </div>

    <!-- CHURCH HEADER -->
    <div class="header">
        <h1>⛪ Your Parish Name</h1>
        <p>P.O Box XXX - City</p>
        <p>Phone: 07XXXXXXXX</p>
    </div>

    <!-- REPORT TITLE -->
    <div class="report-title">
        Sunday Offerings Report
    </div>

    <!-- DATE -->
    <div class="date">
        Generated on: {{ date('d M Y') }}
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>Amount (KES)</th>
                <th>Date</th>
                <th>Description</th>
                <th>Mass Session</th>
            </tr>
        </thead>

        <tbody>
            @foreach($offerings as $offering)
                <tr>
                    <td>{{ number_format($offering->amount, 2) }}</td>
                    <td>{{ \Carbon\Carbon::parse($offering->date)->format('d M Y') }}</td>
                    <td>{{ $offering->description ?? '-' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $offering->mass_session ?? 'N/A')) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- TOTAL -->
    <div class="total">
        Total Collection: KES {{ number_format($total, 2) }}
    </div>

    <!-- SIGNATURES -->
    <div class="footer">

        <div class="signature">
            <hr>
            <p>Prepared By</p>
        </div>

        <div class="signature">
            <hr>
            <p>Accountant</p>
        </div>

        <div class="signature">
            <hr>
            <p>Parish Priest</p>
        </div>

    </div>

</body>
</html>