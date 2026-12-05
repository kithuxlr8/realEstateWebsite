<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Properties</title>
</head>
<body>
    <h1>All Properties</h1>
    @foreach ($properties as $property)
    <hr>
    <h2>{{ $property->title }}</h2>
    @if($property->property_image)
    <img src="{{asset('storage/'.$property->property_image)}}" width = "250">
    @endif
    
    <p>{{ $property->description }}</p>
    <p>Location: {{ $property->location }}</p>
    <p>Price: {{ $property->price }}</p>
    <p>Contact Number: {{ $property->contact_number }}</p>
    <p>Owner: {{ $property->user->name }}</p>
    @endforeach
    
</body>
</html>