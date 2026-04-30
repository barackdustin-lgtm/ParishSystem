@extends('admin.layouts.app')

@section('content')

<div class="p-6 space-y-6 max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                ✝️ Special Mass Offerings
            </h1>
            <p class="text-sm text-gray-500">
                Record offerings for Mass intentions, thanksgiving, memorials, and special liturgical celebrations
            </p>
        </div>

        <a href="{{ route('admin.offerings.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">
            + New Mass Offering
        </a>

    </div>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-xs text-gray-500">📊 Total Offerings</p>
            <p class="text-xl font-bold text-green-600">
                KES {{ number_format($offerings->sum('amount') ?? 0, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-xs text-gray-500">🕯️ Total Entries</p>
            <p class="text-xl font-bold text-gray-800">
                {{ $offerings->count() }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-xs text-gray-500">⛪ This Month</p>
            <p class="text-xl font-bold text-blue-600">
                KES {{ number_format($offerings->where('created_at', '>=', now()->startOfMonth())->sum('amount') ?? 0, 2) }}
            </p>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">✝️ Type</th>
                    <th class="p-3 text-left">📅 Date</th>
                    <th class="p-3 text-left">👥 Source / Event</th>
                    <th class="p-3 text-left">🕯️ Description</th>
                    <th class="p-3 text-left">💰 Offering</th>
                    <th class="p-3 text-left">📊 Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($offerings as $offering)

                <tr class="border-t hover:bg-gray-50">

                    <!-- TYPE -->
                    <td class="p-3 font-semibold text-gray-800">
                        ✝️ Special Mass Offering
                    </td>

                    <!-- DATE -->
                    <td class="p-3 text-gray-500">
                        {{ \Carbon\Carbon::parse($offering->date)->format('d M Y') }}
                    </td>

                    <!-- SOURCE / EVENT (NEW FIELD) -->
                    <td class="p-3 text-gray-700 font-medium">
                        {{ $offering->source ?? 'Parish Member / Unknown Event' }}
                    </td>

                    <!-- DESCRIPTION -->
                    <td class="p-3 text-gray-600">
                        {{ $offering->intention ?? 'General Mass Intention' }}
                    </td>

                    <!-- OFFERING -->
                    <td class="p-3 text-green-700 font-bold">
                        KES {{ number_format($offering->amount, 2) }}
                    </td>

                    <!-- STATUS -->
                    <td class="p-3">

                        @if($offering->amount >= 1000)
                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                Major Offering
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                                Standard Offering
                            </span>
                        @endif

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-500">
                        ✝️ No Special Mass Offerings recorded yet. Add intentions for Mass celebrations and parish records.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection