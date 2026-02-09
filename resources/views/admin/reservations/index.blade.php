@extends('layouts.app')

@section('title', 'Reservasion Management')

@section('content')
<div class="py-12">
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-gray-800">
                Reservation Management
            </h2>
            <a href="{{ route('reservations.create') }}"
               class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
                Add New Reservation
            </a>
        </div>

        <div class="overflow-hidden bg-white shadow sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">No</th>
                     <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Reservationists</th>
                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Reservation Name</th>
                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Hour</th>
                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Actions</th>
                </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                @forelse($reservations as $reservation)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">  {{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
    <div class="flex -space-x-2">
        @foreach ($reservation->reservationists as $reservationist)
            <img
                src="{{ $reservationist->user->profile_picture
                    ? asset('storage/' . $reservationist->user->profile_picture)
                    : asset('images/default-avatar.png') }}"
                alt="{{ $reservationist->user->name }}"
                title="{{ $reservationist->user->name }}"
                class="object-cover w-8 h-8 border-2 border-white rounded-full"
            >
        @endforeach
    </div>
</td>
                        <td class="px-6 py-4 font-medium">{{ $reservation->reservation_name }}</td>
                        <td class="px-6 py-4">
                            {{ $reservation->hour_of_reservation }}
                        </td>
                        
                        
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('reservations.edit', $reservation) }}" class="text-blue-600">Edit</a>
                            <form method="POST" action="{{ route('reservations.destroy', $reservation) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600"
                                    onclick="return confirm('Delete this reservation?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No reservations found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $reservations->links() }}
        </div>

    </div>
</div>
@endsection
