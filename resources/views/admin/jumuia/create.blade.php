@extends('admin.layouts.app')

@section('content')

<div class="p-6 max-w-3xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="bg-white p-5 rounded-2xl shadow border">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            🏘️ Create Small Christian Community
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Register a new Jumuia for parish spiritual organization, contribution tracking, and pastoral grouping
        </p>
    </div>

    <!-- FORM -->
    <form action="{{ route('admin.jumuia.store') }}" method="POST"
          class="bg-white p-6 rounded-2xl shadow space-y-5 border">

        @csrf

        <!-- JUMUIA NAME -->
        <div>
            <label class="text-sm font-semibold text-gray-700">
                🏷️ Jumuia Name <span class="text-red-500">*</span>
            </label>

            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-green-600"
                   placeholder="e.g. St. Peter SCC / Holy Family Jumuia"
                   required>
        </div>

        <!-- LEADER (NOW WRITABLE TEXT INPUT) -->
        <div>
            <label class="text-sm font-semibold text-gray-700">
                👤 Jumuia Leader
            </label>

            <input type="text"
                   name="leader_name"
                   value="{{ old('leader_name') }}"
                   class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-green-600"
                   placeholder="Enter leader name manually">
        </div>

        <!-- LOCATION -->
        <div>
            <label class="text-sm font-semibold text-gray-700">
                📍 Location / Parish Area
            </label>

            <input type="text"
                   name="location"
                   value="{{ old('location') }}"
                   class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-green-600"
                   placeholder="e.g. Westlands / Kangemi / Village 1">
        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="text-sm font-semibold text-gray-700">
                📝 Description (Optional)
            </label>

            <textarea name="description"
                      rows="4"
                      class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-green-600"
                      placeholder="Add pastoral notes, leadership info, or meeting schedule...">{{ old('description') }}</textarea>
        </div>

        <!-- STATUS -->
        <div>
            <label class="text-sm font-semibold text-gray-700">
                📊 Status
            </label>

            <select name="status"
                    class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-green-600">

                <option value="active" {{ old('status','active') == 'active' ? 'selected' : '' }}>
                    🟢 Active
                </option>

                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                    🔴 Inactive
                </option>

            </select>
        </div>

        <!-- BUTTONS -->
        <div class="flex justify-between items-center pt-4 border-t">

            <a href="{{ route('admin.jumuia.index') }}"
               class="text-gray-600 hover:text-gray-900">
                ← Back to Jumuia List
            </a>

            <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-xl shadow font-semibold">
                💾 Save Jumuia
            </button>

        </div>

    </form>

</div>

@endsection