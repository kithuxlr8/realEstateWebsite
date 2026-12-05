<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Properties') }}
        </h2>
        </x-slot>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        @foreach ($properties as $property)
                        <hr>
                        <h2 class="text-2xl font-bold mb-3">
                            {{ $property->title }}</h2>

                        @if($property->property_image)
                        <img src="{{asset('storage/'.$property->property_image)}}" width = "250">
                        @endif

                        <p>{{ $property->description }}</p>
                        <p>Location: {{ $property->location }}</p>
                        <p>Price: {{ $property->price }}</p>
                        <p>Contact Number: {{ $property->contact_number }}</p>
                        <p>Owner: {{ $property->user->name }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>
    