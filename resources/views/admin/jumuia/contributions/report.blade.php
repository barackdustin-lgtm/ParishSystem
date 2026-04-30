@extends('admin.layouts.app')

@section('content')

@php
    $byScc = $byScc ?? collect();
    $totalAmount = $totalAmount ?? $byScc->flatten()->sum('amount');
    $totalSccs = $byScc->count();
    $totalRecords = $byScc->flatten()->count();
    $avgPerScc = $totalSccs ? $totalAmount / $totalSccs : 0;
@endphp

<div class="p-6 max-w-6xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                📊 SCC Contributions Report Dashboard
            </h2>

            <p class="text-sm text-gray-500">
                Parish financial accountability per Small Christian Community (Jumuia)
            </p>
        </div>

        <div class="flex gap-2">

            <a href="{{ route('admin.contributions.index') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm">
                ← Back
            </a>

            <a href="{{ route('admin.contributions.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm">
                + Add Contribution
            </a>

        </div>

    </div>

    <!-- ANALYTICS CARDS -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Total SCCs</p>
            <p class="text-xl font-bold text-gray-800">{{ $totalSccs }}</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Total Contributions</p>
            <p class="text-xl font-bold text-green-700">
                KES {{ number_format($totalAmount, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Total Records</p>
            <p class="text-xl font-bold text-blue-600">{{ $totalRecords }}</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Average per SCC</p>
            <p class="text-xl font-bold text-purple-600">
                KES {{ number_format($avgPerScc, 2) }}
            </p>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">⛪ SCC Name</th>
                    <th class="p-3 text-left">👥 Members</th>
                    <th class="p-3 text-left">💰 Total Contributions</th>
                    <th class="p-3 text-left">📊 Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($byScc as $sccId => $items)

                    @php
                        $sccName = $items->first()->jumuia->name ?? 'Unknown SCC';
                        $total = $items->sum('amount');
                        $members = $items->pluck('member_id')->unique()->count();

                        $avg = $items->count() ? $total / $items->count() : 0;
                    @endphp

                    <tr class="border-t hover:bg-gray-50">

                        <td class="p-3 font-semibold text-gray-800">
                            ⛪ {{ $sccName }}
                        </td>

                        <td class="p-3 text-blue-700 font-bold">
                            {{ $members }}
                        </td>

                        <td class="p-3 text-green-700 font-bold">
                            KES {{ number_format($total, 2) }}
                        </td>

                        <td class="p-3">

                            @if($total >= 50000)
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                    High Performing SCC
                                </span>
                            @elseif($total >= 10000)
                                <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                                    Moderate Giving
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-700">
                                    Needs Growth
                                </span>
                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            ⛪ No SCC contribution data available yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection