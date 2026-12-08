@extends('template')

@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">E-mail</h1>
    <a href="{{ url('email/listar') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <p class="mb-1"><strong>Para:</strong> {{ $email->destinatario }}</p>
        <p class="mb-1"><strong>Assunto:</strong> {{ $email->assunto }}</p>
        <p class="mb-1"><strong>Data:</strong> {{ $email->enviado_em->format('d/m/Y H:i') }}</p>
        <p class="mb-0"><strong>Situação:</strong>
            @if($email->situacao == 'enviado')
                <span class="badge text-bg-success">Enviado</span>
            @else
                <span class="badge text-bg-danger">Falhou</span>
            @endif
        </p>
        @if($email->erro)
            <div class="alert alert-danger mt-2 mb-0"><strong>Motivo:</strong> {{ $email->erro }}</div>
        @endif
    </div>
</div>

<h5>Como o cliente recebe</h5>
{{-- o e-mail aparece dentro de um quadro, separado do resto da página --}}
<iframe srcdoc="{{ $email->corpo }}" class="w-100 border rounded bg-white" style="height: 700px;"></iframe>
@endsection
