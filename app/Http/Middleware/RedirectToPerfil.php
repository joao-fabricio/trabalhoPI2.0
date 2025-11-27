<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectToPerfil
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $usuario = Auth::user();

        if (!$usuario) {
            return redirect()->route('login'); // não logado
        }

        switch($usuario->tipo) {
            case 'candidato':
                return redirect()->route('candidatos.meuPerfil');
            case 'prestador':
                return redirect()->route('prestadores.meusDados');
            case 'empresa':
                return redirect()->route('empresas.index');
            case 'admin':
                return redirect()->route('usuarios.perfil');
            default:
                abort(403, 'Tipo de usuário inválido');
        }
    }
}
