@extends('admin.layouts.app')

@section('content')

<div class="p-6 space-y-6">

    <h1 class="text-2xl font-bold">📦 System Backups</h1>

    <a href="{{ route('admin.backup.export') }}"
       class="bg-green-600 text-white px-4 py-2 rounded-xl">
        ➕ Create Backup
    </a>

    <div class="bg-white p-4 rounded-xl shadow">

        @foreach($backups as $b)
            <div class="flex justify-between border-b py-2">

                <div>
                    <p class="font-bold">{{ $b['name'] }}</p>
                    <p class="text-xs text-gray-500">
                        {{ $b['size'] }} | {{ $b['time'] }}
                    </p>
                </div>

                <div class="flex gap-2">

                    <a href="{{ route('admin.backup.restore', $b['name']) }}"
                       class="bg-blue-600 text-white px-3 py-1 rounded">
                        Restore
                    </a>

                    <a href="{{ route('admin.backup.delete', $b['name']) }}"
                       class="bg-red-600 text-white px-3 py-1 rounded">
                        Delete
                    </a>

                </div>

            </div>
        @endforeach

    </div>

</div>

@endsection