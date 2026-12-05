<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Add New Property</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
        {{ $error }}
        @endforeach
    @endif

    <form method="POST" action="/properties" enctype="multipart/form-data">
        @csrf
        <div>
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

            <button type ="submit">Add Property</button>

        </div></form>
</body>
</html>
