@extends('layouts.app')
 
@section('title', 'Sobre | ABC Academia')

@section('content')
    <section class="page-section">
        <div class="container">
            <header class="page-header">
                <h1>Sobre a academia</h1>
                <p>A ABC Academia nasceu em 2018 com uma ideia simples: tornar o treino uma parte prazerosa e sustentável da vida de cada pessoa.</p>
            </header>

            <div class="about-grid">
                <div class="about-copy">
                    <article>
                        <h3>Nosso propósito</h3>
                        <p>Oferecer um ambiente acolhedor para quem está começando e desafiador para quem quer evoluir, sempre respeitando o ritmo e os objetivos individuais.</p>
                    </article>

                    <article>
                        <h3>Uma estrutura feita para você</h3>
                        <p>São mais de 1.200 m² com área de musculação, estúdio para aulas coletivas, espaço funcional, sala de Pilates, vestiários completos e área de recuperação.</p>
                    </article>
                </div>

                <div class="about-features">
                    <article class="about-card">
                        <h3>Equipe qualificada</h3>
                        <p>Profissionais presentes para orientar seu treino.</p>
                    </article>

                    <article class="about-card">
                        <h3>Acompanhamento próximo</h3>
                        <p>Avaliações e ajustes para manter seu progresso.</p>
                    </article>

                    <article class="about-card">
                        <h3>Ambiente de respeito</h3>
                        <p>Um espaço seguro para todos os níveis.</p>
                    </article>
                </div>
            </div>

            <div class="page-action">
                <a href="{{ route('modalidades') }}" class="button">Conhecer as modalidades</a>
            </div>
        </div>
    </section>
@endsection