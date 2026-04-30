@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-xl md:text-2xl font-bold">Add Parish Expense</h1>
        <p class="text-gray-500 text-sm">Record church expenditure responsibly</p>
    </div>

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded-xl">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('admin.expenses.store') }}"
          class="bg-white p-5 rounded-xl shadow space-y-4">

        @csrf

        <!-- CATEGORY -->
        <div>
            <label class="text-sm font-semibold">Expense Category</label>
            <select name="category" class="w-full border p-2 rounded mt-1" required>
                <option value="">-- Select Category --</option>

                <option value="liturgical">🏛️ Liturgical (Mass items)</option>
                <option value="maintenance">🏗️ Church Maintenance</option>
                <option value="clergy">👨‍⚕️ Clergy Support</option>
                <option value="events">🎉 Pastoral / Events</option>
                <option value="administration">📚 Administration</option>
                <option value="charity">🤝 Charity / Social Work</option>
                <option value="jumuia">🏘️ Jumuia Support</option>
            </select>
        </div>

        <!-- SUB CATEGORY -->
        <div>
            <label class="text-sm font-semibold">Sub Category</label>
            <input type="text" name="sub_category"
                   placeholder="e.g candles, electricity, wedding support"
                   class="w-full border p-2 rounded mt-1">
        </div>

        <!-- AMOUNT -->
        <div>
            <label class="text-sm font-semibold">Amount (KES)</label>
            <input type="number" name="amount"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <!-- DESCRIPTION -->
        <div>
            <label class="text-sm font-semibold">Description</label>
            <textarea name="description"
                      class="w-full border p-2 rounded mt-1"
                      placeholder="Expense details..."></textarea>
        </div>

        <!-- PAYMENT METHOD -->
        <div>
            <label class="text-sm font-semibold">Payment Method</label>
            <select name="payment_method" class="w-full border p-2 rounded mt-1" required>
                <option value="">-- Select Method --</option>
                <option value="cash">💵 Cash</option>
                <option value="mpesa">📱 M-Pesa</option>
                <option value="bank">🏦 Bank Transfer</option>
            </select>
        </div>

        <!-- DATE -->
        <div>
            <label class="text-sm font-semibold">Date</label>
            <input type="date" name="date"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <!-- BUTTON -->
        <div class="flex gap-3">
            <button type="submit"
                    class="bg-red-600 text-white px-5 py-2 rounded-xl">
                💾 Save Expense
            </button>

            <a href="{{ route('admin.expenses.index') }}"
               class="bg-gray-200 px-5 py-2 rounded-xl">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection