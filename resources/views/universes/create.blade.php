<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>

<h1>Create Superhero</h1>

<form action="{{ route('superheroes.store') }}" method="POST">
    @csrf

    <label>Name *</label>
    <input type="text" name="name" />
    <br><br>

    <label>Real Name *</label>
    <input type="text" name="real_name" />
    <br><br>

    <label>Gender *</label>
    <select name="gender">
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select>
    <br><br>

    <label>Universe *</label>
    <input type="text" name="universe_id" />
    <br><br>

    <input type="submit" value="Create Superhero" />
</form>

</body>
</html>