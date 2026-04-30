@extends('admin.layouts.app')

@section('content')

<div class="p-6 max-w-4xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="bg-white p-6 rounded-2xl shadow border-l-8 border-green-700">

        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            💰 Record Contribution
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Add new SCC member contribution with parish tracking system
        </p>

    </div>

    <!-- FORM -->
    <form action="{{ route('admin.contributions.store') }}"
          method="POST"
          class="bg-white p-6 rounded-2xl shadow border space-y-5">

        @csrf

        <!-- MEMBER -->
        <div>
            <label class="font-semibold text-gray-700">
                👤 Member
            </label>

            <select name="member_id"
                    id="memberSelect"
                    class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-green-600">

                <option value="">-- Select Member --</option>

                @foreach($members as $member)
                    <option value="{{ $member->id }}"
                        data-jumuia="{{ $member->jumuia->name ?? 'No SCC' }}">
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
                   class="w-full border rounded-xl p-3 mt-1 bg-gray-100 text-gray-700"
                   placeholder="Select member to auto display SCC"
                   readonly>
        </div>

        <!-- AMOUNT -->
        <div>
            <label class="font-semibold text-gray-700">
                💰 Amount
            </label>

            <input type="number"
                   name="amount"
                   min="1"
                   class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-green-600"
                   placeholder="Enter contribution amount"
                   required>
        </div>

        <!-- DATE -->
        <div>
            <label class="font-semibold text-gray-700">
                📅 Date
            </label>

            <input type="date"
                   name="date"
                   value="{{ date('Y-m-d') }}"
                   class="w-full border rounded-xl p-3 mt-1 focus:ring-2 focus:ring-green-600">
        </div>

        <!-- ACTION BUTTON -->
        <div class="pt-4 border-t flex justify-between items-center">

            <a href="{{ route('admin.contributions.index') }}"
               class="text-gray-600 hover:text-gray-900">
                ← Back
            </a>

            <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-xl shadow font-semibold">
                💾 Save Contribution
            </button>

        </div>

    </form>

</div>

<!-- JS: AUTO SCC DISPLAY -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const memberSelect = document.getElementById('memberSelect');
    const jumuiaDisplay = document.getElementById('jumuiaDisplay');

    memberSelect.addEventListener('change', function () {
        let selected = this.options[this.selectedIndex];
        let jumuia = selected.getAttribute('data-jumuia');

        jumuiaDisplay.value = jumuia ? jumuia : '';
    });
});
</script>

@endsection