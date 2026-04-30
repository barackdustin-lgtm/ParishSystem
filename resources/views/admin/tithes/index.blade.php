@extends('admin.layouts.app')

@section('content')

<div class="p-6 space-y-6 max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                💝 Tithe Collection Register
            </h1>
            <p class="text-sm text-gray-500">
                Parish tithe ledger, member contributions, and Jumuia tracking
            </p>
        </div>

        <a href="{{ route('admin.tithes.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">
            + Record Tithe
        </a>

    </div>

    <!-- FILTERS -->
    <form method="GET" class="bg-white p-4 rounded-xl shadow grid grid-cols-1 md:grid-cols-5 gap-3">

        <!-- SEARCH -->
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search member / note / jumuia..."
               class="p-2 border rounded-xl">

        <!-- JUMUIA FILTER -->
        <select name="jumuia_id" class="p-2 border rounded-xl">
            <option value="">All Jumuia</option>
            @foreach($jumuiaList ?? [] as $j)
                <option value="{{ $j->id }}" {{ request('jumuia_id') == $j->id ? 'selected' : '' }}>
                    {{ $j->name }}
                </option>
            @endforeach
        </select>

        <!-- PAYMENT TYPE FILTER -->
        <select name="payment_type" class="p-2 border rounded-xl">
            <option value="">All Payments</option>
            <option value="cash" {{ request('payment_type') == 'cash' ? 'selected' : '' }}>Cash</option>
            <option value="bank" {{ request('payment_type') == 'bank' ? 'selected' : '' }}>Bank</option>
            <option value="mpesa" {{ request('payment_type') == 'mpesa' ? 'selected' : '' }}>M-Pesa</option>
        </select>

        <!-- FROM DATE -->
        <input type="date"
               name="from"
               value="{{ request('from') }}"
               class="p-2 border rounded-xl">

        <!-- TO DATE -->
        <input type="date"
               name="to"
               value="{{ request('to') }}"
               class="p-2 border rounded-xl">

        <button class="bg-blue-600 text-white rounded-xl px-4">
            Filter
        </button>

    </form>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-xs text-gray-500">📊 Total Tithe</p>
            <p class="text-xl font-bold text-green-600">
                KES {{ number_format($filteredTotal ?? 0, 0) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-xs text-gray-500">👤 Total Records</p>
            <p class="text-xl font-bold text-gray-800">
                {{ $tithes->count() }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p class="text-xs text-gray-500">⛪ Top Jumuia</p>
            <p class="text-xl font-bold text-blue-600">
                {{ $topJumuia->name ?? '—' }}
            </p>
        </div>

    </div>

    <!-- ANALYTICS DASHBOARD -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <div class="bg-gradient-to-r from-green-500 to-green-700 text-white p-4 rounded-xl shadow">
            <p class="text-xs opacity-80">💵 Total Cash</p>
            <p class="text-xl font-bold">
                KES {{ number_format($filteredCash ?? 0, 0) }}
            </p>
        </div>

        <div class="bg-gradient-to-r from-blue-500 to-blue-700 text-white p-4 rounded-xl shadow">
            <p class="text-xs opacity-80">🏦 Total Bank</p>
            <p class="text-xl font-bold">
                KES {{ number_format($filteredBank ?? 0, 0) }}
            </p>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-purple-700 text-white p-4 rounded-xl shadow">
            <p class="text-xs opacity-80">📱 M-Pesa</p>
            <p class="text-xl font-bold">
                KES {{ number_format($filteredMpesa ?? 0, 0) }}
            </p>
        </div>

        <div class="bg-gradient-to-r from-gray-700 to-gray-900 text-white p-4 rounded-xl shadow">
            <p class="text-xs opacity-80">📊 Average</p>
            <p class="text-xl font-bold">
                KES {{ number_format($tithes->count() ? $filteredTotal / $tithes->count() : 0, 0) }}
            </p>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">👤 Member</th>
                    <th class="p-3 text-left">⛪ Jumuia</th>
                    <th class="p-3 text-left">💰 Amount</th>
                    <th class="p-3 text-left">💵 Cash</th>
                    <th class="p-3 text-left">🏦 Bank</th>
                    <th class="p-3 text-left">📱 M-Pesa</th>
                    <th class="p-3 text-left">📅 Date</th>
                    <th class="p-3 text-left">📝 Note</th>
                    <th class="p-3 text-left">⚙️ Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($tithes as $tithe)

                <tr class="border-t hover:bg-gray-50">

                    <td class="p-3 font-semibold">
                        {{ $tithe->member->name ?? 'Unknown' }}
                    </td>

                    <td class="p-3">
                        {{ $tithe->member->jumuia->name ?? '—' }}
                    </td>

                    <td class="p-3 font-bold text-green-700">
                        KES {{ number_format($tithe->amount ?? 0, 0) }}
                    </td>

                    <td class="p-3">{{ number_format($tithe->cash ?? 0, 0) }}</td>
                    <td class="p-3">{{ number_format($tithe->bank ?? 0, 0) }}</td>
                    <td class="p-3">{{ number_format($tithe->mpesa ?? 0, 0) }}</td>

                    <td class="p-3">
                        {{ \Carbon\Carbon::parse($tithe->date)->format('d M Y') }}
                    </td>

                    <td class="p-3 text-gray-500">
                        {{ $tithe->description ?? '—' }}
                    </td>

                    <td class="p-3 flex gap-3">

                        <a href="{{ route('admin.tithes.edit', $tithe->id) }}"
                           class="text-blue-600 font-medium">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('admin.tithes.destroy', $tithe->id) }}"
                              onsubmit="return confirm('Delete?')">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 font-medium">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="9" class="p-6 text-center text-gray-500">
                        No records found.
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection