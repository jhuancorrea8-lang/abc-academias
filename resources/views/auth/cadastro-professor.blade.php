@extends('layouts.app')

@section('title', 'Cadastro de Professor - ABC Academia')

@section('content')

<section class="container" style="max-width: 600px; margin: 50px auto; padding: 30px;">

    <h1>Cadastro de <span>Professor</span></h1>

    <p>Cadastre seus dados para acessar a área de professores.</p>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            @foreach ($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('cadastro.professor.registrar') }}" method="POST">
        @csrf

        <div style="margin-bottom: 20px;">
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome"
                value="{{ old('nome') }}" required
                style="width: 100%; padding: 12px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}" required
                style="width: 100%; padding: 12px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="especialidade">Especialidade</label>
            <input type="text" id="especialidade" name="especialidade"
                value="{{ old('especialidade') }}" required
                placeholder="Ex.: Musculação, Pilates..."
                style="width: 100%; padding: 12px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password"
                required minlength="8"
                style="width: 100%; padding: 12px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="password_confirmation">Confirmar senha</label>
            <input type="password" id="password_confirmation"
                name="password_confirmation" required
                style="width: 100%; padding: 12px;">
        </div>

        <button type="submit" style="padding: 12px 25px;">
            Cadastrar
        </button>
    </form>

    <p style="margin-top: 25px;">
        Já possui cadastro?
        <a href="{{ route('login.professor') }}">Entrar como professor</a>
    </p>

</section>

@endsection