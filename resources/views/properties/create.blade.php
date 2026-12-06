<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Property') }}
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
                <form method="POST" action="/properties" enctype="multipart/form-data">
                @csrf
                
                    <label for="title">Title:</lable>
                    <input type="text" name= "title"><br><br>

                    <label for="description">Description:</lable>
                    <textarea name= "description"></textarea><br><br>

                    <label for="location">Location:</lable>
                    <input type="text" name= "location"><br><br>

                    <label for="price">Price:</lable>
                    <input type="number" name= "price"><br><br>

                    <label for="contact_number">Contact Number:</lable>
                    <input type="number" name= "contact_number"><br><br>

                    <label for="property_image">Property Image:</lable>
                    <input type="file" name= "property_image"><br><br>

                    <button type ="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add Property</button>

                
            </form>
            </div>
        </div>
    </div>
</x-app-layout>
