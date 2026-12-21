@extends('admin.layout')
@section('conteudo')
<h1 class="h3">Painel Fulmina</h1>
@error('email')<div class="alert alert-danger">{{ $message }}</div>@enderror
<form method="post" action="{{ route('login') }}">
  @csrf
  <input class="form-control my-2" type="email" name="email" placeholder="E-mail" required>
  <input class="form-control my-2" type="password" name="password" placeholder="Senha" required>
  <button class="btn btn-primary">Entrar</button>
</form>
@endsection
