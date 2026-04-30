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

        <!-- EXPORT PDF -->
        <a href="{{ route('admin.tithes.report.pdf', request()->all()) }}"
           class="bg-green-600 text-white px-4 py-2 rounded">
            Export PDF
        </a>

        <!-- PRINT BUTTON -->
        <button type="button"
                onclick="window.print()"
                class="bg-gray-700 text-white px-4 py-2 rounded">
            Print
        </button>

    </form>

    <!-- TOTAL -->
    <div class="bg-white p-3 rounded shadow mb-4">
        <strong>Total Tithe:</strong> KES {{ number_format($total ?? 0, 2) }}
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">

        <table class="w-full text-sm border">

            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2 text-left">Member</th>
                    <th class="border p-2 text-left">Jumuia</th>
                    <th class="border p-2 text-left">Amount</th>
                    <th class="border p-2 text-left">Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tithes as $tithe)
                    <tr class="border-t">

                        <td class="border p-2">
                            {{ $tithe->member->name ?? 'Anonymous' }}
                        </td>

                        <td class="border p-2">
                            {{ $tithe->member->jumuia->name ?? '— No Jumuia —' }}
                        </td>

                        <td class="border p-2 text-green-700 font-bold">
                            KES {{ number_format($tithe->amount, 2) }}
                        </td>

                        <td class="border p-2">
                            {{ $tithe->date }}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center p-4 text-gray-500">
                            No tithe records found
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection