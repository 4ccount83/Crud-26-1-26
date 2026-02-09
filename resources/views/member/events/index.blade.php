@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="py-12">
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-gray-800">
                My Events Dashboard
            </h2>

            <a href="{{ route('events.create') }}"
               class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
                Create New Event
            </a>
</div>

        {{-- Empty state --}}
        @if($events->isEmpty())
            <div class="p-6 text-center bg-white shadow-sm sm:rounded-lg">
                <div class="mb-4 text-gray-400">
                    <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>

                <h3 class="mb-2 text-lg font-medium text-gray-900">
                    No Events Yet
                </h3>

                <p class="mb-4 text-gray-600">
                    You haven't created any events. Create your first event to get started!
                </p>

                <a href="{{ route('events.create') }}"
                   class="inline-flex items-center px-4 py-2 font-semibold text-white bg-blue-500 rounded hover:bg-blue-600">
                    Create Your First Event
                </a>
            </div>
        @else

            {{-- Event cards --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($events as $event)
                    <div class="transition-shadow duration-200 bg-white shadow-sm sm:rounded-lg hover:shadow-lg">
                        <div class="p-6">

                            {{-- Title --}}
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900">
                                    {{ $event->reservation->reservation_name }}
                                </h3>

                                <span class="px-3 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                                    {{ \Carbon\Carbon::parse($event->reservation->created_at)->format('F j,Y') }}
                                </span>
                            </div>

                            {{-- Details --}}
                            <div class="mb-4 space-y-3 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <span class="font-medium">Guests:</span>
                                    <span class="ml-1">{{ $event->number_of_guests }}/100</span>
                                </div>

                                {{-- Special guest --}}
                                @if($event->specialGuest)
                                    <div>
                                        <div class="font-medium">Special Guest:</div>
                                        <div class="flex items-center mt-1">
                                            @if($event->specialGuest->profile_picture)
                                                <img
                                                    src="{{ asset('storage/' . $event->specialGuest->profile_picture) }}"
                                                    class="object-cover w-8 h-8 mr-2 rounded-full"
                                                    alt="{{ $event->specialGuest->name }}"
                                                >
                                            @else
                                                <div class="flex items-center justify-center w-8 h-8 mr-2 text-xs font-bold text-purple-600 bg-purple-300 rounded-full">
                                                    {{ substr($event->specialGuest->name, 0, 1) }}
                                                </div>
                                            @endif
                                            <span>{{ $event->specialGuest->name }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-gray-400">
                                        No special guest
                                    </div>
                                @endif
                            </div>

                            {{-- Footer --}}
                            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                                <span class="text-xs text-gray-500">
                                    Created {{ $event->created_at->diffForHumans() }}
                                </span>

                                <div class="flex space-x-2">
                                    <a href="{{ route('events.edit', $event) }}"
                                       class="px-3 py-1 text-xs text-white bg-blue-500 rounded hover:bg-blue-600">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('events.destroy', $event) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this event?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="px-3 py-1 text-xs text-white bg-red-500 rounded hover:bg-red-600">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $events->links() }}
            </div>

        @endif
    </div>
</div>
@endsection
