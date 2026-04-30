@extends('admin.layouts.app')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow space-y-4">

    <h2 class="text-xl font-bold">✏️ Edit User</h2>

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <input type="text" name="name"
               value="{{ $user->name }}"
               class="p-2 border w-full mb-2 rounded">

        <select name="role" class="p-2 border w-full mb-2 rounded">
            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
            <option value="accountant" {{ $user->role=='accountant'?'selected':'' }}>Accountant</option>
            <option value="priest" {{ $user->role=='priest'?'selected':'' }}>Priest</option>
            <option value="clerk" {{ $user->role=='clerk'?'selected':'' }}>Clerk</option>
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">
            Update User
        </button>

    </form>

</div>

@endsection