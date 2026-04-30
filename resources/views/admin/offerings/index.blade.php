@extends('admin.layouts.app')

@section('content')

@php
    $totalAmount = $offerings->sum('amount');

    $firstMassTotal = $offerings->where('mass_session', 'first_mass')->sum('amount');
    $secondMassTotal = $offerings->where('mass_session', 'second_mass')->sum('amount');
    $specialMassTotal = $offerings->where('type', 'special')->sum('amount');

    $todayAmount = $offerings->where('date', now()->toDateString())->sum('amount');
    $avgAmount = $offerings->count() ? $totalAmount / $offerings->count() : 0;
@endphp

<div class="bg-white p-6 rounded-2xl shadow space-y-5">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

        <div>
            <h1 class="text-xl font-bold text-gray-800">
                ⛪ Parish Offerings Register
            </h1>
            <p class="text-sm text-gray-500">
                Catholic Mass offerings, special intentions & weekly collections
            </p>
        </div>

        <div class="flex gap-2 flex-wrap">

            <a href="{{ route('admin.offerings.create') }}"
               class="bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700">
                + Add Offering
            </a>

            <a href="{{ route('admin.offerings.export.pdf') }}"
               class="bg-red-600 text-white px-4 py-2 rounded-xl hover:bg-red-700">
                📄 Export PDF
            </a>

            <button onclick="window.print()"
                    class="bg-gray-800 text-white px-4 py-2 rounded-xl hover:bg-black">
                🖨️ Print
            </button>

        </div>

    </div>

    <!-- SUMMARY -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        <div class="bg-white p-3 rounded-xl shadow">
            <p class="text-xs text-gray-500">Total</p>
            <p class="font-bold text-green-700">KES {{ number_format($totalAmount, 2) }}</p>
        </div>

        <div class="bg-white p-3 rounded-xl shadow">
            <p class="text-xs text-gray-500">First Mass</p>
            <p class="font-bold text-blue-700">KES {{ number_format($firstMassTotal, 2) }}</p>
        </div>

        <div class="bg-white p-3 rounded-xl shadow">
            <p class="text-xs text-gray-500">Second Mass</p>
            <p class="font-bold text-purple-700">KES {{ number_format($secondMassTotal, 2) }}</p>
        </div>

        <div class="bg-white p-3 rounded-xl shadow">
            <p class="text-xs text-gray-500">Special Mass</p>
            <p class="font-bold text-orange-600">KES {{ number_format($specialMassTotal, 2) }}</p>
        </div>

    </div>

    <!-- SEARCH + FILTER + DATE FILTER -->
    <div class="flex flex-col md:flex-row gap-3">

        <!-- SEARCH -->
        <form method="GET" class="flex-1 flex gap-2">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search offering type, intention, amount..."
                   class="w-full p-2 border rounded-xl">

            <button class="bg-gray-800 text-white px-4 rounded-xl">
                Search
            </button>
        </form>

        <!-- FILTER -->
        <form method="GET" class="flex gap-2 flex-wrap">

            <select name="type" class="p-2 border rounded-xl">
                <option value="">All Types</option>
                <option value="sunday" {{ request('type')=='sunday'?'selected':'' }}>Sunday Mass</option>
                <option value="special" {{ request('type')=='special'?'selected':'' }}>Special Mass</option>
                <option value="weekday" {{ request('type')=='weekday'?'selected':'' }}>Weekday Mass</option>
            </select>

            <select name="mass_session" class="p-2 border rounded-xl">
                <option value="">All Sessions</option>
                <option value="first_mass" {{ request('mass_session')=='first_mass'?'selected':'' }}>First Mass</option>
                <option value="second_mass" {{ request('mass_session')=='second_mass'?'selected':'' }}>Second Mass</option>
            </select>

            <input type="date"
                   name="from"
                   value="{{ request('from') }}"
                   class="p-2 border rounded-xl">

            <input type="date"
                   name="to"
                   value="{{ request('to') }}"
                   class="p-2 border rounded-xl">

            <button class="bg-blue-600 text-white px-4 rounded-xl">
                Filter
            </button>

        </form>

    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">

        <table class="w-full text-sm min-w-[750px]">

            <thead>
                <tr class="border-b bg-gray-50 text-gray-700">
                    <th class="text-left p-2">⛪ Type</th>
                    <th class="text-left p-2">🕯️ Mass Session</th>

                    <!-- 🆕 INTENTION ADDED -->
                    <th class="text-left p-2">🙏 Intention</th>

                    <th class="text-left p-2">💰 Amount</th>

                    <!-- ONLY ONE DATE (kept clean) -->
                    <th class="text-left p-2">📅 Date</th>

                    <th class="text-left p-2">⚙️ Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($offerings as $offering)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-2">
                        @switch($offering->type)

                            @case('sunday')
                                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-semibold">
                                    ⛪ Sunday Mass
                                </span>
                                @break

                            @case('special')
                                <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded text-xs font-semibold">
                                    ✨ Special Mass
                                </span>
                                @break

                            @case('weekday')
                                <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs font-semibold">
                                    📖 Weekday Mass
                                </span>
                                @break

                            @default
                                <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                    {{ ucfirst($offering->type ?? 'Unknown') }}
                                </span>

                        @endswitch
                    </td>

                    <td class="p-2">

                        @if($offering->mass_session === 'first_mass')
                            <span class="text-blue-600 font-semibold">🕯️ First Mass</span>

                        @elseif($offering->mass_session === 'second_mass')
                            <span class="text-purple-600 font-semibold">🕯️ Second Mass</span>

                        @elseif($offering->type === 'special')
                            <span class="text-orange-600 font-semibold">✨ Special Mass</span>

                        @else
                            <span class="text-gray-400">—</span>
                        @endif

                    </td>

                    <!-- 🆕 INTENTION FIELD -->
                    <td class="p-2 text-gray-600">
                        {{ $offering->intention ?? '—' }}
                    </td>

                    <td class="p-2 font-semibold text-green-700">
                        KES {{ number_format($offering->amount ?? 0, 2) }}
                    </td>

                    <td class="p-2 text-gray-700">
                        {{ $offering->date ? \Carbon\Carbon::parse($offering->date)->format('d M Y') : '—' }}
                    </td>

                    <td class="p-2">

                        <div class="flex gap-3">

                            <a href="{{ route('admin.offerings.edit', $offering->id) }}"
                               class="text-blue-600 hover:underline">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.offerings.destroy', $offering->id) }}"
                                  onsubmit="return confirm('Delete this offering?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 hover:underline">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center p-6 text-gray-500">
                        ⛪ No offerings recorded yet
                    </td>
                </tr>

                @endforelse

            </tbody>

            <!-- TOTALS -->
            <tfoot>
                <tr class="bg-gray-100 font-bold">
                    <td class="p-2">TOTAL</td>
                    <td></td>
                    <td></td>
                    <td class="p-2 text-green-700">KES {{ number_format($totalAmount, 2) }}</td>
                    <td colspan="2"></td>
                </tr>

                <tr class="bg-blue-50 font-semibold">
                    <td class="p-2">FIRST MASS TOTAL</td>
                    <td></td>
                    <td></td>
                    <td class="p-2 text-blue-700">KES {{ number_format($firstMassTotal, 2) }}</td>
                    <td colspan="2"></td>
                </tr>

                <tr class="bg-purple-50 font-semibold">
                    <td class="p-2">SECOND MASS TOTAL</td>
                    <td></td>
                    <td></td>
                    <td class="p-2 text-purple-700">KES {{ number_format($secondMassTotal, 2) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>

        </table>

    </div>

</div>

@endsection