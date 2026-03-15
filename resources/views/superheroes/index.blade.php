<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>

<h1>All Superheroes</h1>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Gender</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($superheroes as $superhero)
        <tr>
            <td>{{ $superhero->id }}</td>
            <td>{{ $superhero->name }}</td>
            <td>{{ $superhero->gender }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>