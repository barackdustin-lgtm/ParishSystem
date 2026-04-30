@extends('admin.layouts.app')

@section('title', 'Add Parish Member')

@section('content')

<div class="p-4 max-w-2xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                ⛪ Register New Parish Member
            </h2>
            <p class="text-sm text-gray-500">
                Add a new Catholic faithful into the parish registry system
            </p>
        </div>

        <a href="{{ route('admin.members.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg text-sm">
            ← Back
        </a>

    </div>

    <!-- FORM CARD -->
    <form action="{{ route('admin.members.store') }}"
          method="POST"
          class="bg-white p-6 rounded-2xl shadow space-y-5">

        @csrf

        <!-- PERSONAL INFO -->
        <div class="space-y-3">

            <h3 class="font-semibold text-gray-700 border-b pb-2">
                👤 Personal Information
            </h3>

            <input type="text"
                   name="name"
                   placeholder="Full Name (e.g. John Kamau)"
                   class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                   required>

            <input type="text"
                   name="phone"
                   placeholder="Phone Number"
                   class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">

            <select name="gender"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">

                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>

            </select>

        </div>

        <!-- CHURCH INFO -->
        <div class="space-y-3 pt-2">

            <h3 class="font-semibold text-gray-700 border-b pb-2">
                ⛪ Parish Assignment
            </h3>

            <!-- JUMUIA -->
            <select name="jumuia_id"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200">

                <option value="">-- Select Small Christian Community (SCC) --</option>

                @foreach($jumuia ?? [] as $j)
                    <option value="{{ $j->id }}">
                        {{ $j->name }}
                    </option>
                @endforeach

            </select>

            <textarea name="address"
                      placeholder="Home Address / Village / Estate"
                      rows="3"
                      class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"></textarea>

        </div>

        <!-- ACTION BUTTON -->
        <div class="pt-2">

            <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl shadow font-semibold">
                + Register Member
            </button>

        </div>

    </form>

    <!-- FOOTER NAV -->
    <a href="{{ route('admin.members.index') }}"
       class="block text-center bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-xl">
        ← Return to Members Directory
    </a>

</div>

@endsection