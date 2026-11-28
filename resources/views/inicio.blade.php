
@extends('layouts.app')

@section('title', 'ABC Academia')

@section('content')
    <section class="hero" id="inicio">
        <div class="container">
            <div class="hero-content">
                <p class="eyebrow">Sua jornada começa aqui</p>
                <h1>Treine para<br>viver <span>melhor</span></h1>
                <p class="hero-description">
                    Um espaço para superar limites, cuidar de você e construir
                    uma rotina que transforma. Seu próximo passo começa hoje.
                </p>

                <a class="button" href="{{ route('planos') }}">Encontre seu plano <span aria-hidden="true">&nbsp;→</span></a>
                <span class="hero-note">7 dias para experimentar</span>

                <div class="stats">
                    <div class="stat">
                        <strong>+2 mil</strong>
                        <span>alunos ativos</span>
                    </div>
                    <div class="stat">
                        <strong>30+</strong>
                        <span>aulas por semana</span>
                    </div>
                    <div class="stat">
                        <strong>7 dias</strong>
                        <span>para experimentar</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Botão do WhatsApp -->
    <a
        href="https://wa.me/5547997025948?text=Ol%C3%A1%21%20Gostaria%20de%20conhecer%20os%20planos%20da%20academia%22."
        class="whatsapp-float"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Fale com a academia pelo WhatsApp"
    >
        <span class="whatsapp-symbol">✆</span>
        <span>Fale conosco</span>
    </a>
@endsection