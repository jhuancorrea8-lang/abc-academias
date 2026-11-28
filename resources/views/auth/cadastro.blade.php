@extends('layouts.app')

@section('title', 'Cadastro - ABC Academia')

@section('content')

<section class="cadastro-auth">
    <div class="cadastro-auth-card">

        <h1>CRIAR CONTA</h1>

        <p class="cadastro-auth-subtitle">
            Cadastre-se na ABC Academia.
        </p>

        @if ($errors->any())
            <div class="cadastro-auth-errors">
                @foreach ($errors->all() as $erro)
                    <p>{{ $erro }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('cadastro.registrar') }}" method="POST">
            @csrf

            <div class="cadastro-auth-field">
                <label for="name">Nome completo</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Seu nome completo"
                    required
                >
            </div>

            <div class="cadastro-auth-field">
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

            <div class="cadastro-auth-field">
                <label for="password">Senha (mínimo 8 caracteres)</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    placeholder="Crie sua senha"
                    required
                >
            </div>

            <div class="cadastro-auth-field">
                <label for="password_confirmation">Confirmar senha</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Repita sua senha"
                    required
                >
            </div>

            <button type="submit" class="cadastro-auth-button">
                CADASTRAR
            </button>
        </form>

        <div class="cadastro-auth-links">
            <p>
                Já possui uma conta?
                <a href="{{ route('login') }}">Entrar</a>
            </p>

            <p>
                É professor?
                <a href="{{ route('login.professor') }}">Área do professor</a>
            </p>
        </div>

    </div>
</section>

@endsection