@extends('admin.layouts.app')

@section('content')

<div class="p-6 space-y-6 max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                ⛪ Sunday Mass Offering Register
            </h1>

            <p class="text-sm text-gray-500">
                Record and monitor offerings collected during Sunday Mass
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.offerings.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">
                + Record Sunday Offering
            </a>

            <!-- EXPORT PDF -->
            <a href="{{ route('admin.offerings.export.pdf') }}"
               class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl shadow">
                📄 Export PDF
            </a>
        </div>

    </div>

    <!-- FILTER + SEARCH -->
    <div class="bg-white p-4 rounded-2xl shadow flex flex-col md:flex-row gap-3 md:items-center">

        <form method="GET" class="flex-1 flex gap-2">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="🔍 Search by intention or amount..."
                   class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-green-500">

            <button class="bg-gray-800 text-white px-4 rounded-xl">
                Search
            </button>

        </form>

        <form method="GET" class="flex gap-2">

            <select name="mass_session" class="p-3 border rounded-xl">
                <option value="">All Masses</option>
                <option value="first_mass" {{ request('mass_session')=='first_mass' ? 'selected' : '' }}>
                    First Mass
                </option>
                <option value="second_mass" {{ request('mass_session')=='second_mass' ? 'selected' : '' }}>
                    Second Mass
                </option>
            </select>

            <input type="date"
                   name="date"
                   value="{{ request('date') }}"
                   class="p-3 border rounded-xl">

            <button class="bg-blue-600 text-white px-4 rounded-xl">
                Filter
            </button>

        </form>

    </div>

    <!-- SUMMARY -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Total Sunday Collections</p>
            <p class="text-xl font-bold text-green-700">
                KES {{ number_format($offerings->sum('amount'), 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">First Mass Total</p>
            <p class="text-xl font-bold text-blue-600">
                KES {{ number_format($offerings->where('mass_session','first_mass')->sum('amount'), 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Second Mass Total</p>
            <p class="text-xl font-bold text-purple-600">
                KES {{ number_format($offerings->where('mass_session','second_mass')->sum('amount'), 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Total Entries</p>
            <p class="text-xl font-bold text-gray-800">
                {{ $offerings->count() }}
            </p>
        </div>

    </div>

    <!-- FIRST MASS -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="bg-blue-50 px-4 py-3 border-b flex justify-between items-center">
            <h2 class="font-semibold text-blue-700">
                🕯️ First Mass 
            </h2>

            <!-- ✅ TOTAL DISPLAY -->
            <div class="text-sm font-bold text-blue-800">
                Total: KES {{ number_format($offerings->where('mass_session','first_mass')->sum('amount'), 2) }}
            </div>
        </div>

        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">💰 Total</th>
                    <th class="p-3 text-left">💵 Cash</th>
                    <th class="p-3 text-left">🏦 Bank</th>
                    <th class="p-3 text-left">📱 M-Pesa</th>
                    <th class="p-3 text-left">📅 Date</th>
                    <th class="p-3 text-left">📝 Intention</th>
                </tr>
            </thead>

            <tbody>

                @forelse($offerings->where('mass_session','first_mass') as $offering)

                <tr class="border-t hover:bg-gray-50">

                    <td class="p-3 font-bold text-green-700">
                        KES {{ number_format($offering->amount, 2) }}
                    </td>

                    <td class="p-3">
                        KES {{ number_format($offering->cash ?? 0, 2) }}
                    </td>

                    <td class="p-3">
                        KES {{ number_format($offering->bank ?? 0, 2) }}
                    </td>

                    <td class="p-3">
                        KES {{ number_format($offering->mpesa ?? 0, 2) }}
                    </td>

                    <td class="p-3 text-gray-600">
                        {{ \Carbon\Carbon::parse($offering->date)->format('d M Y') }}
                    </td>

                    <td class="p-3 text-gray-500">
                        {{ $offering->description ?? '—' }}
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-400">
                        No First Mass offerings recorded
                    </td>
                </tr>
                @endforelse

            </tbody>

            <!-- ✅ FOOT TOTALS -->
            <tfoot class="bg-gray-50 font-semibold">
                <tr>
                    <td class="p-3 text-green-700">
                        KES {{ number_format($offerings->where('mass_session','first_mass')->sum('amount'), 2) }}
                    </td>
                    <td class="p-3">
                        KES {{ number_format($offerings->where('mass_session','first_mass')->sum('cash'), 2) }}
                    </td>
                    <td class="p-3">
                        KES {{ number_format($offerings->where('mass_session','first_mass')->sum('bank'), 2) }}
                    </td>
                    <td class="p-3">
                        KES {{ number_format($offerings->where('mass_session','first_mass')->sum('mpesa'), 2) }}
                    </td>
                    <td colspan="2" class="p-3 text-gray-500">Totals</td>
                </tr>
            </tfoot>

        </table>

    </div>

    <!-- SECOND MASS -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="bg-purple-50 px-4 py-3 border-b flex justify-between items-center">
            <h2 class="font-semibold text-purple-700">
                🕯️ Second Mass
            </h2>

            <!-- ✅ TOTAL DISPLAY -->
            <div class="text-sm font-bold text-purple-800">
                Total: KES {{ number_format($offerings->where('mass_session','second_mass')->sum('amount'), 2) }}
            </div>
        </div>

        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">💰 Total</th>
                    <th class="p-3 text-left">💵 Cash</th>
                    <th class="p-3 text-left">🏦 Bank</th>
                    <th class="p-3 text-left">📱 M-Pesa</th>
                    <th class="p-3 text-left">📅 Date</th>
                    <th class="p-3 text-left">📝 Intention</th>
                </tr>
            </thead>

            <tbody>

                @forelse($offerings->where('mass_session','second_mass') as $offering)

                <tr class="border-t hover:bg-gray-50">

                    <td class="p-3 font-bold text-green-700">
                        KES {{ number_format($offering->amount, 2) }}
                    </td>

                    <td class="p-3">
                        KES {{ number_format($offering->cash ?? 0, 2) }}
                    </td>

                    <td class="p-3">
                        KES {{ number_format($offering->bank ?? 0, 2) }}
                    </td>

                    <td class="p-3">
                        KES {{ number_format($offering->mpesa ?? 0, 2) }}
                    </td>

                    <td class="p-3 text-gray-600">
                        {{ \Carbon\Carbon::parse($offering->date)->format('d M Y') }}
                    </td>

                    <td class="p-3 text-gray-500">
                        {{ $offering->description ?? '—' }}
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-400">
                        No Second Mass offerings recorded
                    </td>
                </tr>
                @endforelse

            </tbody>

            <!-- ✅ FOOT TOTALS -->
            <tfoot class="bg-gray-50 font-semibold">
                <tr>
                    <td class="p-3 text-green-700">
                        KES {{ number_format($offerings->where('mass_session','second_mass')->sum('amount'), 2) }}
                    </td>
                    <td class="p-3">
                        KES {{ number_format($offerings->where('mass_session','second_mass')->sum('cash'), 2) }}
                    </td>
                    <td class="p-3">
                        KES {{ number_format($offerings->where('mass_session','second_mass')->sum('bank'), 2) }}
                    </td>
                    <td class="p-3">
                        KES {{ number_format($offerings->where('mass_session','second_mass')->sum('mpesa'), 2) }}
                    </td>
                    <td colspan="2" class="p-3 text-gray-500">Totals</td>
                </tr>
            </tfoot>

        </table>

    </div>

</div>

@endsection