<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Church ERP Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-700 flex items-center justify-center min-h-screen">

<div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl">

    <!-- HEADER -->
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-green-700">⛪ Parish ERP</h1>
        <p class="text-sm text-gray-500">Church Financial System</p>
    </div>

    <!-- ERROR -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-2 rounded mb-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <input type="email"
               name="email"
               placeholder="Email"
               class="w-full p-3 border rounded-lg mb-3 focus:outline-none focus:ring-2 focus:ring-green-500">

        <input type="password"
               name="password"
               placeholder="Password"
               class="w-full p-3 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">

        <button class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700">
            Login
        </button>
    </form>

    <p class="text-xs text-center text-gray-400 mt-4">
        Secure Church Management System
    </p>

</div>

</body>
</html>