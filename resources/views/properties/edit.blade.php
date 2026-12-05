<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property</title>
</head>
<body>
    <h1>Edit Property</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
        {{ $error }}
        @endforeach
    @endif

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

        <button type="submit">Update Property</button>
    </form>
</body>
</html>