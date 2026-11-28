
@extends('layouts.app')

@section('title', 'Área do Professor | ABC Academia')

@section('content')

<div class="professor-dashboard">

    {{-- CABEÇALHO --}}
    <section class="professor-header">
        <div>
            <span class="professor-tag">ABC ACADEMIA</span>
            <h1>Área do <span>Professor</span></h1>
            <p>Gerencie suas informações e acompanhe sua rotina.</p>
        </div>

        <form action="{{ route('logout.professor') }}" method="POST">
            @csrf
            <button type="submit" class="professor-btn-sair">
                Sair da conta
            </button>
        </form>
    </section>

    {{-- PERFIL --}}
    <section class="professor-perfil-card">

        <div class="professor-avatar">
            {{ strtoupper(substr($professor->nome, 0, 1)) }}
        </div>

        <div class="professor-perfil-info">
            <span class="professor-perfil-label">PROFESSOR</span>
            <h2>{{ $professor->nome }}</h2>
            <p>{{ $professor->email }}</p>
        </div>

        <div class="professor-status">
            <span class="professor-status-dot"></span>
            Conta ativa
        </div>

    </section>

    {{-- CARDS --}}
    <section class="professor-grid">

        {{-- PERFIL PROFISSIONAL --}}
        <article class="professor-card">

            <div class="professor-card-icon">✦</div>

            <span class="professor-card-label">PROFISSIONAL</span>
            <h3>Minha especialidade</h3>

            <div class="professor-dados">
                <div>
                    <span>Especialidade</span>
                    <strong>{{ $professor->especialidade }}</strong>
                </div>
            </div>

        </article>

        {{-- AGENDA --}}
        <article class="professor-card">

            <div class="professor-card-icon">◷</div>

            <span class="professor-card-label">AGENDA</span>
            <h3>Horários das aulas</h3>

            <p>
                Consulte a programação de horários da ABC Academia
                e acompanhe a organização das aulas.
            </p>

            <a href="{{ route('horarios') }}" class="professor-card-link">
                Consultar horários →
            </a>

        </article>

        {{-- MODALIDADES --}}
        <article class="professor-card">

            <div class="professor-card-icon">◈</div>

            <span class="professor-card-label">MODALIDADES</span>
            <h3>Modalidades da academia</h3>

            <p>
                Consulte as modalidades oferecidas pela ABC Academia.
            </p>

            <a href="{{ route('modalidades') }}" class="professor-card-link">
                Ver modalidades →
            </a>

        </article>

        {{-- DADOS DA CONTA --}}
        <article class="professor-card">

            <div class="professor-card-icon">◎</div>

            <span class="professor-card-label">MINHA CONTA</span>
            <h3>Dados profissionais</h3>

            <div class="professor-dados">

                <div>
                    <span>Nome</span>
                    <strong>{{ $professor->nome }}</strong>
                </div>

                <div>
                    <span>E-mail</span>
                    <strong>{{ $professor->email }}</strong>
                </div>

                <div>
                    <span>Especialidade</span>
                    <strong>{{ $professor->especialidade }}</strong>
                </div>

                <div>
                    <span>Cadastro</span>
                    <strong>
                        {{ $professor->created_at ? $professor->created_at->format('d/m/Y') : 'Não informado' }}
                    </strong>
                </div>

            </div>

        </article>

    </section>

    {{-- DESTAQUE --}}
    <section class="professor-footer">

        <h3>Seu trabalho transforma vidas.</h3>

        <p>
            Acompanhe sua rotina, consulte os horários
            e continue ajudando nossos alunos a evoluir.
        </p>

        <a href="{{ route('horarios') }}" class="professor-btn-principal">
            Ver programação
        </a>

    </section>

</div>

@endsection