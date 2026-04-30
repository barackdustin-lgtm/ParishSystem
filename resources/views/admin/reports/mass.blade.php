@extends('layouts.app')

@section('content')

<div class="p-4 md:p-6 space-y-6">

    <!-- HEADER -->
    <div class="bg-white p-4 rounded-xl shadow">
        <h2 class="text-xl font-bold text-gray-800">
            {{ $mass ?? 'All Masses' }} Report
        </h2>

        <p class="text-green-600 font-bold mt-2">
            Total: KES {{ number_format($total, 2) }}
        </p>
    </div>

    <!-- FILTER -->
    <form method="GET" class="bg-white p-4 rounded-xl shadow flex flex-col md:flex-row gap-3">

        <select name="mass" class="border p-2 rounded-xl w-full md:w-1/3">
            <option value="">All Masses</option>
            @foreach($masses as $m)
                <option value="{{ $m }}" {{ $mass == $m ? 'selected' : '' }}>
                    {{ $m }}
                </option>
            @endforeach
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded-xl w-full md:w-auto">
            Filter
        </button>

    </form>

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-left">Mass</th>
                    <th class="p-3 text-left">Amount</th>
                </tr>
            </thead>

            <tbody>

                @forelse($incomes as $income)

                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3">
                            {{ $income->date }}
                        </td>

                        <td class="p-3 font-semibold text-gray-700">
                            {{ $income->mass }}
                        </td>

                        <td class="p-3 text-green-600 font-bold">
                            KES {{ number_format($income->amount, 2) }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="p-6 text-center text-gray-500">
                            No income found for this mass
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection