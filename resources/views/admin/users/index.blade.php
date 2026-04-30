@extends('admin.layouts.app')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">👤 Users</h1>

        <a href="{{ route('admin.users.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded-xl">
            + Add User
        </a>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Role</th>
                    <th class="p-3 text-left">Password</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                <tr class="border-t">

                    <td class="p-3 font-semibold">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>

                    <td class="p-3">
                        <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <td class="p-3 text-gray-500">
                        {{ $user->plain_password ?? '••••••' }}
                    </td>

                    <td class="p-3 space-x-2">

                        <a href="{{ route('admin.users.edit', $user->id) }}"
                           class="text-green-600 underline">
                            Edit
                        </a>

                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 underline"
                                    onclick="return confirm('Delete user?')">
                                Delete
                            </button>
                        </form>

                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>

@endsection