<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parish Accounting System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .sidebar {
            transition: all 0.3s ease-in-out;
        }

        .glass {
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.9);
        }
    </style>
</head>

<!-- ================= BACKUP FLOAT BUTTON ================= -->
 <a href="{{ route('admin.backup.export') }}"
    onclick="return confirm('⚠️ Create full system backup now?')"
    class="fixed bottom-6 right-6 z-50 bg-gradient-to-r from-blue-600 to-indigo-700 
        hover:from-blue-700 hover:to-indigo-800 text-white 
        px-5 py-3 rounded-full shadow-2xl font-bold flex items-center gap-2">

    📦 Backup
</a>

<body class="bg-gray-100">

<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside id="sidebar"
        class="sidebar fixed md:relative z-50 w-72 bg-white shadow-xl transform -translate-x-full md:translate-x-0 overflow-y-auto">

        <!-- HEADER -->
        <div class="p-5 bg-green-700 text-white font-bold text-lg">
            ⛪ Parish ERP
            <div class="text-xs font-normal opacity-80">Catholic Accounting System</div>
        </div>

        <!-- NAV -->
        <nav class="p-4 space-y-2 text-sm">

            <!-- DASHBOARD -->
            <a href="{{ url('/dashboard') }}"
               class="flex items-center gap-2 p-3 rounded-xl hover:bg-gray-100 {{ request()->is('dashboard') ? 'bg-gray-200 font-semibold' : '' }}">
                📊 Dashboard
            </a>

            <!-- ================= OFFERINGS ================= -->
            <div class="pt-3 border-t mt-3">
                <button onclick="toggleMenu('offeringsMenu')" 
                        class="w-full flex justify-between items-center text-xs text-gray-500 uppercase px-2">
                    Offerings
                    <span>▼</span>
                </button>

                <div id="offeringsMenu" class="mt-2 space-y-1 hidden">

                    <a href="{{ route('admin.offerings.sunday') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        ⛪ Sunday Mass Offering
                    </a>

                    <a href="{{ route('admin.offerings.special') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        ✨ Special Mass Offering
                    </a>

                </div>
            </div>

            <!-- ================= TITHE ================= -->
            <div class="pt-3 border-t mt-3">
                <button onclick="toggleMenu('titheMenu')" 
                        class="w-full flex justify-between items-center text-xs text-gray-500 uppercase px-2">
                    Tithe
                    <span>▼</span>
                </button>

                <div id="titheMenu" class="mt-2 space-y-1 hidden">

                    <a href="{{ route('admin.tithes.index') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        💰 Tithe Collection
                    </a>

                    <a href="{{ route('admin.tithes.report') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        📊 Tithe Report
                    </a>

                    <a href="{{ route('admin.tithes.pdf') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        📄 Download PDF
                    </a>

                </div>
            </div>

            <!-- ================= JUMUIA ================= -->
            <div class="pt-3 border-t mt-3">
                <button onclick="toggleMenu('jumuiaMenu')" 
                        class="w-full flex justify-between items-center text-xs text-gray-500 uppercase px-2">
                    Jumuia (SCC)
                    <span>▼</span>
                </button>

                <div id="jumuiaMenu" class="mt-2 space-y-1 hidden">

                    <a href="{{ route('admin.jumuia.index') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        🏘️ Jumuia List
                    </a>

                    <a href="{{ route('admin.contributions.index') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        💰 Contributions
                    </a>

                    <a href="{{ route('admin.jumuia.pricing.index') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        🎯 Contribution Pricing
                    </a>

                    <a href="{{ route('admin.contributions.report') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        📊 Reports (Print/PDF)
                    </a>

                </div>
            </div>

            <!-- EXPENSES -->
            <a href="{{ route('admin.expenses.index') }}"
               class="flex items-center gap-2 p-3 rounded-xl hover:bg-gray-100">
                📤 Expenses
            </a>

            <a href="{{ route('admin.expense-categories.index') }}"
               class="flex items-center gap-2 p-3 rounded-xl hover:bg-gray-100">
                🗂️ Expense Categories
            </a>

            <!-- REPORTS -->
            <a href="{{ route('admin.reports.index') }}"
               class="flex items-center gap-2 p-3 rounded-xl hover:bg-gray-100">
                📊 Reports
            </a>

            <!-- ================= CHURCH MANAGEMENT ================= -->
            <div class="pt-3 border-t mt-3">
                <button onclick="toggleMenu('churchMenu')" 
                        class="w-full flex justify-between items-center text-xs text-gray-500 uppercase px-2">
                    Church Management
                    <span>▼</span>
                </button>

                <div id="churchMenu" class="mt-2 space-y-1 hidden">

                    <a href="{{ route('admin.members.index') }}" class="block p-2 rounded-lg hover:bg-gray-100">👥 Members</a>
                    <a href="{{ route('admin.members.create') }}" class="block p-2 rounded-lg hover:bg-gray-100">➕ Add Member</a>
                    <a href="{{ route('admin.masses.index') }}" class="block p-2 rounded-lg hover:bg-gray-100">⛪ Mass Types</a>
                    <a href="{{ route('admin.users.index') }}" class="block p-2 rounded-lg hover:bg-gray-100">👤 Users</a>

                </div>
            </div>

            <!-- ================= BACKUP SYSTEM ================= -->
            <div class="pt-3 border-t mt-3">

                <button onclick="toggleMenu('backupMenu')" 
                        class="w-full flex justify-between items-center text-xs text-gray-500 uppercase px-2">
                    System Backup
                    <span>▼</span>
                </button>

                <div id="backupMenu" class="mt-2 space-y-1 hidden">

                    <a href="{{ route('admin.backup.export') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        📦 Backup Database
                    </a>

                    <a href="{{ route('admin.backup.import') }}"
                       class="block p-2 rounded-lg hover:bg-gray-100">
                        📥 Restore Database
                    </a>

                </div>
            </div>

            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg">
                    🚪 Logout
                </button>
            </form>

        </nav>
    </aside>

    <!-- MAIN AREA -->
    <div class="flex-1 flex flex-col w-full">

        <!-- TOP BAR -->
        <header class="glass shadow-md flex items-center justify-between px-4 py-3">

            <button class="md:hidden text-2xl" onclick="toggleSidebar()">☰</button>

            <div>
                <h1 class="font-bold text-gray-800">Parish Dashboard</h1>
                <p class="text-xs text-gray-500">Church Financial Management</p>
            </div>

            @php
                use App\Models\Offering;
                use App\Models\Tithe;
                use App\Models\JumuiaContribution;
                use App\Models\Expense;

                $income =
                    Offering::sum('amount')
                    + Tithe::sum('amount')
                    + JumuiaContribution::sum('amount');

                $expenses = Expense::sum('amount');

                $walletBalance = $income - $expenses;
            @endphp

            <!-- 🟢 INCOME -->
            <div class="hidden md:block bg-blue-600 text-white px-3 py-2 rounded-xl shadow text-xs">
                💰 Income: {{ number_format($income, 2) }}
            </div>

            <!-- 🔴 EXPENSES -->
            <div class="hidden md:block bg-red-600 text-white px-3 py-2 rounded-xl shadow text-xs">
                📤 Expenses: {{ number_format($expenses, 2) }}
            </div>

            <!-- 🟢 WALLET -->
            <div class="hidden md:block bg-green-600 text-white px-4 py-2 rounded-xl shadow text-sm font-bold">
                🏦 Wallet: KES {{ number_format($walletBalance, 2) }}
            </div>

            <div class="text-sm text-gray-600 bg-white px-3 py-1 rounded-full shadow">
                👤 Admin
            </div>

        </header>

        <!-- CONTENT -->
        <main class="p-4 overflow-y-auto">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded-xl mb-3 shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-3 rounded-xl mb-3 shadow">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

            <div class="text-center text-xs text-gray-500 mt-10 pb-4">
                © {{ date('Y') }} VD Nexa System Solution. All Rights Reserved.
            </div>

        </main>

    </div>

</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar')
        .classList.toggle('-translate-x-full');
}

function toggleMenu(id) {
    document.getElementById(id).classList.toggle('hidden');
}
</script>

@stack('scripts')

</body>
</html>