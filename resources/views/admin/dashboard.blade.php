@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
    <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}!</p>
</div>

<div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-4">
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h3 class="text-sm font-medium text-gray-500">Total Users</h3>
        <p class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</p>
    </div>
    
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h3 class="text-sm font-medium text-gray-500">Admins</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $adminCount }}</p>
    </div>
    
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h3 class="text-sm font-medium text-gray-500">Members</h3>
        <p class="text-3xl font-bold text-green-600">{{ $memberCount }}</p>
    </div>
    
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h3 class="text-sm font-medium text-gray-500">Guests</h3>
        <p class="text-3xl font-bold text-purple-600">{{ $guestCount }}</p>
    </div>
</div>

@endsection