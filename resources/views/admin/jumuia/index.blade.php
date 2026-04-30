@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                🏘️ Small Christian Communities (Jumuia)
            </h2>

            <p class="text-sm text-gray-500">
                Parish-based SCC units for spiritual growth, fellowship, and stewardship contributions
            </p>
        </div>

        <a href="{{ route('admin.jumuia.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">
            + Add Jumuia
        </a>

    </div>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Total Jumuia</p>
            <p class="text-xl font-bold text-gray-800">
                {{ $jumuia->count() }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Active SCCs</p>
            <p class="text-xl font-bold text-green-600">
                {{ $jumuia->count() }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Parish Growth Units</p>
            <p class="text-xl font-bold text-blue-600">
                {{ $jumuia->sum('members_count') ?? 0 }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow text-center">
            <p class="text-xs text-gray-500">Avg Members per SCC</p>
            <p class="text-xl font-bold text-purple-600">
                {{ $jumuia->count() ? round($jumuia->sum('members_count') / $jumuia->count()) : 0 }}
            </p>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">🏘️ Jumuia Name</th>
                    <th class="p-3 text-left">📍 Location</th>
                    <th class="p-3 text-left">👥 Members</th>
                    <th class="p-3 text-left">👨‍⚖️ Leader</th>
                    <th class="p-3 text-left">📞 Contact</th>
                    <th class="p-3 text-left">⚙️ Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($jumuia as $j)

                <tr class="border-t hover:bg-gray-50">

                    <!-- NAME -->
                    <td class="p-3 font-semibold text-gray-800">
                        {{ $j->name }}
                    </td>

                    <!-- LOCATION -->
                    <td class="p-3 text-gray-700">
                        📍 {{ $j->location ?? 'No Location Set' }}
                    </td>

                    <!-- MEMBERS -->
                    <td class="p-3 text-green-700 font-bold">
                        {{ $j->members_count ?? 0 }}
                    </td>

                    <!-- LEADER (SAFE FIX) -->
                    <td class="p-3 text-gray-700">
                        👨‍⚖️ {{ optional($j->leader)->name ?? 'Not Assigned' }}
                    </td>

                    <!-- PHONE -->
                    <td class="p-3 text-gray-700">
                        📞 {{ $j->phone ?? 'No Phone' }}
                    </td>

                    <!-- ACTIONS -->
                    <td class="p-3 flex gap-2">

                        <a href="{{ route('admin.jumuia.edit', $j->id) }}"
                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-xs">
                            Edit
                        </a>

                        <a href="{{ route('admin.jumuia.dashboard') }}"
                           class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-xs">
                            Contributions
                        </a>

                        <form action="{{ route('admin.jumuia.destroy', $j->id) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this SCC? This affects parish records.')">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-xs">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-500">
                        No Small Christian Communities registered yet.
                        <br>
                        <span class="text-xs">
                            Create SCC units to organize parish members spiritually and financially.
                        </span>
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection