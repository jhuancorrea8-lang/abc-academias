<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ABC Academia')</title>

    <link rel="stylesheet" href="{{ asset('academia.css') }}">
</head>
<body>

    <header class="header">
        <div class="container nav">

            <a href="{{ route('inicio') }}" class="logo">
                ABC<span>ACADEMIA</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('inicio') }}">Início</a>
                <a href="{{ route('sobre') }}">Sobre</a>
                <a href="{{ route('modalidades') }}">Modalidades</a>
                <a href="{{ route('planos') }}">Planos</a>
                <a href="{{ route('contato') }}">Contato</a>

                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="button">Sair</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Entrar</a>
                    <a href="{{ route('cadastro') }}" class="button">Cadastre-se</a>
                @endauth
            </nav>

        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-content">
            <p>© {{ date('Y') }} ABC Academia</p>
            <p>Treine para viver melhor.</p>
        </div>
    </footer>

</body>
</html>