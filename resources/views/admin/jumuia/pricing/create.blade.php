@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-6 max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                💰 Set SCC Contribution Pricing
            </h2>
            <p class="text-sm text-gray-500">
                Define structured giving standards for parish Small Christian Communities
            </p>
        </div>

        <a href="{{ route('admin.jumuia.pricing.index') }}"
           class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-xl text-sm">
            ← Back to Pricing
        </a>

    </div>

    <!-- FORM -->
    <div class="bg-white rounded-2xl shadow p-6 border">

        <form method="POST" action="{{ route('admin.jumuia.pricing.store') }}"
              class="space-y-5">

            @csrf

            <!-- SCC NAME -->
            <div>
                <label class="text-sm font-semibold text-gray-700">
                    ⛪ Select SCC (Jumuia)
                </label>

                <select name="jumuia_id"
                        class="w-full border p-3 rounded-xl mt-1 focus:ring-2 focus:ring-green-600"
                        required>

                    <option value="">-- Choose SCC --</option>

                    @foreach($jumuia ?? \App\Models\Jumuia::orderBy('name')->get() as $j)
                        <option value="{{ $j->id }}"
                            {{ old('jumuia_id') == $j->id ? 'selected' : '' }}>
                            {{ $j->name }}
                        </option>
                    @endforeach

                </select>

                @error('jumuia_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- MONTHLY TARGET -->
            <div>
                <label class="text-sm font-semibold text-gray-700">
                    🗓️ Monthly Target (KES)
                </label>

                <input type="number"
                       name="monthly_target"
                       value="{{ old('monthly_target') }}"
                       class="w-full border p-3 rounded-xl mt-1 focus:ring-2 focus:ring-green-600"
                       placeholder="e.g. 2000"
                       required>

                @error('monthly_target')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ANNUAL TARGET -->
            <div>
                <label class="text-sm font-semibold text-gray-700">
                    📆 Annual Target (Optional)
                </label>

                <input type="number"
                       name="annual_target"
                       value="{{ old('annual_target') }}"
                       class="w-full border p-3 rounded-xl mt-1 focus:ring-2 focus:ring-green-600"
                       placeholder="Auto = Monthly × 12">
            </div>

            <!-- NOTES -->
            <div>
                <label class="text-sm font-semibold text-gray-700">
                    📝 Notes
                </label>

                <input type="text"
                       name="notes"
                       value="{{ old('notes') }}"
                       class="w-full border p-3 rounded-xl mt-1 focus:ring-2 focus:ring-green-600"
                       placeholder="Optional notes (e.g. charity, development)">
            </div>

            <!-- INFO BOX -->
            <div class="bg-blue-50 text-blue-700 p-3 rounded-xl text-sm">
                📌 These targets help track SCC financial performance and stewardship accountability.
            </div>

            <!-- BUTTONS -->
            <div class="flex flex-col md:flex-row gap-3">

                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">
                    💾 Save Pricing
                </button>

                <a href="{{ route('admin.jumuia.pricing.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl text-center">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection