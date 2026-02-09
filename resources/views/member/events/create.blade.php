@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <h2 class="mb-6 text-xl font-semibold text-gray-800">
            Create New Event
        </h2>

        <div class="p-6 bg-white shadow-sm sm:rounded-lg">

            {{-- No reservations warning --}}
            @if($reservations->isEmpty())
                <div class="px-4 py-3 mb-4 text-yellow-700 bg-yellow-100 border border-yellow-400 rounded">
                    <p class="font-bold">No Reservations Available</p>
                    <p>
                        You need to have a reservation assigned to you before creating an event.
                        Please contact an administrator to assign you a reservation.
                    </p>
                </div>
            @endif

            <form method="POST" action="{{ route('events.store') }}">
                @csrf

                    {{-- Reservation --}}
                    <div class="mb-6">
                        <label for="reservation_id" class="block text-sm font-medium text-gray-700">
                            Reservation <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="reservation_id"
                            name="reservation_id"
                            required
                            {{ $reservations->isEmpty() ? 'disabled' : '' }}
                             class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                    >
                            <option value="">Select a Reservation</option>
                            @foreach($reservations as $reservation)
                                <option
                                    value="{{ $reservation->id }}"
                                    {{ old('reservation_id') == $reservation->id ? 'selected' : '' }}
                                >
                                    {{ $reservation->reservation_name }}
                                - {{ $reservation->hour_of_reservation }}
                                </option>
                            @endforeach
                        </select>

                        @error('reservation_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-sm text-gray-500">
                            Only your assigned reservations are shown
                        </p>
                    </div>

                    {{-- Special guest --}}
                    <div class="mb-6">
                        <label for="special_guest_id" class="block text-sm font-medium text-gray-700">
                            Special Guest <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="special_guest_id"
                            name="special_guest_id"
                            require
                             class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                    >
                            <option value="">No Special Guest</option>
                            @foreach($guests as $guest)
                                <option
                                    value="{{ $guest->id }}"
                                    {{ old('special_guest_id') == $guest->id ? 'selected' : '' }}
                                >
                                    {{ $guest->name }} ({{ $guest->email }})
                                </option>
                            @endforeach
                        </select>

                        @error('special_guest_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-sm text-gray-500">
                            Select a guest user to invite as special guest
                        </p>
                    </div>

                    {{-- Number of guests --}}
                    <div class="mb-6">
                        <label for="number_of_guests" class="block text-sm font-medium text-gray-700">
                            Number of Guests <span class="text-red-500">*</span>
                        </label>

                        <input
                            id="number_of_guests"
                            type="number"
                            name="number_of_guests"
                            min="0"
                            max="100"
                            oninput=" 
                            if (this.value > 100) this.value = 100;"
                            required
                            value="{{ old('number_of_guests', 0) }}"
                             class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                    >

                        @error('number_of_guests')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-sm text-gray-500">
                            Total number of guests attending
                        </p>
                    </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-4">
                    <a
                        href="{{ route('events.index') }}"
                        class="px-4 py-2 text-xs font-semibold text-white uppercase bg-gray-500 rounded hover:bg-gray-600"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        {{ $reservations->isEmpty() ? 'disabled' : '' }}
                        class="px-4 py-2 text-xs font-semibold text-white uppercase bg-indigo-600 rounded hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Create Event
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
