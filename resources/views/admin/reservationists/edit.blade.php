@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <h2 class="mb-6 text-xl font-semibold leading-tight text-gray-800">
            Edit Reservationist
        </h2>

        <div class="p-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <form method="POST" action="{{ route('reservationists.update', $reservationist) }}">
                @csrf
                @method('PUT')

                {{-- Member --}}
                <div class="mb-6">
                    <label for="user_id" class="block text-sm font-medium text-gray-700">
                        Reserver (Member) <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="user_id"
                        name="user_id"
                        required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">Select a Member</option>
                        @foreach($members as $member)
                            <option
                                value="{{ $member->id }}"
                                {{ old('user_id', $reservationist->user_id) == $member->id ? 'selected' : '' }}
                            >
                                {{ $member->name }} ({{ $member->email }})
                            </option>
                        @endforeach
                    </select>

                    @error('user_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Reservation --}}
                <div class="mb-6">
                    <label for="reservation_id" class="block text-sm font-medium text-gray-700">
                        Reservation <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="reservation_id"
                        name="reservation_id"
                        required
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">Select a Reservation</option>
                        @foreach($reservations as $reservation)
                            <option
                                value="{{ $reservation->id }}"
                                {{ old('reservation_id', $reservationist->reservation_id) == $reservation->id ? 'selected' : '' }}
                            >
                                {{ $reservation->reservation_name }} — {{ $reservation->hour_of_reservation }}
                            </option>
                        @endforeach
                    </select>

                    @error('reservation_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-4">
                    <a
                        href="{{ route('reservationists.index') }}"
                        class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase bg-gray-500 rounded hover:bg-gray-600"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase bg-indigo-600 rounded hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Update Reservationist
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
