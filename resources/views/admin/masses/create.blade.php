@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Create Mass</h2>

<form method="POST" action="{{ route('admin.masses.store') }}" class="space-y-3">
    @csrf

    <input type="text" name="name" placeholder="Mass Name"
           class="w-full border p-2 rounded">

    <input type="time" name="time"
           class="w-full border p-2 rounded">

    <textarea name="description" placeholder="Description"
              class="w-full border p-2 rounded"></textarea>

    <button class="bg-green-600 text-white px-4 py-2 rounded">
        Save
    </button>
</form>

@endsection