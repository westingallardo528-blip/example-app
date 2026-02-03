@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
            <h2 class="text-3xl font-semibold text-gray-700">All Users</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('users.create') }}" 
                   class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition shadow-md">
                   + Add New User
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if(count($users) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full table-auto">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-sm">
                                <th class="px-6 py-3 text-left font-medium">Name</th>
                                <th class="px-6 py-3 text-left font-medium">Email</th>
                                <th class="px-6 py-3 text-left font-medium">Phone</th>
                                <th class="px-6 py-3 text-left font-medium">Role</th>
                                <th class="px-6 py-3 text-center font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @foreach($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $user->phone_number ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    @if($user->is_admin)
                                        <span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm rounded-full font-semibold">Admin</span>
                                    @else
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full font-semibold">User</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('users.show', $user->id) }}" 
                                           class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600 transition text-sm font-medium">
                                           View
                                        </a>
                                        <a href="{{ route('users.edit', $user->id) }}" 
                                           class="bg-yellow-500 text-white px-3 py-2 rounded hover:bg-yellow-600 transition text-sm font-medium">
                                           Edit
                                        </a>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600 transition text-sm font-medium">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">No users found.</p>
                    <a href="{{ route('users.create') }}" 
                       class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                       Create First User
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
