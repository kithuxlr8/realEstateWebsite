<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Property') }}
        </h2>
    </x-slot>

    @if($errors->any())
        @foreach($errors->all() as $error)
        {{ $error }}
        @endforeach
    @endif

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg p-6">
                <form action="/properties/{{ $property->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <label for="title">Title:</label><br>
                    <input type="text" name="title" id="title" value="{{ $property->title }}"><br><br>

                    <label for="description">Description:</label><br>
                    <textarea name="description" id="description">{{ $property->description }}</textarea><br><br>

                    <label for="location">Location:</label><br>
                    <input type="text" name="location" id="location" value="{{ $property->location }}"><br><br>

                    <label for="price">Price:</label><br>
                    <input type="number" name="price" id="price" value="{{ $property->price }}"><br><br>

                    <label for="contact_number">Contact Number:</label><br>
                    <input type="number" name="contact_number" id="contact_number" value="{{ $property->contact_number }}"><br><br>

                    <label for="property_image">Property Image:</label><br>
                    <input type="file" name="property_image" id="property_image"><br><br>

                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update Property</button>
                </form>



            </div>
        </div>
    </div>

   
</x-app-layout>
