@extends('admin.layouts.app')

@section('content')

<div class="max-w-xl mx-auto space-y-4">

    <!-- HEADER -->
    <div>
        <h2 class="text-xl font-bold">Edit Expense Category</h2>
        <p class="text-gray-500 text-sm">
            Update parish financial classification for reporting and audit purposes.
        </p>
    </div>

    <!-- FORM -->
    <form method="POST"
          action="{{ route('admin.expense-categories.update', $category->id) }}"
          class="bg-white p-5 rounded-xl shadow space-y-4">

        @csrf
        @method('PUT')

        <!-- CATEGORY NAME -->
        <div>
            <label class="text-sm font-semibold">Category Name</label>
            <input type="text"
                   name="name"
                   value="{{ $category->name }}"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <!-- PREVIEW: CHURCH MEANING -->
        <div class="bg-blue-50 p-3 rounded-xl text-sm text-blue-700">

            <strong>Preview Meaning:</strong><br>

            @switch(strtolower($category->name))

                @case('liturgical')
                    🏛️ Worship & Sacraments — Used for Mass-related expenses
                    @break

                @case('maintenance')
                    🏗️ Church Infrastructure — Repairs, utilities, buildings
                    @break

                @case('clergy')
                    👨‍⚕️ Clergy Support — Priest welfare and support
                    @break

                @case('events')
                    🎉 Pastoral Events — Weddings, funerals, parish events
                    @break

                @case('administration')
                    📚 Administration — Office and system operations
                    @break

                @case('charity')
                    🤝 Social Outreach — Helping the poor and needy
                    @break

                @case('jumuia')
                    🏘️ Community Groups — Small Christian communities
                    @break

                @default
                    ⚪ Custom Parish Category — Used for special cases
            @endswitch

        </div>

        <!-- SYSTEM ROLE PREVIEW -->
        <div class="bg-gray-100 p-3 rounded-xl text-sm">

            <strong>System Role:</strong><br>

            @switch(strtolower($category->name))

                @case('liturgical')
                    CORE LITURGY (High priority reporting)
                    @break

                @case('maintenance')
                    INFRASTRUCTURE (Asset spending tracking)
                    @break

                @case('clergy')
                    CLERGY SUPPORT (Payroll/welfare tracking)
                    @break

                @case('events')
                    PASTORAL OPERATIONS (Event cost tracking)
                    @break

                @case('administration')
                    SYSTEM OPERATIONS (Admin expenses)
                    @break

                @case('charity')
                    SOCIAL IMPACT (Community outreach tracking)
                    @break

                @case('jumuia')
                    COMMUNITY UNIT (Group financial tracking)
                    @break

                @default
                    CUSTOM CATEGORY (Manual tracking)
            @endswitch

        </div>

        <!-- BUTTONS -->
        <div class="flex gap-3">

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-xl">
                Update Category
            </button>

            <a href="{{ route('admin.expense-categories.index') }}"
               class="bg-gray-200 px-4 py-2 rounded-xl">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection