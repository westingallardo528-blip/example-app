@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 border border-gray-200 bg-white rounded-lg shadow p-8">
    <h1 class="text-2xl font-bold mb-4">User Details</h1>
    <div class="space-y-3 text-sm text-gray-700">
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Phone Number:</strong> {{ $user->phone_number ?? '—' }}</p>
        <p><strong>Address:</strong> {{ $user->address ?? '—' }}</p>        
        <p><strong>Created:</strong> {{ $user->created_at->format('M d, Y H:i') }}</p>
        <p><strong>Updated:</strong> {{ $user->updated_at->format('M d, Y H:i') }}</p>
    </div>
    <div class="mt-6 flex gap-4">
        <a href="{{ route('users.edit', $user->id) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Edit</a>
        <a href="{{ route('users.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400">Back</a>
    </div>
</div>
@endsection
