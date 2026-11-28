@extends('layouts.app')

@section('title', 'Minha Área | ABC Academia')

@section('content')

@php
    $usuario = Auth::user();
@endphp

<div class="aluno-dashboard">

    {{-- CABEÇALHO --}}
    <section class="dashboard-header">
        <div>
            <span class="dashboard-tag">ABC ACADEMIA</span>
            <h1>Minha <span>Área</span></h1>
            <p>Bem-vindo ao seu espaço pessoal de treino.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-sair">
                Sair da conta
            </button>
        </form>
    </section>

    {{-- PERFIL --}}
    <section class="perfil-card">
        <div class="perfil-avatar">
            {{ strtoupper(substr($usuario->name, 0, 1)) }}
        </div>

        <div class="perfil-info">
            <span class="perfil-label">ALUNO</span>
            <h2>{{ $usuario->name }}</h2>
            <p>{{ $usuario->email }}</p>
        </div>

        <div class="perfil-status">
            <span class="status-dot"></span>
            Conta ativa
        </div>
    </section>

    {{-- CARDS --}}
    <section class="dashboard-grid">

        {{-- PLANO --}}
        <article class="dashboard-card">
            <div class="card-icon">✦</div>
            <span class="card-label">MEU PLANO</span>
            <h3>Plano contratado</h3>

            <p class="card-description">
                Seu plano será exibido aqui quando estiver vinculado
                à sua conta.
            </p>

            <a href="{{ route('planos') }}" class="card-link">
                Ver planos →
            </a>
        </article>

        {{-- MODALIDADES --}}
        <article class="dashboard-card">
            <div class="card-icon">◈</div>
            <span class="card-label">TREINAMENTO</span>
            <h3>Minhas modalidades</h3>

            <p class="card-description">
                Aqui aparecerão as modalidades associadas à sua matrícula.
            </p>

            <a href="{{ route('modalidades') }}" class="card-link">
                Explorar modalidades →
            </a>
        </article>

        {{-- HORÁRIOS --}}
        <article class="dashboard-card">
            <div class="card-icon">◷</div>
            <span class="card-label">AGENDA</span>
            <h3>Horários das aulas</h3>

            <p class="card-description">
                Consulte os horários disponíveis das aulas da academia.
            </p>

            <a href="{{ route('horarios') }}" class="card-link">
                Consultar horários →
            </a>
        </article>

        {{-- CONTA --}}
        <article class="dashboard-card">
            <div class="card-icon">◎</div>
            <span class="card-label">MINHA CONTA</span>
            <h3>Dados pessoais</h3>

            <div class="dados-conta">
                <div>
                    <span>Nome</span>
                    <strong>{{ $usuario->name }}</strong>
                </div>

                <div>
                    <span>E-mail</span>
                    <strong>{{ $usuario->email }}</strong>
                </div>

                <div>
                    <span>Cadastro</span>
                    <strong>
                        {{ $usuario->created_at ? $usuario->created_at->format('d/m/Y') : 'Não informado' }}
                    </strong>
                </div>
            </div>
        </article>

    </section>

    {{-- RODAPÉ DO PAINEL --}}
    <section class="dashboard-footer">
        <h3>Seu próximo treino começa aqui.</h3>
        <p>
            Mantenha a consistência, acompanhe sua jornada
            e continue evoluindo.
        </p>

        <a href="{{ route('horarios') }}" class="btn-treinar">
            Ver horários das aulas
        </a>
    </section>

</div>

@endsection