@extends('admin.layouts.app')

@section('content')

@php
    $totalRules = $pricing->count();
    $totalMonthly = $pricing->sum('monthly_target');
    $totalAnnual = $pricing->sum('annual_target');
@endphp

<div class="p-4 space-y-6 max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                💰 SCC Contribution Pricing (Jumuia Stewardship)
            </h2>

            <p class="text-sm text-gray-500">
                Set standardized parish contribution rates for Small Christian Communities
            </p>
        </div>

        <a href="{{ route('admin.jumuia.pricing.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">
            + Set Pricing
        </a>

    </div>

    <!-- INFO CARD -->
    <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-2xl text-sm text-blue-800">
        📌 Pricing defines SCC contributions towards parish needs like:
        <b>Mass support, Charity, Maintenance, Clergy welfare, and SCC development.</b>
    </div>

    <!-- SUMMARY -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Total Rules</p>
            <p class="text-xl font-bold text-gray-800">{{ $totalRules }}</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Monthly Target</p>
            <p class="text-xl font-bold text-blue-600">
                KES {{ number_format($totalMonthly, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Annual Target</p>
            <p class="text-xl font-bold text-green-600">
                KES {{ number_format($totalAnnual, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Active SCC Pricing</p>
            <p class="text-xl font-bold text-purple-600">{{ $totalRules }}</p>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-x-auto border">

        <table class="w-full text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">🏘️ SCC</th>
                    <th class="p-3 text-left">💰 Monthly Target</th>
                    <th class="p-3 text-left">📅 Annual Target</th>
                    <th class="p-3 text-left">📝 Notes</th>
                    <th class="p-3 text-left">📊 Status</th>
                    <th class="p-3 text-left">⚙️ Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pricing as $p)

                    <tr class="border-t hover:bg-gray-50">

                        <!-- SCC -->
                        <td class="p-3 font-semibold text-gray-800">
                            {{ $p->jumuia->name ?? 'Unknown SCC' }}
                        </td>

                        <!-- MONTHLY -->
                        <td class="p-3 text-blue-700 font-bold">
                            KES {{ number_format($p->monthly_target, 2) }}
                        </td>

                        <!-- ANNUAL -->
                        <td class="p-3 text-green-700 font-bold">
                            KES {{ number_format($p->annual_target, 2) }}
                        </td>

                        <!-- NOTES -->
                        <td class="p-3 text-gray-600">
                            {{ $p->notes ?? '—' }}
                        </td>

                        <!-- STATUS -->
                        <td class="p-3">
                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                Active
                            </span>
                        </td>

                        <!-- ACTIONS -->
                        <td class="p-3 flex gap-2">

                            <a href="{{ route('admin.jumuia.pricing.edit', $p->id) }}"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-xs">
                                Edit
                            </a>

                            <form action="{{ route('admin.jumuia.pricing.destroy', $p->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this pricing rule?')">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-xs">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="p-10 text-center text-gray-500">
                            No SCC pricing rules defined yet.<br>
                            <span class="text-xs">Click “Set Pricing” to start stewardship planning.</span>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection