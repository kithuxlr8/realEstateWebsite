<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Properties</title>
</head>
<body>
    <h1>My Properties</h1>

@foreach ($properties as $property)

    <hr>

    <h3>{{ $property->title }}</h3>
     @if($property->property_image)
    <img src="{{asset('storage/'.$property->property_image)}}" width = "250">
    @endif

    <p>{{ $property->description }}</p>

    <p>Location: {{ $property->location }}</p>

    <p>Price: {{ $property->price }}</p>

    <p>Contact: {{ $property->contact_number }}</p>

    <a href="/properties/{{$property->id}}/edit">Edit</a>
    <form method="POST" 
        action="/properties/{{$property->id}}" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>

@endforeach
</body>
</html>