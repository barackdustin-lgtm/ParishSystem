@extends('admin.layouts.app')

@section('content')

<div class="p-4 space-y-6 max-w-4xl mx-auto">

    <!-- TOP NAV -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">✨ Create Expense Category</h2>
            <p class="text-sm text-gray-500">
                Define structured parish financial categories for reporting & diocesan compliance
            </p>
        </div>

        <div class="flex gap-2">

            <a href="{{ route('admin.expenses.index') }}"
               class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-xl text-sm shadow">
                ← Back to Expenses
            </a>

            <a href="{{ route('admin.expense-categories.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-xl text-sm">
                Categories
            </a>

        </div>

    </div>

    <!-- INFO -->
    <div class="bg-gradient-to-r from-blue-50 to-blue-100 text-blue-800 p-4 rounded-2xl shadow-sm text-sm">
        📌 Expense categories help classify parish spending for Mass, Maintenance, Clergy welfare, Charity, and Jumuia activities.
    </div>

    <!-- FORM -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border">

        <form method="POST" action="{{ route('admin.expense-categories.store') }}"
              class="space-y-6">

            @csrf

            <!-- CATEGORY NAME -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Category Name</label>
                <input type="text"
                       name="name"
                       class="w-full mt-2 border rounded-xl p-3 focus:ring-2 focus:ring-green-500 focus:outline-none"
                       placeholder="e.g. Liturgical, Maintenance, Charity"
                       required>
            </div>

            <!-- CHURCH FUNCTION (NOW REAL INPUT) -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Church Function</label>
                <select name="church_function"
                        class="w-full mt-2 border rounded-xl p-3">

                    <option value="">-- Select Function --</option>
                    <option value="Worship & Sacraments">🏛️ Worship & Sacraments</option>
                    <option value="Church Infrastructure">🏗️ Church Infrastructure</option>
                    <option value="Clergy Support & Welfare">👨‍⚕️ Clergy Support & Welfare</option>
                    <option value="Pastoral Activities">🎉 Pastoral Activities</option>
                    <option value="Administration">📚 Administration</option>
                    <option value="Social Outreach">🤝 Social Outreach</option>
                    <option value="Small Christian Communities">🏘️ Jumuia</option>

                </select>
            </div>

            <!-- SYSTEM ROLE (NOW REAL INPUT) -->
            <div>
                <label class="text-sm font-semibold text-gray-700">System Role</label>
                <select name="system_role"
                        class="w-full mt-2 border rounded-xl p-3">

                    <option value="">-- Select System Role --</option>
                    <option value="CORE LITURGY">CORE LITURGY</option>
                    <option value="INFRASTRUCTURE">INFRASTRUCTURE</option>
                    <option value="CLERGY SUPPORT">CLERGY SUPPORT</option>
                    <option value="PASTORAL WORK">PASTORAL WORK</option>
                    <option value="OPERATIONS">OPERATIONS</option>
                    <option value="SOCIAL IMPACT">SOCIAL IMPACT</option>
                    <option value="COMMUNITY UNIT">COMMUNITY UNIT</option>

                </select>
            </div>

            <!-- HELP SECTION -->
            <div class="bg-gray-50 border rounded-xl p-4 text-sm text-gray-600">

                <p class="font-semibold mb-2">💡 Example Setup</p>

                <div class="space-y-1">

                    <div>🏛️ Liturgical → Worship & Sacraments → CORE LITURGY</div>
                    <div>🏗️ Maintenance → Church Infrastructure → INFRASTRUCTURE</div>
                    <div>👨‍⚕️ Clergy → Clergy Support → CLERGY SUPPORT</div>
                    <div>🤝 Charity → Social Outreach → SOCIAL IMPACT</div>
                    <div>🏘️ Jumuia → Community → COMMUNITY UNIT</div>

                </div>

            </div>

            <!-- BUTTONS -->
            <div class="flex flex-col md:flex-row gap-3">

                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow font-semibold">
                    💾 Save Category
                </button>

                <a href="{{ route('admin.expense-categories.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-3 rounded-xl text-center">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection