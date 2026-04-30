@extends('admin.layouts.app')

@section('content')

<div class="bg-white p-6 rounded-2xl shadow max-w-2xl mx-auto space-y-5">

    <!-- HEADER -->
    <div>
        <h1 class="text-xl font-bold text-gray-800">
            ✏️ Edit Parish Offering
        </h1>
        <p class="text-sm text-gray-500">
            Update Mass offering details, payments & intentions
        </p>
    </div>

    <form method="POST"
          action="{{ route('admin.offerings.update', $offering->id) }}"
          class="space-y-5">

        @csrf
        @method('PUT')

        <!-- TYPE -->
        <div>
            <label class="text-sm font-semibold text-gray-700">⛪ Offering Type</label>

            <select name="type"
                    id="type"
                    class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600">

                <option value="sunday" {{ $offering->type == 'sunday' ? 'selected' : '' }}>
                    Sunday Mass
                </option>

                <option value="special" {{ $offering->type == 'special' ? 'selected' : '' }}>
                    Special Mass
                </option>

                <option value="weekday" {{ $offering->type == 'weekday' ? 'selected' : '' }}>
                    Weekday Mass
                </option>

            </select>
        </div>

        <!-- MASS SESSION -->
        <div id="mass_block"
             class="bg-gray-50 border rounded-xl p-4 space-y-3">

            <h3 class="font-semibold text-gray-700">
                🕯️ Sunday Mass Session
            </h3>

            <select name="mass_session"
                    class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-green-600">

                <option value="">-- Select Session --</option>

                <option value="first_mass"
                    {{ $offering->mass_session == 'first_mass' ? 'selected' : '' }}>
                    First Mass
                </option>

                <option value="second_mass"
                    {{ $offering->mass_session == 'second_mass' ? 'selected' : '' }}>
                    Second Mass
                </option>

            </select>

        </div>

        <!-- AMOUNT -->
        <div>
            <label class="text-sm font-semibold text-gray-700">💰 Amount (KES)</label>

            <input type="number"
                   name="amount"
                   value="{{ $offering->amount }}"
                   class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600">
        </div>

        <!-- DATE -->
        <div>
            <label class="text-sm font-semibold text-gray-700">📅 Date</label>

            <input type="date"
                   name="date"
                   value="{{ $offering->date }}"
                   class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600">
        </div>

        <!-- INTENTION (FIXED FIELD) -->
        <div>
            <label class="text-sm font-semibold text-gray-700">📝 Intention / Note</label>

            <textarea name="intention"
                      rows="3"
                      class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600"
                      placeholder="Thanksgiving, Requiem, Healing Mass...">{{ $offering->intention ?? '' }}</textarea>
        </div>

        <!-- BUTTONS -->
        <div class="flex gap-3">

            <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-xl font-semibold">
                💾 Update Offering
            </button>

            <a href="{{ route('admin.offerings.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-3 rounded-xl">
                Cancel
            </a>

        </div>

    </form>

</div>

<!-- SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const type = document.getElementById("type");
    const massBlock = document.getElementById("mass_block");

    function toggleMassBlock() {
        if (type.value === "sunday") {
            massBlock.style.display = "block";
        } else {
            massBlock.style.display = "none";
        }
    }

    type.addEventListener("change", toggleMassBlock);

    // ✅ ensure correct state on load
    toggleMassBlock();

});
</script>

@endsection