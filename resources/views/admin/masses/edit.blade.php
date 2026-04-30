@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-6 max-w-3xl mx-auto">

    <!-- HEADER -->
    <div class="flex flex-col gap-2">

        <h2 class="text-2xl font-bold text-gray-800">
            ✝️ Edit Holy Mass Schedule
        </h2>

        <p class="text-sm text-gray-500">
            Update Mass details such as time, name, or description
        </p>

    </div>

    <!-- FORM CARD -->
    <div class="bg-white p-6 rounded-2xl shadow space-y-4">

        <form method="POST" action="{{ route('admin.masses.update', $mass->id) }}" class="space-y-4">

            @csrf
            @method('PUT')

            <!-- MASS NAME -->
            <div>
                <label class="text-sm font-medium text-gray-700">Mass Name</label>
                <input type="text"
                       name="name"
                       value="{{ $mass->name }}"
                       class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">
            </div>

            <!-- TIME -->
            <div>
                <label class="text-sm font-medium text-gray-700">Mass Time</label>
                <input type="time"
                       name="time"
                       value="{{ $mass->time }}"
                       class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">
            </div>

            <!-- DESCRIPTION -->
            <div>
                <label class="text-sm font-medium text-gray-700">Description</label>
                <textarea name="description"
                          rows="4"
                          class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">{{ $mass->description }}</textarea>
            </div>

            <!-- BUTTONS -->
            <div class="flex justify-between items-center pt-2">

                <a href="{{ route('admin.masses.index') }}"
                   class="text-gray-600 hover:underline">
                    ← Back
                </a>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl shadow">
                    Update Mass
                </button>

            </div>

        </form>

    </div>

</div>

@endsection