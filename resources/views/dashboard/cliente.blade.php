@extends('main')

@section('titulo', 'Área do Cliente - IService')

@section('conteudo')
<div class="container my-4">
    @if(session('success'))
        <div class="alert alert-success rounded-4">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #0047AB 0%, #0095D9 100%);">
        <span class="badge bg-white text-primary rounded-pill px-3 py-1 mb-2 fw-semibold text-uppercase align-self-start">Portal do Cliente</span>
        <h1 class="h2 fw-bold mb-2">Olá, {{ $user->nome_razao }}!</h1>
        <p class="mb-0 text-white-50">Acompanhe seus serviços, ferramentas, locações, endereços e dados cadastrais em um só lugar.</p>
    </div>

    @include('dashboard.partials.area-cliente')
</div>
@endsection
