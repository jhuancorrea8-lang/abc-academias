@extends('layouts.app')

@section('title', 'Contato | ABC Academia')

@section('content')
    @php
        $whatsapp = '554730211234'; // TROQUE pelo WhatsApp real: 55 + DDD + número
        $email    = 'contato@abcacademia.com.br';
    @endphp

    <section class="page-section">
        <div class="container">
            <header class="page-header">
                <h1>Vamos começar sua jornada?</h1>
                <p>Fale com a gente por telefone ou e-mail, ou passe na academia para conhecer o espaço.</p>
            </header>

            <div class="contact-grid">
                <div>
                    <ul class="contact-list">
                        <li>
                            <span>Telefone</span>
                            <a href="tel:+{{ $whatsapp }}">(47) 3021-1234</a>
                        </li>
                        <li>
                            <span>E-mail</span>
                            <a href="mailto:{{ $email }}">{{ $email }}</a>
                        </li>
                        <li>
                            <span>Endereço</span>
                            <strong>Rua Esmael Cunha, 2652</strong>
                        </li>
                    </ul>

                    <div class="contato-botoes">
                        <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Olá! Quero saber mais sobre a ABC Academia.') }}"
                           target="_blank" rel="noopener" class="btn-contato btn-whatsapp">
                            Chamar no WhatsApp
                        </a>

                        <a href="mailto:{{ $email }}?subject={{ rawurlencode('Contato pelo site') }}"
                           class="btn-contato btn-email">
                            Enviar e-mail
                        </a>
                    </div>
                </div>

                <form class="contact-form" id="form-contato">
                    <h2>Enviar mensagem</h2>

                    <div class="field">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" autocomplete="name" required>
                    </div>

                    <div class="field">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" autocomplete="email" required>
                    </div>

                    <div class="field">
                        <label for="mensagem">Mensagem</label>
                        <textarea id="mensagem" name="mensagem" required></textarea>
                    </div>

                    <button type="submit" class="button">Enviar mensagem</button>
                    <p class="form-hint">Ao enviar, abrimos o seu aplicativo de e-mail com a mensagem pronta para você confirmar.</p>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.getElementById('form-contato').addEventListener('submit', function (e) {
        e.preventDefault();

        var campos = this.elements;
        var nome = campos.nome.value.trim();
        var email = campos.email.value.trim();
        var mensagem = campos.mensagem.value.trim();

        var assunto = 'Contato pelo site - ' + nome;
        var corpo = mensagem + '\n\n' + nome + '\n' + email;

        window.location.href = 'mailto:{{ $email }}'
            + '?subject=' + encodeURIComponent(assunto)
            + '&body=' + encodeURIComponent(corpo);
    });
</script>
@endpush