@extends('layouts.app')

@section('title', 'Reservation Management')

@section('content')
<div class="py-12">
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Reservationist Management
            </h2>

            <a href="{{ route('reservationists.create') }}"
               class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
                Add New Reservationist
            </a>
        </div>

        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Member Name</th>
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Member Email</th>
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Reservation</th>    
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($reservationists as $reservationist)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">  {{ $loop->iteration }}</td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if($reservationist->user->profile_picture)
                                            <img
                                                src="{{ asset('storage/' . $reservationist->user->profile_picture) }}"
                                                alt="{{ $reservationist->user->name }}"
                                                class="object-cover w-8 h-8 mr-2 rounded-full"
                                            >
                                        @else
                                            <div class="flex items-center justify-center w-8 h-8 mr-2 text-xs font-bold text-gray-600 bg-gray-300 rounded-full">
                                                {{ substr($reservationist->user->name, 0, 1) }}
                                            </div>
                                        @endif

                                        <span class="font-medium">
                                            {{ $reservationist->user->name }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    {{ $reservationist->user->email }}
                                </td>

                                <td class="px-6 py-4 font-medium">
                                    {{ $reservationist->reservation->reservation_name }}
                                </td>

                    

                                <td class="px-6 py-4">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('reservationists.edit', $reservationist) }}"
                                           class="text-blue-600 hover:text-blue-900">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('reservationists.destroy', $reservationist) }}"
                                              onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-900">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                    No reservationists found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $reservationists->links() }}
        </div>
    </div>
</div>
@endsection
