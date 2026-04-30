@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-6">

    <!-- HEADER -->
    <div class="bg-white p-4 rounded-xl shadow">
        <h2 class="text-2xl font-bold">{{ $member->name }}</h2>

        <p class="text-gray-600">
            Member No: {{ $member->member_number }}
        </p>

        <p class="text-gray-600">
            Phone: {{ $member->phone ?? 'N/A' }}
        </p>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-green-100 p-4 rounded-xl shadow">
            <h3 class="text-sm text-gray-600">Total Contributions</h3>
            <p class="text-xl font-bold">
                KES {{ number_format($totalContributions, 2) }}
            </p>
        </div>

        <div class="bg-blue-100 p-4 rounded-xl shadow">
            <h3 class="text-sm text-gray-600">Total Transactions</h3>
            <p class="text-xl font-bold">
                {{ $member->incomes->count() }}
            </p>
        </div>

        <div class="bg-yellow-100 p-4 rounded-xl shadow">
            <h3 class="text-sm text-gray-600">Last Contribution</h3>
            <p class="text-xl font-bold">
                {{ optional($member->incomes->last())->date ?? 'No data' }}
            </p>
        </div>

    </div>

    <!-- CONTRIBUTION HISTORY -->
    <div class="bg-white p-4 rounded-xl shadow">

        <h3 class="text-lg font-bold mb-3">Contribution History</h3>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Date</th>
                    <th class="border p-2">Type</th>
                    <th class="border p-2">Amount</th>
                    <th class="border p-2">Fund</th>
                </tr>
            </thead>

            <tbody>
                @forelse($member->incomes as $income)
                <tr>
                    <td class="border p-2">{{ $income->date }}</td>

                    <td class="border p-2">
                        {{ $income->incomeType->name ?? 'N/A' }}
                    </td>

                    <td class="border p-2">
                        KES {{ number_format($income->amount, 2) }}
                    </td>

                    <td class="border p-2">
                        {{ $income->fund->name ?? 'N/A' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center p-3 text-gray-500">
                        No contributions yet
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection