@extends('admin.layouts.app')

@section('content')

<div class="p-4">

    <h2 class="text-xl font-bold mb-4">Tithe Report</h2>

    <!-- FILTER -->
    <form method="GET" class="flex gap-2 mb-4">

        <input type="date" name="from" value="{{ request('from') }}" class="border p-2 rounded">
        <input type="date" name="to" value="{{ request('to') }}" class="border p-2 rounded">

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Filter
        </button>

        <a href="{{ route('admin.tithes.report.pdf', request()->all()) }}"
           class="bg-green-600 text-white px-4 py-2 rounded">
            Export PDF
        </a>

    </form>

    <!-- TOTAL -->
    <div class="bg-white p-3 rounded shadow mb-4">
        <strong>Total Tithe:</strong> KES {{ number_format($total ?? 0, 2) }}
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full border">

            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Member</th>
                    <th class="border p-2">Amount</th>
                    <th class="border p-2">Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tithes as $tithe)
                    <tr>
                        <td class="border p-2">
                            {{ $tithe->member->name ?? 'Anonymous' }}
                        </td>
                        <td class="border p-2">
                            {{ number_format($tithe->amount, 2) }}
                        </td>
                        <td class="border p-2">
                            {{ $tithe->date }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center p-4 text-gray-500">
                            No tithe records found
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection