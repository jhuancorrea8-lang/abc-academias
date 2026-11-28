@extends('layouts.app')

@section('title', 'Modalidades | ABC Academia')

@section('content')
    <section class="page-section">
        <div class="container">
            <header class="page-header">
                <h1>Escolha o treino ideal para você</h1>
                <p>Conheça as modalidades da academia e veja o professor e os horários de cada uma.</p>
            </header>

            <div id="lista-modalidades" class="classes-grid classes-grid--two">
                <p class="estado-lista">Carregando modalidades…</p>
            </div>

            <div id="detalhes-modalidade" class="detalhes-modalidade" aria-live="polite">
                Clique em "Ver horários" em uma modalidade para ver o professor e os dias das aulas.
            </div>

            <div class="page-action">
                <a href="{{ route('planos') }}" class="button">Ver planos</a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>

async function carregarModalidades() {
    const lista = document.getElementById(
        'lista-modalidades'
    );

    try {
        const resposta = await fetch('/api/modalidades');

        if (!resposta.ok) {
            throw new Error('Erro ao consultar modalidades');
        }

        const modalidades = await resposta.json();

        lista.innerHTML = '';

        modalidades.forEach(modalidade => {
            const card = document.createElement('div');
            card.className = 'card-modalidade';

            const titulo = document.createElement('h3');
            titulo.textContent = modalidade.nome;

            const descricao = document.createElement('p');
            descricao.textContent = modalidade.descricao;

            const botao = document.createElement('button');
            botao.textContent = 'Ver horários';
            botao.className = 'btn-horarios';

            botao.addEventListener('click', () => {
                carregarHorarios(modalidade.id);

                document.getElementById('detalhes-modalidade')
                    .scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });

            card.appendChild(titulo);
            card.appendChild(descricao);
            card.appendChild(botao);

            lista.appendChild(card);
        });

    } catch (erro) {
        console.error(erro);
        lista.textContent =
            'Erro ao carregar modalidades.';
    }
}

let consultaAtual = 0;

async function carregarHorarios(id) {
    const detalhes = document.getElementById(
        'detalhes-modalidade'
    );

    const consulta = ++consultaAtual;

    detalhes.textContent = 'Carregando horários...';

    try {
        const resposta = await fetch(
            `/api/modalidades/${id}/horarios`
        );

        if (!resposta.ok) {
            throw new Error('Erro ao consultar horários');
        }

        const dados = await resposta.json();

        if (consulta !== consultaAtual) return;

        detalhes.innerHTML = '';

        const titulo = document.createElement('h3');
        titulo.textContent = dados.modalidade;

        const professor = document.createElement('p');
        professor.textContent =
            'Professor(a): ' + dados.professor;

        const subtitulo = document.createElement('h4');
        subtitulo.textContent = 'Horários disponíveis:';

        const lista = document.createElement('ul');

        dados.horarios.forEach(horario => {
            const item = document.createElement('li');
            item.textContent = horario;
            lista.appendChild(item);
        });

        detalhes.appendChild(titulo);
        detalhes.appendChild(professor);
        detalhes.appendChild(subtitulo);
        detalhes.appendChild(lista);

    } catch (erro) {
        if (consulta !== consultaAtual) return;

        console.error(erro);
        detalhes.textContent =
            'Não foi possível carregar os horários.';
    }
}

carregarModalidades();

</script>
@endpush