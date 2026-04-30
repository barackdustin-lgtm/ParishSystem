<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome - Parish ERP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="min-h-screen flex flex-col">

    <!-- TOP BAR -->
    <div class="bg-green-700 text-white p-4 flex justify-between items-center">
        <h1 class="font-bold">⛪ Parish ERP</h1>

        <div class="text-sm">
            👤 {{ auth()->user()->name ?? 'User' }}
        </div>
    </div>

    <!-- HERO -->
    <div class="flex-1 flex items-center justify-center text-center p-6">

        <div>

            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                Welcome to Parish System
            </h2>

            <p class="text-gray-500 mb-6">
                Manage income, expenses, members, and reports efficiently
            </p>

            <a href="{{ url('/dashboard') }}"
               class="bg-green-600 text-white px-6 py-3 rounded-xl shadow hover:bg-green-700">
                Go to Dashboard
            </a>

        </div>

    </div>

    <!-- FOOTER -->
    <div class="text-center text-xs text-gray-400 p-4">
        Church Financial Management System © {{ date('Y') }}
    </div>

</div>

</body>
</html>