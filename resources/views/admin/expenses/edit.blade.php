@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto">

    <h1 class="text-xl font-bold mb-4">Edit Expense</h1>

    <form method="POST" action="{{ route('admin.expenses.update', $expense->id) }}"
          class="bg-white p-5 rounded-xl shadow space-y-4">

        @csrf
        @method('PUT')

        <!-- CATEGORY -->
        <select name="category" class="w-full border p-2 rounded" required>
            <option value="liturgical" {{ $expense->category == 'liturgical' ? 'selected' : '' }}>Liturgical</option>
            <option value="maintenance" {{ $expense->category == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            <option value="clergy" {{ $expense->category == 'clergy' ? 'selected' : '' }}>Clergy Support</option>
            <option value="events" {{ $expense->category == 'events' ? 'selected' : '' }}>Events</option>
            <option value="administration" {{ $expense->category == 'administration' ? 'selected' : '' }}>Administration</option>
            <option value="charity" {{ $expense->category == 'charity' ? 'selected' : '' }}>Charity</option>
            <option value="jumuia" {{ $expense->category == 'jumuia' ? 'selected' : '' }}>Jumuia</option>
        </select>

        <input type="text" name="sub_category"
               value="{{ $expense->sub_category }}"
               placeholder="Sub category"
               class="w-full border p-2 rounded">

        <input type="number" name="amount"
               value="{{ $expense->amount }}"
               class="w-full border p-2 rounded" required>

        <textarea name="description" class="w-full border p-2 rounded">
            {{ $expense->description }}
        </textarea>

        <select name="payment_method" class="w-full border p-2 rounded">
            <option value="cash" {{ $expense->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
            <option value="mpesa" {{ $expense->payment_method == 'mpesa' ? 'selected' : '' }}>M-Pesa</option>
            <option value="bank" {{ $expense->payment_method == 'bank' ? 'selected' : '' }}>Bank</option>
        </select>

        <input type="date" name="date"
               value="{{ $expense->date }}"
               class="w-full border p-2 rounded">

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Update Expense
        </button>

    </form>

</div>

@endsection