@extends('admin.layouts.app')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-xl font-bold mb-4">📥 Restore Database</h2>

    <form method="POST" action="{{ route('admin.backup.import.store') }}" enctype="multipart/form-data">

        @csrf

        <input type="file" name="sql_file"
               class="w-full border p-2 rounded mb-4">

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Restore
        </button>

    </form>

</div>

@endsection