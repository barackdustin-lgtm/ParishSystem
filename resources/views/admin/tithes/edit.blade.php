@extends('admin.layouts.app')

@section('content')

<div class="p-6 max-w-3xl mx-auto space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            ✏️ Edit Tithe
        </h1>

        <p class="text-sm text-gray-500">
            Update member tithe record (Jumuia auto-linked)
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM -->
    <div class="bg-white p-6 rounded-2xl shadow border">

        <form method="POST" action="{{ route('admin.tithes.update', $tithe->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- MEMBER -->
            <div>
                <label class="text-sm font-semibold text-gray-700">👤 Member</label>

                <input list="membersList"
                       id="member_input"
                       value="{{ $tithe->member->name ?? '' }}"
                       class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600"
                       required>

                <datalist id="membersList">
                    @foreach($members as $member)
                        <option 
                            data-id="{{ $member->id }}"
                            value="{{ $member->name }}">
                        </option>
                    @endforeach
                </datalist>
            </div>

            <!-- REAL MEMBER ID -->
            <input type="hidden" name="member_id" id="member_real_id" value="{{ $tithe->member_id }}">

            <!-- PAYMENT -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                <div>
                    <label class="text-sm font-semibold">💵 Cash</label>
                    <input type="number" id="cash" name="cash"
                           value="{{ $tithe->cash }}"
                           class="w-full mt-1 p-3 border rounded-xl">
                </div>

                <div>
                    <label class="text-sm font-semibold">🏦 Bank</label>
                    <input type="number" id="bank" name="bank"
                           value="{{ $tithe->bank }}"
                           class="w-full mt-1 p-3 border rounded-xl">
                </div>

                <div>
                    <label class="text-sm font-semibold">📱 M-Pesa</label>
                    <input type="number" id="mpesa" name="mpesa"
                           value="{{ $tithe->mpesa }}"
                           class="w-full mt-1 p-3 border rounded-xl">
                </div>

            </div>

            <!-- TOTAL -->
            <div>
                <label class="text-sm font-semibold">💰 Total Tithe</label>

                <input type="number"
                       id="amount"
                       name="amount"
                       value="{{ $tithe->amount }}"
                       readonly
                       class="w-full mt-1 p-3 border rounded-xl bg-gray-100 font-bold text-green-700">
            </div>

            <!-- DATE -->
            <div>
                <label class="text-sm font-semibold">📅 Date</label>

                <input type="date"
                       name="date"
                       value="{{ $tithe->date }}"
                       class="w-full mt-1 p-3 border rounded-xl"
                       required>
            </div>

            <!-- DESCRIPTION -->
            <div>
                <label class="text-sm font-semibold">📝 Note</label>

                <textarea name="description"
                          rows="3"
                          class="w-full mt-1 p-3 border rounded-xl"
                          placeholder="Optional note...">{{ $tithe->description }}</textarea>
            </div>

            <!-- BUTTONS -->
            <div class="flex gap-3 pt-2">

                <button type="submit"
                        class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-xl shadow font-semibold">
                    💾 Update Tithe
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
    const memberRealId = document.getElementById("member_real_id");

    const options = document.querySelectorAll("#membersList option");

    function calculateTotal() {
        amount.value =
            (parseFloat(cash.value) || 0) +
            (parseFloat(bank.value) || 0) +
            (parseFloat(mpesa.value) || 0);
    }

    function detectMember() {
        let name = memberInput.value;

        let selected = [...options].find(opt => opt.value === name);

        if (selected) {
            memberRealId.value = selected.dataset.id;
        } else {
            memberRealId.value = "";
        }
    }

    cash.addEventListener("input", calculateTotal);
    bank.addEventListener("input", calculateTotal);
    mpesa.addEventListener("input", calculateTotal);

    memberInput.addEventListener("input", detectMember);

    calculateTotal();
});
</script>

@endsection