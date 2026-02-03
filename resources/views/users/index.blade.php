<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-800">Users Management</h1>
            <div class="flex items-center gap-4">
                <span class="text-gray-600 text-sm">{{ auth()->user()->name ?? 'Admin' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Top Bar with Title and Add Button -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-700">All Users</h2>
            <a href="{{ route('users.create') }}" 
               class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition shadow-md">
               + Add New User
            </a>
        </div>

        <!-- Users Table Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            @if(count($users) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                                <th class="px-6 py-4 text-left font-semibold">Name</th>
                                <th class="px-6 py-4 text-left font-semibold">Email</th>
                                <th class="px-6 py-4 text-left font-semibold">Role</th>
                                <th class="px-6 py-4 text-center font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    @if($user->is_admin)
                                        <span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm rounded-full font-semibold">Admin</span>
                                    @else
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full font-semibold">User</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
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

        <!-- Footer Link -->
        <div class="mt-8 text-center">
            <a href="{{ route('homepage') }}" 
                class="inline-block text-blue-600 hover:text-blue-800 font-semibold transition">
                ← Back to Login
            </a>
        </div>
    </div>
</body>
</html>
