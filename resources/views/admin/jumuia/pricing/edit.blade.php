@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-6 max-w-4xl mx-auto">

    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-bold">✏️ Edit SCC Pricing</h2>
            <p class="text-sm text-gray-500">Update contribution structure</p>
        </div>

        <a href="{{ route('admin.jumuia.pricing.index') }}"
           class="bg-gray-700 text-white px-4 py-2 rounded-xl">
            ← Back
        </a>

    </div>

    <div class="bg-white p-6 rounded-2xl shadow border">

        <form method="POST" action="{{ route('admin.jumuia.pricing.update', $pricing->id) }}"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label class="text-sm font-semibold">Weekly Amount</label>
                <input type="number"
                       name="weekly_amount"
                       value="{{ $pricing->weekly_amount }}"
                       class="w-full border p-3 rounded-xl mt-1">
            </div>

            <div>
                <label class="text-sm font-semibold">Monthly Amount</label>
                <input type="number"
                       name="monthly_amount"
                       value="{{ $pricing->monthly_amount }}"
                       class="w-full border p-3 rounded-xl mt-1">
            </div>

            <div>
                <label class="text-sm font-semibold">Purpose</label>
                <select name="purpose" class="w-full border p-3 rounded-xl mt-1">

                    <option value="general">General</option>
                    <option value="charity">Charity</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="clergy">Clergy</option>
                    <option value="mass">Mass</option>

                </select>
            </div>

            <button class="bg-blue-600 text-white px-5 py-3 rounded-xl">
                Update Pricing
            </button>

        </form>

    </div>

</div>

@endsection