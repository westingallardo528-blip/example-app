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

    {{-- Navbar --}}
    <nav class="bg-blue-600 p-4 mb-6">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-white font-bold text-lg">My App</a>
            <a href="{{ route('users.index') }}" class="text-white hover:underline">Users</a>
        </div>
    </nav>

    {{-- Main content --}}
    <main class="container mx-auto px-4">
        @yield('content')
    </main>

</body>
</html>
