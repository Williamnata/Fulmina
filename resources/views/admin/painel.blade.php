@extends('admin.layout')
@section('conteudo')
<div class="d-flex justify-content-between mb-3">
  <h1 class="h3">Depoimentos</h1>
  <form method="post" action="{{ route('admin.sair') }}">@csrf<button class="btn btn-outline-secondary">Sair</button></form>
</div>
@forelse ($itens as $d)
<div class="card mb-3"><div class="card-body">
  <span class="badge {{ $d->aprovado ? 'text-bg-success' : 'text-bg-warning' }}">{{ $d->aprovado ? 'Publicado' : 'Aguardando aprovação' }}</span>
  <p class="my-2">{{ $d->texto }}</p>
  <p><b>{{ $d->nome }}</b>, {{ $d->cargo }} {{ $d->empresa }}</p>
  <div class="d-flex gap-2">
    <form method="post" action="{{ route('admin.alternar', $d) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-primary">{{ $d->aprovado ? 'Ocultar' : 'Aprovar' }}</button></form>
    <form method="post" action="{{ route('admin.excluir', $d) }}" onsubmit="return confirm('Excluir este depoimento?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Excluir</button></form>
  </div>
</div></div>
@empty
<p>Nenhum depoimento ainda.</p>
@endforelse
@endsection
