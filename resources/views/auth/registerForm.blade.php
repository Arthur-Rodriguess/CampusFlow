@extends('layouts.app')

@section('title', 'Cadastro')

@section('content')
<div class="form-container container">
    <h2 class="form-title">Cadastro</h2>
    <form action="{{ route('auth.register') }}" method="POST">
    @csrf
        <div class="mb-3">
            <label for="name">Nome</label>
            <input class="form-control" type="text" name="name" id="name" placeholder="Digite seu nome" autofocus required>
        </div>
        <div class="mb-3">
            <label for="email">Email</label>
            <input class="form-control" type="email" name="email" id="email" placeholder="Digite seu email" required>
        </div>
        <div class="mb-3">
            <label for="password">Criar Senha</label>
            <div class="form-password-container">
                <input class="form-password-input form-control" type="password" name="password" id="password" placeholder="Digite sua senha" required>
                <img 
                    class="form-password-toggle"
                    src="{{ asset('/assets/eye-icon-open.png') }}"
                    data-open="{{ asset('/assets/eye-icon-open.png') }}"
                    data-closed="{{ asset('/assets/eye-icon-closed.png') }}"
                    alt="Mostrar senha"
                    >
            </div>
            <div class="form-text">
                A senha deve ter no mínimo 8 caracteres, uma letra e um número
            </div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Confirmar Senha</label>
            <div class="form-password-container">
                <input class="form-password-input form-control" type="password" name="password_confimation" id="passwordConfirmation" placeholder="Digite sua senha">
                <img
                    class="form-password-toggle"
                    src="{{ asset('/assets/eye-icon-open.png') }}" 
                    data-open="{{ asset('/assets/eye-icon-open.png') }}"
                    data-closed="{{ asset('/assets/eye-icon-closed.png') }}"
                    alt="Mostrar senha"
                    >
            </div>
        </div>
        <button class="d-flex justify-content-center w-100 btn btn-primary" type="submit">Cadastrar</button>
        <p class="text-sm mt-1">Já tem uma conta? <a href="{{ route('auth.showLogin') }}">Entre</a></p>
    </form>
</div>
@endsection