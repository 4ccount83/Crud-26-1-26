@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Edit Your Profile</h1>
</div>

<div class="p-6 bg-white rounded-lg shadow-md">
    <form method="POST" action="{{ route('guest.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="block mb-2 text-gray-700">Name *</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Email *</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Phone Number</label>
                <input type="text" name="phone_number" value="{{ old('phone_number', auth()->user()->phone_number) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Gender</label>
                <select name="gender" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Gender</option>
                    <option value="male" {{ old('gender', auth()->user()->gender) === 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', auth()->user()->gender) === 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender', auth()->user()->gender) === 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', auth()->user()->date_of_birth) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">City</label>
                <input type="text" name="city" value="{{ old('city', auth()->user()->city) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Birth Place</label>
                <input type="text" name="country" value="{{ old('country', auth()->user()->country) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Profile Picture</label>
                @if(auth()->user()->profile_picture)
                    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="{{ auth()->user()->name }}" class="object-cover w-20 h-20 mb-2 rounded-full">
                @endif
                <input type="file" name="profile_picture" accept="image/*"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="md:col-span-2">
                <label class="block mb-2 text-gray-700">Address</label>
                <textarea name="address" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', auth()->user()->address) }}</textarea>
            </div>
        </div>
        
        <div class="flex mt-6 space-x-4">
            <button type="submit" class="px-6 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">Update Profile</button>
            <a href="{{ route('guest.dashboard') }}" class="px-6 py-2 text-white bg-gray-500 rounded hover:bg-gray-600">Cancel</a>
        </div>
    </form>
</div>
@endsection
