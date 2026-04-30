@extends('admin.layouts.app')

@section('content')

<div class="p-6 space-y-6 max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="bg-white p-5 rounded-2xl shadow">

        <h1 class="text-2xl font-bold text-gray-800">
            ⛪ Parish Jumuia Contribution Dashboard
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Catholic Small Christian Communities (SCC) financial stewardship report
        </p>

    </div>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <div class="bg-green-50 border border-green-100 p-4 rounded-xl">
            <p class="text-xs text-gray-500">Total Contributions</p>
            <p class="text-2xl font-bold text-green-700">
                KES {{ number_format($total, 2) }}
            </p>
        </div>

        <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl">
            <p class="text-xs text-gray-500">Active SCC Groups</p>
            <p class="text-2xl font-bold text-blue-700">
                {{ $jumuiaStats->count() }}
            </p>
        </div>

        <div class="bg-purple-50 border border-purple-100 p-4 rounded-xl">
            <p class="text-xs text-gray-500">Top Performing SCC</p>
            <p class="text-lg font-bold text-purple-700">
                {{ $jumuiaStats->first()['name'] ?? 'N/A' }}
            </p>
        </div>

        <div class="bg-orange-50 border border-orange-100 p-4 rounded-xl">
            <p class="text-xs text-gray-500">Parish Status</p>
            <p class="text-lg font-bold text-orange-600">
                Stable Growth
            </p>
        </div>

    </div>

    <!-- RANKING SECTION -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <!-- SECTION HEADER -->
        <div class="p-4 border-b">
            <h2 class="text-lg font-bold text-gray-800">
                📊 SCC Financial Performance Ranking
            </h2>
            <p class="text-sm text-gray-500">
                Ordered by total contributions
            </p>
        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3 text-left">🏘️ Jumuia</th>
                        <th class="p-3 text-left">💰 Total Contributions</th>
                        <th class="p-3 text-left">📄 Transactions</th>
                        <th class="p-3 text-left">📈 Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($jumuiaStats as $stat)

                    <tr class="border-t hover:bg-gray-50">

                        <!-- NAME -->
                        <td class="p-3 font-semibold text-gray-800">
                            {{ $stat['name'] }}
                        </td>

                        <!-- TOTAL -->
                        <td class="p-3 font-bold text-green-700">
                            KES {{ number_format($stat['total'], 2) }}
                        </td>

                        <!-- COUNT -->
                        <td class="p-3 text-gray-600">
                            {{ $stat['count'] }} offerings
                        </td>

                        <!-- STATUS -->
                        <td class="p-3">

                            @if($loop->first)
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    🏆 Top Parish SCC
                                </span>

                            @elseif($stat['total'] >= 10000)
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">
                                    Strong Community
                                </span>

                            @elseif($stat['total'] >= 5000)
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                    Growing SCC
                                </span>

                            @else
                                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs">
                                    Needs Support
                                </span>
                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            No SCC financial records available
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- FOOTER INSIGHT -->
    <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl text-sm text-gray-700">

        <strong>📌 Parish Insight:</strong>

        The highest contributing SCC is
        <span class="font-bold text-blue-700">
            {{ $jumuiaStats->first()['name'] ?? 'N/A' }}
        </span>,
        indicating strong stewardship and active participation in parish development.

    </div>

</div>

@endsection