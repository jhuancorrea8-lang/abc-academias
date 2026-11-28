@extends('layouts.app')

@section('title', 'Horários | ABC Academia')

@section('content')
    <section class="page-section">
        <div class="container">
            <header class="page-header">
                <h1>Horários das aulas</h1>
                <p>Veja os dias, os horários e quem conduz cada modalidade.</p>

                <button type="button" class="button btn-professores" id="abrir-professores">Ver professores</button>
            </header>

            <div class="schedule-grid">
                @forelse ($horarios as $item)
                    <article class="schedule-class">
                        <h2>{{ $item['modalidade'] }}</h2>
                        <p class="teacher">Com {{ $item['professor'] }}</p>

                        <ul class="schedule-list">
                            @foreach ($item['horarios'] as $linha)
                                @php
                                    [$dias, $hora] = array_pad(explode(' - ', $linha, 2), 2, null);
                                @endphp
                                <li>
                                    @if ($hora)
                                        <span class="time">{{ $hora }}</span>
                                        <span class="days">{{ $dias }}</span>
                                    @else
                                        <span class="days">{{ $linha }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @empty
                    <p>Nenhum horário disponível no momento.</p>
                @endforelse
            </div>

            <div class="page-action">
                <a href="{{ route('contato') }}" class="button">Falar com a academia</a>
            </div>
        </div>
    </section>

    {{-- Aba (modal) com a lista de professores --}}
    <dialog id="modal-professores" class="modal-professores" aria-labelledby="titulo-professores">
        <div class="modal-professores__topo">
            <h2 id="titulo-professores">Nossos professores</h2>
            <button type="button" class="modal-professores__fechar" id="fechar-professores" aria-label="Fechar">&times;</button>
        </div>

        <ul class="modal-professores__lista">
            @forelse ($professores as $professor)
                <li class="professor-item">
                    @if (!empty($professor['foto']) && file_exists(public_path($professor['foto'])))
                        <img src="{{ asset($professor['foto']) }}" alt="Foto de {{ $professor['nome'] }}" class="professor-item__foto">
                    @else
                        <span class="professor-item__foto professor-item__foto--inicial" aria-hidden="true">
                            {{ mb_strtoupper(mb_substr($professor['nome'], 0, 1)) }}
                        </span>
                    @endif

                    <div>
                        <strong>{{ $professor['nome'] }}</strong>
                        <span class="professor-item__esp">{{ implode(' · ', $professor['especialidades']) }}</span>
                        <p>{{ $professor['biografia'] }}</p>
                    </div>
                </li>
            @empty
                <li>Nenhum professor disponível no momento.</li>
            @endforelse
        </ul>
    </dialog>

@endsection

@push('scripts')
<script>
    (function () {
        var modal = document.getElementById('modal-professores');

        document.getElementById('abrir-professores').addEventListener('click', function () {
            modal.showModal();
        });

        document.getElementById('fechar-professores').addEventListener('click', function () {
            modal.close();
        });

        // Clicar fora da caixa (no fundo escuro) também fecha
        modal.addEventListener('click', function (e) {
            if (e.target === modal) modal.close();
        });
    })();
</script>
@endpush