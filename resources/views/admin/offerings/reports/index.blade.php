@extends('admin.layouts.app')

@section('content')

<div class="bg-white p-6 rounded-2xl shadow">

    <h1 class="text-xl font-bold mb-4">📊 Offerings Report</h1>

    <!-- FILTER -->
    <form method="GET" class="flex gap-2 mb-4">
        <input type="date" name="from" class="border p-2 rounded">
        <input type="date" name="to" class="border p-2 rounded">

        <button class="bg-green-600 text-white px-4 rounded">
            Filter
        </button>

        <a href="{{ route('admin.offerings.reports.print', request()->all()) }}"
           class="bg-blue-600 text-white px-4 rounded">
            Print
        </a>

        <a href="{{ route('admin.offerings.reports.pdf', request()->all()) }}"
           class="bg-red-600 text-white px-4 rounded">
            PDF
        </a>
    </form>

    <!-- TOTAL -->
    <div class="bg-green-100 p-4 rounded mb-4">
        <strong>Total: KES {{ number_format($total, 2) }}</strong>
    </div>

    <!-- TABLE -->
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b">
                <th class="p-2">Type</th>
                <th class="p-2">Amount</th>
                <th class="p-2">Date</th>
            </tr>
        </thead>

        <tbody>
            @foreach($offerings as $o)
            <tr class="border-b">
                <td class="p-2 capitalize">{{ $o->type }}</td>
                <td class="p-2">KES {{ number_format($o->amount, 2) }}</td>
                <td class="p-2">{{ $o->date }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection