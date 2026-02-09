@extends('layouts.app')

@section('title', 'Guest Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Guest Dashboard</h1>
    <p class="text-gray-600">Welcome, {{ auth()->user()->name }}!</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Your Profile</h2>
        <div class="space-y-2">
            <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            <p><strong>Role:</strong> <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Guest</span></p>
        </div>
        <div class="mt-4">
            <a href="{{ route('guest.profile') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 inline-block">Edit Profile</a>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Getting Started</h2>
        <p class="text-gray-600 mb-4">You're currently a guest user. Complete your profile to get the most out of your experience!</p>
        <ul class="list-disc list-inside text-gray-600 space-y-1">
            <li>Add your contact information</li>
            <li>Upload a profile picture</li>
            <li>Fill in your personal details</li>
        </ul>
    </div>
</div>
@endsection
