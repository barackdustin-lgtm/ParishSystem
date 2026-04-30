@extends('admin.layouts.app')

@section('content')

<div class="p-6 max-w-4xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="bg-white p-6 rounded-2xl shadow border-l-8 border-blue-700">

        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            ✏️ Edit Contribution
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Update SCC member contribution details
        </p>

    </div>

    <!-- FORM -->
    <form action="{{ route('admin.contributions.update', $contribution->id) }}"
          method="POST"
          class="bg-white p-6 rounded-2xl shadow border space-y-5">

        @csrf
        @method('PUT')

        <!-- MEMBER -->
        <div>
            <label class="font-semibold text-gray-700">
                👤 Member
            </label>

            <select name="member_id"
                    id="memberSelect"
                    class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-blue-600">

                <option value="">-- Select Member --</option>

                @foreach($members as $member)
                    <option value="{{ $member->id }}"
                        data-jumuia="{{ $member->jumuia->name ?? 'No SCC' }}"
                        {{ old('member_id', $contribution->member_id) == $member->id ? 'selected' : '' }}>
                        {{ $member->name }} 
                        ({{ $member->phone ?? 'No Phone' }})
                    </option>
                @endforeach

            </select>
        </div>

        <!-- SCC AUTO DISPLAY -->
        <div>
            <label class="font-semibold text-gray-700">
                ⛪ SCC (Auto detected)
            </label>

            <input type="text"
                   id="jumuiaDisplay"
                   value="{{ $contribution->member->jumuia->name ?? '' }}"
                   class="w-full border rounded-xl p-3 mt-1 bg-gray-100 text-gray-700"
                   readonly>
        </div>

        <!-- AMOUNT -->
        <div>
            <label class="font-semibold text-gray-700">
                💰 Amount
            </label>

            <input type="number"
                   name="amount"
                   value="{{ old('amount', $contribution->amount) }}"
                   min="1"
                   class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-blue-600"
                   required>
        </div>

        <!-- DATE -->
        <div>
            <label class="font-semibold text-gray-700">
                📅 Date
            </label>

            <input type="date"
                   name="date"
                   value="{{ old('date', $contribution->date) }}"
                   class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-blue-600">
        </div>

        <!-- ACTION BUTTONS -->
        <div class="pt-4 border-t flex justify-between items-center">

            <a href="{{ route('admin.contributions.index') }}"
               class="text-gray-600 hover:text-gray-900">
                ← Back
            </a>

            <button type="submit"
                    class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl shadow font-semibold">
                💾 Update Contribution
            </button>

        </div>

    </form>

</div>

<!-- JS: AUTO UPDATE SCC -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const memberSelect = document.getElementById('memberSelect');
    const jumuiaDisplay = document.getElementById('jumuiaDisplay');

    function updateJumuia() {
        let selected = memberSelect.options[memberSelect.selectedIndex];
        let jumuia = selected.getAttribute('data-jumuia');

        jumuiaDisplay.value = jumuia ? jumuia : '';
    }

    // Run on load (important for edit)
    updateJumuia();

    // Run on change
    memberSelect.addEventListener('change', updateJumuia);
});
</script>

@endsection