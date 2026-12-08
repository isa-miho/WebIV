@extends('template')

@section('conteudo')
<h1>E-mails enviados</h1>

@if($modo == 'log')
    <div class="alert alert-warning">
        O sistema está com <code>MAIL_MAILER=log</code> no <code>.env</code>: os e-mails são registrados aqui e no
        <code>storage/logs/laravel.log</code>, mas <strong>não chegam</strong> na caixa de entrada do cliente.
    </div>
@endif

<table class='table table-bordered table-striped table-hover align-middle'>
    <thead>
        <tr>
            <th>Data e hora</th>
            <th>Venda</th>
            <th>Para</th>
            <th>Assunto</th>
            <th>Situação</th>
            <th>Ver</th>
        </tr>
    </thead>
    <tbody>
        @forelse($emails as $email)
        <tr>
            <td>{{ $email->enviado_em->format('d/m/Y H:i') }}</td>
            <td>
                @if($email->venda)
                    <a href="{{ url('venda/itens/'.$email->venda_id) }}">{{ $email->venda->documento }}</a>
                @else
                    <span class="text-secondary">venda excluída</span>
                @endif
            </td>
            <td>{{ $email->destinatario }}</td>
            <td>{{ $email->assunto }}</td>
            <td>
                @if($email->situacao == 'enviado')
                    <span class="badge text-bg-success">Enviado</span>
                @else
                    <span class="badge text-bg-danger">Falhou</span>
                @endif
            </td>
            <td><a class='btn btn-primary btn-sm' href='{{ url("email/ver/$email->id") }}'><i class="bi bi-envelope-open"></i></a></td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-secondary">Nenhum e-mail ainda. Eles aparecem aqui quando uma venda é finalizada.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $emails->links() }}
@endsection
