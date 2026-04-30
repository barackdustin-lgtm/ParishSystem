@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-4">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">
        <h2 class="text-xl font-bold">Parish Expense Categories</h2>

        <a href="{{ route('admin.expense-categories.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded-xl text-center">
            + Add Category
        </a>
    </div>

    <!-- INFO -->
    <div class="bg-blue-50 text-blue-700 p-3 rounded-xl text-sm">
        📌 Categories define how parish expenses are grouped for reports, audits, and diocesan financial accountability.
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-3 text-left">Category</th>
                    <th class="border p-3 text-left">Church Function</th>
                    <th class="border p-3 text-left">System Role</th>
                    <th class="border p-3 text-left">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $cat)

                <tr class="border-t hover:bg-gray-50">

                    <!-- CATEGORY NAME -->
                    <td class="p-3 font-semibold">
                        {{ $cat->name }}
                    </td>

                    <!-- CHURCH FUNCTION -->
                    <td class="p-3 text-gray-700">

                        @switch(strtolower($cat->name))

                            @case('liturgical')
                                🏛️ Worship & Sacraments
                                @break

                            @case('maintenance')
                                🏗️ Church Infrastructure
                                @break

                            @case('clergy')
                                👨‍⚕️ Clergy Support & Welfare
                                @break

                            @case('events')
                                🎉 Pastoral & Parish Events
                                @break

                            @case('administration')
                                📚 Church Administration
                                @break

                            @case('charity')
                                🤝 Social Outreach & Charity
                                @break

                            @case('jumuia')
                                🏘️ Small Christian Communities
                                @break

                            @default
                                ⚪ Custom Parish Category
                        @endswitch

                    </td>

                    <!-- SYSTEM ROLE (FOR FUTURE ANALYTICS) -->
                    <td class="p-3 text-gray-500">

                        @switch(strtolower($cat->name))

                            @case('liturgical')
                                CORE LITURGY
                                @break

                            @case('maintenance')
                                INFRASTRUCTURE
                                @break

                            @case('clergy')
                                CLERGY SUPPORT
                                @break

                            @case('events')
                                PASTORAL WORK
                                @break

                            @case('administration')
                                OPERATIONS
                                @break

                            @case('charity')
                                SOCIAL IMPACT
                                @break

                            @case('jumuia')
                                COMMUNITY UNIT
                                @break

                            @default
                                CUSTOM
                        @endswitch

                    </td>

                    <!-- ACTIONS -->
                    <td class="p-3 flex gap-2">

                        <a href="{{ route('admin.expense-categories.edit', $cat->id) }}"
                           class="bg-blue-500 text-white px-3 py-1 rounded-lg hover:bg-blue-600">
                            Edit
                        </a>

                        <form action="{{ route('admin.expense-categories.destroy', $cat->id) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this category? This may affect reports and analytics.')">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4" class="p-5 text-center text-gray-500">
                        No expense categories found. Add categories to structure parish financial reporting.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection