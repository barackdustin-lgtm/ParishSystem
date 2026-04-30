@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-4">
    <h2 class="text-xl font-bold">Mass Types</h2>

    <a href="{{ route('admin.masses.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded">
        + Add Mass
    </a>
</div>

<table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Name</th>
            <th class="p-2">Time</th>
            <th class="p-2">Description</th>
            <th class="p-2">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($masses as $mass)
        <tr class="border-t">
            <td class="p-2">{{ $mass->name }}</td>
            <td class="p-2">{{ $mass->time }}</td>
            <td class="p-2">{{ $mass->description }}</td>

            <td class="p-2 flex gap-2">
                <a href="{{ route('admin.masses.edit', $mass->id) }}"
                   class="bg-blue-500 text-white px-2 py-1 rounded">
                    Edit
                </a>

                <form method="POST" action="{{ route('admin.masses.destroy', $mass->id) }}">
                    @csrf
                    @method('DELETE')

                    <button class="bg-red-500 text-white px-2 py-1 rounded">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection