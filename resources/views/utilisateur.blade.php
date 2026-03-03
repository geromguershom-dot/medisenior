<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Utilisateur</title>
</head>
<body>
    <h1>Informations de l'utilisateur</h1>
    <ul>
        @foreach ($datas as $cle => $value)
            <li><b>{{ $cle }}</b>: {{ $value }}</li>
        @endforeach
    </ul>
</body>
</html>
 