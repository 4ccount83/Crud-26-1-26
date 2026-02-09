@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Details User: {{ $user->name }}</h1>
</div>

<div class="p-6 bg-white rounded-lg shadow-md">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="block mb-2 text-gray-700">Name </label>
                <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->name }} </h1>
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Email </label>
                <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->email }} </h1>
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Phone Number</label>
               <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->phone_number }} </h1>
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Role</label>
               <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->role }} </h1>
            </div>

            <div>
                <label class="block mb-2 text-gray-700">Date of Birth</label>
                <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->date_of_birth }} </h1>
            </div>
            
            
            
            <div>
                <label class="block mb-2 text-gray-700">Gender</label>
               <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->gender }} </h1>
            </div>
            
            <div>
                <label class="block mb-2 text-gray-700">Birth Place</label>
               <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->country }} </h1>
            </div>

            <div>
                <label class="block mb-2 text-gray-700">City</label>
                <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->city }} </h1>
            </div>

            <div>
                <label class="block mb-2 text-gray-700">Account Created at</label>
                <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->created_at->format('d M Y') }} </h1>
            </div>
            
            
            
            <div>
                <label class="block mb-2 text-gray-700">Account Updated at</label>
                <h1 class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> {{ $user->updated_at }} </h1>
            </div>

            
            
            <div>
                <label class="block mb-2 text-gray-700">Profile Picture</label>
                @if($user->profile_picture)
                    <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="{{ $user->name }}" class="object-cover w-20 h-20 mb-2 rounded-full">
                @endif
               <h1> Current Profile Picture </h1>
            </div>
            
            <div class="block mb-2">
                <label class="block mb-2 text-gray-700">Address</label>
                <h1 name="address" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ ($user->address) }}</h1>
            </div>
        </div>
        
        <div class="flex mt-6 space-x-4">
            <a href="{{ route('admin.users') }}" class="px-6 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">Go Back</a>
        </div>
    </form>
</div>
@endsection
