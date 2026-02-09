@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold text-gray-800">
        User Management
    </h1>

    <div class="flex items-center space-x-3">

        {{-- Search --}}
        <form method="GET" action="{{ route('admin.users') }}">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search users..."
                class="px-3 py-1.5 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500"
            >
        </form>

        {{-- Role Filter --}}
        <div class="relative">
            <form method="GET" action="{{ route('admin.users') }}">
                {{-- keep search when filtering --}}
                <input type="hidden" name="search" value="{{ request('search') }}">

                <select
                    name="role"
                    onchange="this.form.submit()"
                    class="px-2 py-1.5 text-sm border border-gray-300 rounded-md cursor-pointer focus:outline-none focus:ring-1 focus:ring-blue-500"
                    title="Filter by role"
                >
                    <option value="">Sort By</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="member" {{ request('role') === 'member' ? 'selected' : '' }}>Member</option>
                    <option value="guest" {{ request('role') === 'guest' ? 'selected' : '' }}>Guest</option>
                </select>
            </form>
        </div>

        {{-- Add New User (slightly smaller) --}}
        <a href="{{ route('admin.users.create') }}"
           class="px-3 py-1.5 text-sm text-white bg-blue-500 rounded hover:bg-blue-600">
            Add New User
        </a>

    </div>
</div>

        <div class="overflow-hidden bg-white shadow sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Profile</th>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Phone</th>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Gender</th>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($users as $user)
                    <tr>
                        <td class="px-6 py-4">
                            @if($user->profile_picture)
                                <img src="{{ asset('storage/' . $user->profile_picture) }}"
                                     class="object-cover w-10 h-10 rounded-full">
                            @else
                                <div class="flex items-center justify-center w-10 h-10 font-bold text-gray-600 bg-gray-300 rounded-full">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $user->name }}</td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4">{{ $user->phone_number ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-800'
                                : ($user->role === 'member' ? 'bg-green-100 text-green-800'
                                : 'bg-purple-100 text-purple-800') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $user->gender ? ucfirst($user->gender) : 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.users.view', $user) }}" class="text-yellow-600">Details</a>
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600">Edit</a>
                                <form method="POST" action="{{ route('admin.users.delete', $user) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Are you sure?')" class="text-red-600">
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

        <div class="mt-6">
            {{ $users->links() }}
        </div>

    </div>
</div>
@endsection
