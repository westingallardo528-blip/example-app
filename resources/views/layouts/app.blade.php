<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Users CRUD</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">
    <nav class="bg-blue-600 p-4 mb-6">
        <div class="container mx-auto flex justify-between items-center">
            <p class="text-white font-bold text-lg">My App</p>
            <div class="flex items-center gap-4">
                <span class="text-white text-m">{{ auth()->user()->name ?? 'Admin' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Main content --}}
    <main class="container mx-auto px-4">
        @yield('content')
    </main>

</body>
</html>
