<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Properties') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($properties as $property)
                <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                    @if($property->property_image)
                        <img src="{{asset('storage/'.$property->property_image)}}" class="w-full h-56 object-cover" alt="Property Image">
                    @endif

                    <div class="p-5">
                        <h3 class="text-xl font-semibold mb-2">
                            {{ $property->title }}
                        </h3>
                        <p class="text-gray-600 mb-3">
                         {{ $property->description }}
                        </p>
                        <p class="mb-2">
                         Location: {{ $property->location }}
                        </p>
                        <p class="mb-2">
                         Price: {{ $property->price }}
                        </p>
                        <p class="mb-2">
                            Contact: {{ $property->contact_number }}
                        </p>
                        <div class="flex gap-3 mt-4">
                            <a href="/properties/{{$property->id}}/edit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                Edit
                            </a>
                            <form method="POST"  action="/properties/{{$property->id}}" style="display:inline;">
                             @csrf
                             @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>


</x-app-layout>