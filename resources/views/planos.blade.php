@extends('layouts.app')

@section('title', 'Planos | ABC Academia')

@section('content')
    <section class="page-section">
        <div class="container">
            <header class="page-header">
                <h1>Escolha seu plano</h1>
                <p>Compare as opções e fique com a que combina com a sua rotina.</p>
            </header>

            <div class="plans-grid">
                <article class="plan-card">
                    <p class="plan-label">Para começar</p>
                    <h3>Essencial</h3>
                    <p class="price"><strong>R$ 89</strong>/mês</p>
                    <ul>
                        <li>Musculação</li>
                        <li>Avaliação inicial</li>
                        <li>Treino sob orientação</li>
                    </ul>
                    <a href="{{ route('contato') }}" class="button">Contratar</a>
                </article>

                <article class="plan-card featured">
                    <p class="plan-label">Recomendado</p>
                    <h3>Completo</h3>
                    <p class="price"><strong>R$ 129</strong>/mês</p>
                    <ul>
                        <li>Todos os acessos</li>
                        <li>Modalidades inclusas</li>
                        <li>Acompanhamento personalizado</li>
                    </ul>
                    <a href="{{ route('contato') }}" class="button">Contratar</a>
                </article>

                <article class="plan-card">
                    <p class="plan-label">Para treinar em dupla</p>
                    <h3>Parceiros</h3>
                    <p class="price"><strong>R$ 99</strong>/pessoa</p>
                    <ul>
                        <li>Treino em dupla</li>
                        <li>Suporte de equipe</li>
                        <li>Flexibilidade no horário</li>
                    </ul>
                    <a href="{{ route('contato') }}" class="button">Contratar</a>
                </article>
            </div>
        </div>
    </section>
@endsection