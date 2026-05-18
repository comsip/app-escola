<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detalhes do Estudante</title>
</head>

<body>

    <h1>Detalhes do Estudante</h1>
    <p>Nome : {{ $estudante['nome'] }}</p>
    <p>Email : {{ $estudante['email'] }}</p>
    <a href="{{ route('estudantes.index') }}">Voltar para a Lista</a>
</body>

</html>
