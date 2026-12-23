@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div>
    <h2>Login</h2>
    <form action="{{ route('auth.login') }}" method="post">
    @csrf
    <div class="mb-3">
        <label for="email">Email</label>
        <input class="form-control" type="email" name="email" id="email" placeholder="Digite seu email" required>
    </div>
    <div class="mb-3">
        <label for="password">Senha</label>
        <input class="form-control" type="password" name="password" id="password" placeholder="Digite sua senha" required>
    </div>

    <button type="submit" class="btn btn-primary">Entrar</button>
    <p class="text-sm">Não tem uma conta ainda? <a href="{{ route('auth.showRegister') }}">Registre uma</a>.</p>
    </form>
</div>
@endsection