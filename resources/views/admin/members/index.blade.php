@extends('admin.layouts.app')

@section('title', 'Parish Members')

@section('content')

<div class="p-4 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                ⛪ Parish Members Directory
            </h2>
            <p class="text-sm text-gray-500">
                Manage all registered parish members and their Small Christian Communities (SCC)
            </p>
        </div>

        <div class="flex gap-2">

            <a href="{{ route('admin.members.export') }}"
               class="bg-green-600 text-white px-4 py-2 rounded-xl shadow hover:bg-green-700">
                ⬇ Export
            </a>

            <a href="{{ route('admin.members.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-xl shadow hover:bg-blue-700">
                + Add Member
            </a>

        </div>

    </div>

    <!-- SEARCH BAR -->
    <form method="GET"
          class="bg-white p-3 rounded-xl shadow flex flex-col md:flex-row gap-2">

        <input type="text"
               name="search"
               placeholder="Search member name or phone..."
               value="{{ request('search') }}"
               class="border rounded-lg px-3 py-2 w-full">

        <!-- SCC FILTER -->
        <select name="jumuia" class="border rounded-lg px-3 py-2">

            <option value="">All SCCs</option>

            @foreach($jumuia ?? [] as $j)
                <option value="{{ $j->id }}"
                    {{ request('jumuia') == $j->id ? 'selected' : '' }}>
                    {{ $j->name }}
                </option>
            @endforeach

        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Search
        </button>

    </form>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-x-auto">

        <table class="w-full text-sm min-w-[700px]">

            <thead class="bg-gray-100 text-left text-gray-700">
                <tr>
                    <th class="p-3">👤 Name</th>
                    <th class="p-3">📞 Phone</th>
                    <th class="p-3">⛪ Jumuia (SCC)</th>
                    <th class="p-3">📊 Status</th>
                    <th class="p-3">⚙ Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($members as $member)

                <tr class="border-t hover:bg-gray-50">

                    <!-- NAME -->
                    <td class="p-3 font-semibold text-gray-800">
                        {{ $member->name }}
                    </td>

                    <!-- PHONE -->
                    <td class="p-3 text-gray-700">
                        {{ $member->phone ?? 'N/A' }}
                    </td>

                    <!-- JUMUIA -->
                    <td class="p-3 text-blue-700 font-medium">
                        {{ optional($member->jumuia)->name ?? 'Not Assigned' }}
                    </td>

                    <!-- STATUS -->
                    <td class="p-3">
                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                            Active Parish Member
                        </span>
                    </td>

                    <!-- ACTIONS -->
                    <td class="p-3 flex gap-3">

                        <a href="{{ route('admin.members.show', $member->id) }}"
                           class="text-blue-600 hover:underline">
                            View
                        </a>

                        <a href="{{ route('admin.members.edit', $member->id) }}"
                           class="text-green-600 hover:underline">
                            Edit
                        </a>

                        <form action="{{ route('admin.members.destroy', $member->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this member?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="text-red-600 hover:underline">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5" class="text-center p-6 text-gray-400">
                        No parish members found
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection