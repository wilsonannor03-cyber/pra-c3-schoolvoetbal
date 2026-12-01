<!DOCTYPE html>
<html>
<head>
    <title>Schoolvoetbal Registreren</title>
    @vite(['resources/css/app.css'])
</head>
<body>

<form action="/register" method="POST">
    @csrf

    <h1>⚽ Schoolvoetbal</h1>

    <label for="name">Naam</label>
    <input type="text" id="name" name="name" placeholder="Voer je naam in">

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" placeholder="Voer je e-mail in">

    <label for="password">Wachtwoord</label>
    <input type="password" id="password" name="password" placeholder="Voer je wachtwoord in">

    <input type="submit" value="Registreren">
</form>

</body>
</html>
