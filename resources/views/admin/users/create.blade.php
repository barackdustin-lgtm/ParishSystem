@extends('admin.layouts.app')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow space-y-4">

    <h2 class="text-xl font-bold">➕ Create User</h2>

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <input type="text" name="name" placeholder="Name"
               class="p-2 border w-full mb-2 rounded">

        <input type="email" name="email" placeholder="Email"
               class="p-2 border w-full mb-2 rounded">

        <select name="role" class="p-2 border w-full mb-2 rounded">
            <option value="admin">Admin</option>
            <option value="accountant">Accountant</option>
            <option value="priest">Priest</option>
            <option value="clerk">Clerk</option>
        </select>

        <button class="bg-green-600 text-white px-4 py-2 rounded w-full">
            Create User
        </button>

    </form>

</div>

@endsection