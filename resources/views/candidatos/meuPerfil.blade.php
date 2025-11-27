<!-- resources/views/candidatos/meuPerfil.blade.php -->
@extends('layouts.app')

@section('content')
    <h1>Meu Perfil de Candidato</h1>
    <p>Bem-vindo, {{ Auth::user()->nome }}</p>
@endsection
