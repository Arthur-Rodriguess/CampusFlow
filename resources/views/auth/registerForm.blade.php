@extends('layouts.app')

@section('title', 'Cadastro')

@section('content')
<h2>Cadastro</h2>
<form action="{{ route('auth.register') }}" method="POST">
@csrf
    <div class="mb-3">
        <label for="name" class="form-label">Nome</label>
        <input class="form-control" type="text" name="name" id="name" placeholder="Digite seu nome">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input class="form-control" type="email" name="email" id="email" placeholder="Digite seu email">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Senha</label>
        <input class="form-control" type="password" name="password" id="password" placeholder="Digite sua senha">
    </div>
    <button class="btn btn-primary" type="submit">Cadastrar</button>
</form>
@endsection