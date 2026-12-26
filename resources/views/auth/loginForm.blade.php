@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="form-container container">
    <h2 class="form-title">Login</h2>
    <form action="{{ route('auth.login') }}" method="post">
    @csrf
    <div class="mb-3">
        <label for="email">Email</label>
        <input class="form-control" type="email" name="email" id="email" placeholder="Digite seu email" autofocus required>
    </div>
    <div class="mb-3">
        <label for="password">Senha</label>
        <div class="form-password-container">
            <input class="form-password-input form-control" type="password" name="password" id="password" placeholder="Digite sua senha" required>
            <img 
                class="form-password-toggle" 
                src="{{ asset('assets/eye-icon-open.png') }}"
                data-open="{{ asset('assets/eye-icon-open.png') }}"
                data-closed="{{ asset('assets/eye-icon-closed.png') }}"
                alt="Mostrar senha"
                >
        </div>
    </div>  

    <button type="submit" class="d-flex w-100 justify-content-center btn btn-primary">Entrar</button>
    <p class="text-sm mt-1">Não tem uma conta ainda? <a href="{{ route('auth.showRegister') }}">Registre uma</a>.</p>
    </form>
</div>
@endsection