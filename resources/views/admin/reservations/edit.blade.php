@extends('layouts.app')

@section('title', 'Edit Reservation')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="p-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">

            <h2 class="mb-6 text-xl font-semibold text-gray-800">
                Edit Reservation
            </h2>

            <form method="POST" action="{{ route('reservations.update', $reservation) }}">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="reservation_name" class="block text-sm font-medium text-gray-700">
                        Reservation Name <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="reservation_name"
                        type="text"
                        name="reservation_name"
                        value="{{ old('reservation_name', $reservation->reservation_name) }}"
                        required
                        autofocus
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('reservation_name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="hour_of_reservation" class="block text-sm font-medium text-gray-700">
                        Hour of Reservation <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="hour_of_reservation"
                        type="text"
                        name="hour_of_reservation"
                        value="{{ old('hour_of_reservation', $reservation->hour_of_reservation) }}"
                        required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('hour_of_reservation')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                 
                </div>

                <div class="flex items-center justify-end gap-4">
                    <a href="{{ route('reservations.index') }}"
                       class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase bg-gray-500 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Update Reservation
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
