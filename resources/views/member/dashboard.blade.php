@extends('layouts.app')

@section('title', 'Member Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Member Dashboard</h1>
    <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}!</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Your Profile</h2>
        <div class="space-y-2">
            <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            <p><strong>Role:</strong> <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Member</span></p>
        </div>
        <div class="mt-4">
            <a href="{{ route('member.profile') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 inline-block">Edit Profile</a>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Quick Info</h2>
        <p class="text-gray-600">As a member, you have access to exclusive features and content. Update your profile to personalize your experience.</p>
    </div>
</div>
@endsection
