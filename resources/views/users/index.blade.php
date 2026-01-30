@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <h1 class="text-2xl font-bold mb-4">Users</h1>
    <a href="{{ route('users.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-3 inline-block">
       Add User
    </a>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border border-gray-300 px-4 py-2 text-left">Name</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Email</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="border border-gray-300 px-4 py-2">{{ $user->name }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $user->email }}</td>
                <td class="border border-gray-300 px-4 py-2 space-x-2">
                    <a href="{{ route('users.show', $user->id) }}" 
                       class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm">
                       View
                    </a>
                    <a href="{{ route('users.edit', $user->id) }}" 
                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                       Edit
                    </a>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('homepage') }}" 
        class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Go to Homepage
    </a>
</div>
@endsection
