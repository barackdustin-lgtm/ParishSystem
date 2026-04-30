@extends('admin.layouts.app')

@section('title', 'Edit Member')

@section('content')

<div class="p-4 max-w-2xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold">✏️ Edit Member</h2>

        <a href="{{ route('admin.members.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg text-sm">
            ← Back
        </a>
    </div>

    <!-- FORM -->
    <form method="POST"
          action="{{ route('admin.members.update', $member->id) }}"
          class="space-y-4 bg-white p-6 rounded-xl shadow">

        @csrf
        @method('PUT')

        <!-- NAME -->
        <div>
            <label class="block font-semibold">Name</label>
            <input type="text"
                   name="name"
                   value="{{ $member->name }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- PHONE -->
        <div>
            <label class="block font-semibold">Phone</label>
            <input type="text"
                   name="phone"
                   value="{{ $member->phone }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- EMAIL -->
        <div>
            <label class="block font-semibold">Email</label>
            <input type="email"
                   name="email"
                   value="{{ $member->email }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- GENDER -->
        <div>
            <label class="block font-semibold">Gender</label>
            <select name="gender" class="w-full border p-2 rounded">

                <option value="">Select Gender</option>

                <option value="Male"
                    {{ $member->gender == 'Male' ? 'selected' : '' }}>
                    Male
                </option>

                <option value="Female"
                    {{ $member->gender == 'Female' ? 'selected' : '' }}>
                    Female
                </option>

            </select>
        </div>

        <!-- DOB -->
        <div>
            <label class="block font-semibold">Date of Birth</label>
            <input type="date"
                   name="dob"
                   value="{{ $member->dob }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- ADDRESS -->
        <div>
            <label class="block font-semibold">Address</label>
            <input type="text"
                   name="address"
                   value="{{ $member->address }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- 🔥 JUMUIA FIX (MISSING BEFORE) -->
        <div>
            <label class="block font-semibold">Small Christian Community (SCC)</label>

            <select name="jumuia_id"
                    class="w-full border p-2 rounded">

                <option value="">-- Select SCC --</option>

                @foreach($jumuia ?? [] as $j)
                    <option value="{{ $j->id }}"
                        {{ $member->jumuia_id == $j->id ? 'selected' : '' }}>
                        {{ $j->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- BUTTON -->
        <button class="bg-green-600 text-white px-4 py-2 rounded w-full">
            Update Member
        </button>

    </form>

</div>

@endsection