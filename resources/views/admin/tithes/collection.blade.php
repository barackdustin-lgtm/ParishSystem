@extends('admin.layouts.app')

@section('content')

<div class="p-6 max-w-3xl mx-auto space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            💝 Record Tithe
        </h1>

        <p class="text-sm text-gray-500">
            Capture member tithes with automatic Jumuia tracking
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM -->
    <div class="bg-white p-6 rounded-2xl shadow border">

        <form method="POST" action="{{ route('admin.tithes.store') }}" class="space-y-5">
            @csrf

            <!-- MEMBER (REQUIRED + SEARCHABLE) -->
            <div>
                <label class="text-sm font-semibold text-gray-700">👤 Member (Required)</label>

                <input list="membersList"
                       name="member_id"
                       id="member_input"
                       placeholder="Start typing member name..."
                       class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600"
                       required>

                <datalist id="membersList">
                    @foreach($members as $member)
                        <option value="{{ $member->id }} - {{ $member->name }}"></option>
                    @endforeach
                </datalist>

                <p class="text-xs text-gray-400 mt-1">
                    Select or type member name (required for Jumuia tracking)
                </p>
            </div>

            <!-- JUMUIA AUTO DISPLAY -->
            <div>
                <label class="text-sm font-semibold text-gray-700">⛪ Jumuia</label>

                <input type="text"
                       id="jumuia_display"
                       readonly
                       placeholder="Auto-filled based on member"
                       class="w-full mt-1 p-3 border rounded-xl bg-gray-100 text-gray-600">
            </div>

            <!-- PAYMENT BREAKDOWN -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                <div>
                    <label class="text-sm font-semibold text-gray-700">💵 Cash</label>
                    <input type="number" id="cash" name="cash" value="0"
                           class="w-full mt-1 p-3 border rounded-xl">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">🏦 Bank</label>
                    <input type="number" id="bank" name="bank" value="0"
                           class="w-full mt-1 p-3 border rounded-xl">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">📱 M-Pesa</label>
                    <input type="number" id="mpesa" name="mpesa" value="0"
                           class="w-full mt-1 p-3 border rounded-xl">
                </div>

            </div>

            <!-- TOTAL -->
            <div>
                <label class="text-sm font-semibold text-gray-700">💰 Total Tithe</label>

                <input type="number"
                       id="amount"
                       name="amount"
                       readonly
                       class="w-full mt-1 p-3 border rounded-xl bg-gray-100 font-bold text-green-700">
            </div>

            <!-- DATE -->
            <div>
                <label class="text-sm font-semibold text-gray-700">📅 Date</label>

                <input type="date"
                       name="date"
                       class="w-full mt-1 p-3 border rounded-xl"
                       required>
            </div>

            <!-- DESCRIPTION -->
            <div>
                <label class="text-sm font-semibold text-gray-700">📝 Note</label>

                <textarea name="description"
                          rows="3"
                          class="w-full mt-1 p-3 border rounded-xl"
                          placeholder="Optional note..."></textarea>
            </div>

            <!-- BUTTONS -->
            <div class="flex gap-3 pt-2">

                <button type="submit"
                        class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-xl shadow font-semibold">
                    💾 Save Tithe
                </button>

                <a href="{{ route('admin.tithes.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-3 rounded-xl text-center">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<!-- SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const cash = document.getElementById("cash");
    const bank = document.getElementById("bank");
    const mpesa = document.getElementById("mpesa");
    const amount = document.getElementById("amount");

    const memberInput = document.getElementById("member_input");
    const jumuiaDisplay = document.getElementById("jumuia_display");

    // 📊 Member → Jumuia mapping from backend (Laravel inject)
    const members = @json($members);

    function calculateTotal() {
        amount.value =
            (parseFloat(cash.value) || 0) +
            (parseFloat(bank.value) || 0) +
            (parseFloat(mpesa.value) || 0);
    }

    function detectJumuia() {
        let input = memberInput.value;

        let member = members.find(m =>
            input.includes(m.id) || input.includes(m.name)
        );

        if (member && member.jumuia) {
            jumuiaDisplay.value = member.jumuia.name;
        } else {
            jumuiaDisplay.value = "";
        }
    }

    cash.addEventListener("input", calculateTotal);
    bank.addEventListener("input", calculateTotal);
    mpesa.addEventListener("input", calculateTotal);

    memberInput.addEventListener("input", detectJumuia);

    calculateTotal();

});
</script>

@endsection