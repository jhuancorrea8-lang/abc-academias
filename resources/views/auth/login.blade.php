@extends('layouts.app')

@section('title', 'Entrar - ABC Academia')

@section('content')
<section class="page-section">
    <div class="container auth-container">

        <div class="auth-card">

            <div class="page-header">
                <h1>Entrar na <span>conta</span></h1>
                <p>Acesse sua conta da ABC Academia e continue sua jornada.</p>
            </div>

            @if ($errors->any())
                <div class="auth-errors">
                    @foreach ($errors->all() as $erro)
                        <p>{{ $erro }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.autenticar') }}" method="POST" class="contact-form auth-form">
                @csrf

                <div class="field">
                    <label for="email">E-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Digite seu e-mail"
                        required
                    >
                </div>

                <div class="field">
                    <label for="password">Senha</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Digite sua senha"
                        required
                    >
                </div>

                <button type="submit" class="button">ENTRAR</button>
            </form>

            <p class="auth-footer">
                Ainda não tem conta?
                <a href="{{ route('cadastro') }}">Cadastre-se</a>
            </p>

        </div>

    </div>
</section>
@endsection