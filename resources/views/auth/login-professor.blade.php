@extends('layouts.app')

@section('title', 'Login Professor - ABC Academia')

@section('content')

<section class="professor-auth">
    <div class="professor-auth-card">

        <h1>ENTRAR</h1>

        <p class="professor-auth-subtitle">
            Acesse sua conta de professor da ABC Academia.
        </p>

        @if (session('sucesso'))
            <div class="professor-auth-success">
                {{ session('sucesso') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="professor-auth-errors">
                @foreach ($errors->all() as $erro)
                    <p>{{ $erro }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.professor.autenticar') }}" method="POST">
            @csrf

            <div class="professor-auth-field">
                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Seu e-mail"
                    required
                >
            </div>

            <div class="professor-auth-field">
                <label for="password">Senha</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Sua senha"
                    required
                >
            </div>

            <button type="submit" class="professor-auth-button">
                ENTRAR
            </button>
        </form>

        <div class="professor-auth-links">
            <p>
                Ainda não possui conta?
                <a href="{{ route('cadastro.professor') }}">Cadastre-se</a>
            </p>

            <p>
                <a href="{{ route('login') }}">Entrar como aluno</a>
            </p>
        </div>

    </div>
</section>

@endsection