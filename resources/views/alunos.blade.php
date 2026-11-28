
<!DOCTYPE html>
<html lang="pt-BR">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
</head>
<body style="font-family: Arial; padding: 40px;">

    <h1>Cadastro de Aluno</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $erro)
            <p style="color: red;">{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('alunos.store') }}" method="POST">
        @csrf

        <p>
            <label>Nome:</label><br>
            <input type="text" name="nome" required>
        </p>

        <p>
            <label>E-mail:</label><br>
            <input type="email" name="email" required>
        </p>

        <p>
            <label>Telefone:</label><br>
            <input type="text" name="telefone" required>
        </p>

        <p>
            <label>Senha:</label><br>
            <input type="password" name="senha" required>
        </p>

        <p>
            <label>Confirmar Senha:</label><br>
            <input type="password" name="senha_confirmation" required>
        </p>

        <button type="submit">Cadastrar aluno</button>
    </form>

</body>
</html>
