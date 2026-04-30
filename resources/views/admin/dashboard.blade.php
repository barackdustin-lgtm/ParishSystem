@extends('admin.layouts.app')

@section('content')

@php
    use Carbon\Carbon;

    // CURRENT MONTH CONTEXT
    $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;

    // SAFE FALLBACKS
    $totalOfferings = $totalOfferings ?? 0;
    $totalTithe = $totalTithe ?? 0;
    $totalJumuiaContributions = $totalJumuiaContributions ?? 0;
    $totalExpenses = $totalExpenses ?? 0;

    $firstMassTotal = $firstMassTotal ?? 0;
    $secondMassTotal = $secondMassTotal ?? 0;

    $jumuia = $jumuia ?? collect();
    $specialOfferings = $specialOfferings ?? collect();
    $jumuiaRates = $jumuiaRates ?? collect();

    // 🔥 JUMUIA VS NON-JUMUIA
    $jumuiaTotal = $jumuiaTotal ?? 0;
    $nonJumuiaTotal = $nonJumuiaTotal ?? 0;
    $highest = $highest ?? 'N/A';

    // MONTHLY CALCULATIONS
    $monthlyIncome = $totalOfferings + $totalTithe + $totalJumuiaContributions;
    $netBalance = $monthlyIncome - $totalExpenses;

    $status = $netBalance >= 0 ? 'healthy' : 'deficit';
@endphp

<div class="p-4 space-y-6 bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                ⛪ Monthly Parish Financial Dashboard
            </h1>
            <p class="text-sm text-gray-500">
                📅 Analysis for {{ Carbon::now()->format('F Y') }}
            </p>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-sm text-gray-500">💰 Offerings</p>
            <h2 class="text-xl font-bold">KES {{ number_format($totalOfferings) }}</h2>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-sm text-gray-500">✝️ Tithes</p>
            <h2 class="text-xl font-bold">KES {{ number_format($totalTithe) }}</h2>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-sm text-gray-500">🏘️ Jumuia Contributions</p>
            <h2 class="text-xl font-bold">KES {{ number_format($totalJumuiaContributions) }}</h2>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-sm text-gray-500">💸 Expenses</p>
            <h2 class="text-xl font-bold">KES {{ number_format($totalExpenses) }}</h2>
        </div>

    </div>

    {{-- 🔥 JUMUIA vs NON-JUMUIA --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-sm text-gray-500">🏘️ Jumuia Members Contributions</p>
            <h2 class="text-xl font-bold text-green-600">
                KES {{ number_format($jumuiaTotal) }}
            </h2>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-sm text-gray-500">👤 Non-Jumuia Contributions</p>
            <h2 class="text-xl font-bold text-blue-600">
                KES {{ number_format($nonJumuiaTotal) }}
            </h2>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-sm text-gray-500">🏆 Highest Group</p>
            <h2 class="text-xl font-bold text-purple-600">
                {{ $highest }}
            </h2>
        </div>

    </div>

    {{-- SUNDAY MASSES --}}
    <div class="bg-white p-4 rounded-xl shadow">
        <h2 class="font-bold mb-3">⛪ Sunday Mass Offerings</h2>

        <ul class="space-y-2 text-sm">
            <li class="flex justify-between">
                <span>First Mass</span>
                <span>KES {{ number_format($firstMassTotal) }}</span>
            </li>

            <li class="flex justify-between">
                <span>Second Mass</span>
                <span>KES {{ number_format($secondMassTotal) }}</span>
            </li>

            <li class="flex justify-between border-t pt-2 font-bold">
                <span>Total</span>
                <span>KES {{ number_format($totalOfferings) }}</span>
            </li>
        </ul>
    </div>

    {{-- SPECIAL OFFERINGS --}}
    <div class="bg-white p-4 rounded-xl shadow">
        <h2 class="font-bold mb-3">🙏 Special Offerings</h2>

        <ul class="space-y-2 text-sm">
            @forelse($specialOfferings as $offer)
                <li class="flex justify-between">
                    <span>{{ $offer->description ?? 'Offering' }}</span>
                    <span>KES {{ number_format($offer->amount) }}</span>
                </li>
            @empty
                <li class="text-gray-400">No records</li>
            @endforelse
        </ul>
    </div>

    {{-- AI INSIGHT --}}
    <div class="bg-white p-5 rounded-2xl shadow">

        <h2 class="font-bold mb-3">🤖 AI Insight</h2>

        @if($status === 'healthy')
            <p class="text-green-600 text-sm">
                ✔ Parish finances are healthy this month.
            </p>
        @else
            <p class="text-red-600 text-sm">
                ⚠ Deficit detected. Review expenses immediately.
            </p>
        @endif

        <div class="mt-2 text-sm">
            Net Balance:
            <span class="font-bold">KES {{ number_format($netBalance) }}</span>
        </div>

    </div>

</div>

@endsection