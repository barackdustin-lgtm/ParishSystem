@extends('admin.layouts.app')

@section('content')

<div class="p-6 max-w-2xl mx-auto space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            ✝️ Parish Mass Offering Register
        </h1>
        <p class="text-sm text-gray-500">
            Record offerings from Sunday Mass, weekday Masses, and special celebrations
        </p>
    </div>

    <!-- FORM CARD -->
    <div class="bg-white p-6 rounded-2xl shadow border">

        <form method="POST"
              action="{{ route('admin.offerings.store') }}"
              class="space-y-5"
              enctype="multipart/form-data">

            @csrf

            <!-- MASS TYPE -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Mass Type</label>

                <select id="mass_type"
                        name="type"
                        class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600">

                    <option value="">-- Select Mass Type --</option>
                    <option value="sunday">⛪ Sunday Mass</option>
                    <option value="special">🕯️ Special Mass</option>

                </select>
            </div>

            <!-- SUNDAY MASS STRUCTURE -->
            <div id="sunday_block" class="hidden bg-gray-50 border rounded-xl p-4 space-y-3">

                <h3 class="font-semibold text-gray-700">
                    🕊️ Sunday Mass Session
                </h3>

                <select name="mass_session"
                        class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-green-600">

                    <option value="">-- Select Mass --</option>
                    <option value="first_mass">🕯️ First Mass</option>
                    <option value="second_mass">🕯️ Second Mass</option>

                </select>

            </div>

            <!-- DATE -->
            <div>
                <label class="text-sm font-semibold text-gray-700">📅 Date</label>

                <input type="date"
                       name="date"
                       class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600"
                       required>
            </div>

            <!-- INTENTION (FIXED + CONFIRMED) -->
            <div>
                <label class="text-sm font-semibold text-gray-700">📝 Intention / Note</label>

                <textarea name="intention"
                          rows="3"
                          placeholder="Thanksgiving, Requiem, Healing Mass..."
                          class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600"></textarea>
            </div>

            <!-- PAYMENT BREAKDOWN -->
            <div class="bg-gray-50 border rounded-xl p-4 space-y-3">

                <h3 class="font-semibold text-gray-700">
                    💰 Offering Breakdown
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                    <div>
                        <label class="text-sm font-semibold text-gray-700">💵 Cash</label>
                        <input type="number"
                               id="cash"
                               name="cash"
                               value="0"
                               class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600">
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-700">🏦 Bank</label>
                        <input type="number"
                               id="bank"
                               name="bank"
                               value="0"
                               class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600">
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-700">📱 M-Pesa</label>
                        <input type="number"
                               id="mpesa"
                               name="mpesa"
                               value="0"
                               class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-green-600">
                    </div>

                </div>

                <!-- TOTAL -->
                <div>
                    <label class="text-sm font-semibold text-gray-700">💰 Total</label>

                    <input type="number"
                           id="amount"
                           name="amount"
                           readonly
                           class="w-full mt-1 p-3 border rounded-xl bg-gray-100 font-bold text-green-700">
                </div>

                <!-- PAYMENT PROOF -->
                <div>
                    <label class="text-sm font-semibold text-gray-700">
                        📎 Payment Proof (Optional)
                    </label>

                    <input type="file"
                           name="payment_proof"
                           accept="image/*,.pdf"
                           class="w-full mt-1 p-3 border rounded-xl bg-white focus:ring-2 focus:ring-green-600">

                    <p class="text-xs text-gray-500 mt-1">
                        Upload receipt, M-Pesa screenshot or bank slip
                    </p>
                </div>

            </div>

            <!-- BUTTONS -->
            <div class="flex gap-3 pt-2">

                <button type="submit"
                        class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-xl shadow font-semibold">
                    💾 Record Offering
                </button>

                <a href="{{ route('admin.offerings.index') }}"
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

    const massType = document.getElementById("mass_type");
    const sundayBlock = document.getElementById("sunday_block");

    const cash = document.getElementById("cash");
    const bank = document.getElementById("bank");
    const mpesa = document.getElementById("mpesa");
    const amount = document.getElementById("amount");

    function toggleBlocks() {
        if (massType.value === "sunday") {
            sundayBlock.classList.remove("hidden");
        } else {
            sundayBlock.classList.add("hidden");
        }
    }

    function calculateTotal() {
        amount.value =
            (parseFloat(cash.value) || 0) +
            (parseFloat(bank.value) || 0) +
            (parseFloat(mpesa.value) || 0);
    }

    massType.addEventListener("change", toggleBlocks);

    cash.addEventListener("input", calculateTotal);
    bank.addEventListener("input", calculateTotal);
    mpesa.addEventListener("input", calculateTotal);

    // ✅ AUTO CALCULATE ON LOAD
    calculateTotal();

    toggleBlocks();

});
</script>

@endsection