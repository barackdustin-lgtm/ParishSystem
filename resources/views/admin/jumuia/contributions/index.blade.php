@extends('admin.layouts.app')

@section('content')

@php
    $total = $contributions->sum('amount');
    $count = $contributions->count();
    $avg = $count ? $total / $count : 0;

    $top = $contributions->sortByDesc('amount')->first();
    $today = $contributions->where('date', now()->toDateString())->sum('amount');

    $insight = "Stable Giving";

    if($avg > 1000 && $count > 10){
        $insight = "High Stewardship Engagement ⛪";
    } elseif($avg < 300){
        $insight = "Low Parish Participation ⚠️";
    }
@endphp

<div class="p-3 md:p-6 max-w-7xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="bg-white p-4 md:p-6 rounded-2xl shadow border-l-8 border-green-700">

        <div class="flex flex-col gap-4">

            <div>
                <h2 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center gap-2">
                    ⛪ Parish Stewardship Contributions
                </h2>

                <p class="text-xs md:text-sm text-gray-500 mt-1">
                    “Each one must give as he has decided in his heart” — 2 Corinthians 9:7
                </p>
            </div>

            {{-- BUTTONS STACK ON MOBILE --}}
            <div class="flex flex-col md:flex-row gap-2">

                <a href="{{ route('admin.contributions.create') }}"
                   class="bg-green-700 text-white px-4 py-2 rounded-xl shadow font-semibold text-center">
                    + Record Contribution
                </a>

                <button onclick="window.print()"
                        class="bg-gray-700 text-white px-4 py-2 rounded-xl shadow">
                    🖨️ Print
                </button>

                <a href="{{ route('admin.contributions.pdf') }}"
                   class="bg-red-600 text-white px-4 py-2 rounded-xl shadow text-center">
                    📄 PDF
                </a>

            </div>

        </div>

    </div>

    {{-- ANALYTICS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

        <div class="bg-white p-4 rounded-2xl shadow border">
            <p class="text-xs text-gray-500">Total Giving</p>
            <p class="text-lg md:text-xl font-bold text-green-700">
                KES {{ number_format($total, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow border">
            <p class="text-xs text-gray-500">Average Giving</p>
            <p class="text-lg md:text-xl font-bold text-purple-600">
                KES {{ number_format($avg, 2) }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow border">
            <p class="text-xs text-gray-500">Parish Insight (AI)</p>
            <p class="text-sm font-bold text-gray-800">
                {{ $insight }}
            </p>
        </div>

    </div>

    {{-- TOP CONTRIBUTOR --}}
    @if($top)
    <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-xl text-sm">
        <strong>🔥 Top Contributor:</strong>
        {{ $top->member->name ?? 'Unknown' }}
        gave
        <span class="font-bold">KES {{ number_format($top->amount, 2) }}</span>
        in SCC
        {{ $top->member->jumuia->name ?? 'N/A' }}
    </div>
    @endif

    {{-- FILTER (STACKED ON MOBILE) --}}
    <form method="GET"
          class="bg-white p-4 rounded-2xl shadow flex flex-col gap-3 border">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="🔍 Search member or SCC..."
               class="border rounded-xl px-3 py-2 w-full">

        <input type="date"
               name="from"
               value="{{ request('from') }}"
               class="border rounded-xl px-3 py-2 w-full">

        <input type="date"
               name="to"
               value="{{ request('to') }}"
               class="border rounded-xl px-3 py-2 w-full">

        <select name="jumuia_id"
                class="border rounded-xl px-3 py-2 w-full">

            <option value="">All SCC (Jumuia)</option>

            @foreach(\App\Models\Jumuia::orderBy('name')->get() as $j)
                <option value="{{ $j->id }}"
                    {{ request('jumuia_id') == $j->id ? 'selected' : '' }}>
                    {{ $j->name }}
                </option>
            @endforeach

        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded-xl">
            Filter
        </button>

    </form>

    {{-- TABLE (MOBILE SAFE SCROLL) --}}
    <div class="bg-white rounded-2xl shadow border overflow-x-auto">

        <table class="min-w-[700px] w-full text-sm">

            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="p-3 text-left">👤 Member</th>
                    <th class="p-3 text-left">⛪ SCC</th>
                    <th class="p-3 text-left">💰 Amount</th>
                    <th class="p-3 text-left">📅 Date</th>
                    <th class="p-3 text-left">📊 Category</th>
                    <th class="p-3 text-left">⚙️ Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse($contributions as $c)

                <tr class="hover:bg-gray-50">

                    <td class="p-3 font-semibold">
                        {{ $c->member->name ?? 'Unknown' }}
                        <div class="text-xs text-gray-500">
                            {{ $c->member->phone ?? '' }}
                        </div>
                    </td>

                    <td class="p-3">
                        ⛪ {{ $c->member->jumuia->name ?? 'No SCC' }}
                    </td>

                    <td class="p-3 font-bold text-green-700">
                        KES {{ number_format($c->amount, 2) }}
                    </td>

                    <td class="p-3">
                        {{ \Carbon\Carbon::parse($c->date)->format('d M Y') }}
                    </td>

                    <td class="p-3">
                        @if($c->amount >= 1000)
                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                Major
                            </span>
                        @elseif($c->amount >= 500)
                            <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                                Regular
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-700">
                                Small
                            </span>
                        @endif
                    </td>

                    <td class="p-3 flex flex-col md:flex-row gap-2">

                        <a href="{{ route('admin.contributions.edit', $c->id) }}"
                           class="bg-blue-600 text-white px-3 py-1 rounded-lg text-xs text-center">
                            Edit
                        </a>

                        <form action="{{ route('admin.contributions.destroy', $c->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-600 text-white px-3 py-1 rounded-lg text-xs w-full">
                                Delete
                            </button>
                        </form>

                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="6" class="p-10 text-center text-gray-500">
                        No contributions recorded yet
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection