@extends('layouts.app')

@section('title', 'Login')

@section('conteudo')

<style>
    /* Tela toda desfocada e bloqueada */
    .fullscreen-blur {
        position: fixed;
        inset: 0;
        backdrop-filter: blur(6px);
        background: rgba(0, 0, 0, 0.2); /* leve escurecida opcional */
        z-index: 9999; 
        pointer-events: auto !important;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Bloqueia qualquer clique fora do card */
    body *:not(.fullscreen-blur):not(.fullscreen-blur *) {
        pointer-events: none !important;
    }
</style>

<div class="fullscreen-blur">
    <div class="card shadow-lg p-4" style="max-width: 420px; width: 100%;">
        
        <h2 class="text-center mb-4 text-primary fw-bold">
            <i class="bi bi-person-circle"></i> Login
        </h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Erro!</strong> Verifique os dados informados.
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" required placeholder="Digite seu email">
            </div>

            <!-- Senha -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Senha</label>
                <input type="password" name="senha" class="form-control" required placeholder="Digite sua senha">
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">
                    Manter conectado
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>

        <div class="text-center mt-3">
            <span class="text-muted">Ainda não tem conta?</span><br>
            <a href="{{ route('register') }}" class="text-primary fw-semibold">
                Criar conta
            </a>
        </div>

    </div>
</div>

@endsection
