@extends('main')

@section('titulo', 'Minhas ferramentas - IService')

@section('conteudo')
<div class="container my-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <a href="{{ route('cliente.dashboard') }}" class="small text-decoration-none">&larr; Área do cliente</a>
            <h1 class="h3 fw-bold mt-2 mb-1">Minhas ferramentas</h1>
            <p class="text-muted mb-0">Cadastre ferramentas e acompanhe a disponibilidade para locação.</p>
        </div>
        <a href="{{ route('cliente.ferramentas.create') }}" class="btn btn-primary rounded-pill px-4">Cadastrar ferramenta</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="row g-4">
        @forelse($ferramentas as $ferramenta)
            <div class="col-md-6 col-xl-4">
                <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    @if($ferramenta->imagem)
                        <img src="{{ route('equipamentos.imagem', $ferramenta->EquipID) }}" alt="{{ $ferramenta->nome }}" class="w-100" style="height:190px;object-fit:cover">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between gap-2">
                            <h2 class="h5 fw-bold">{{ $ferramenta->nome }}</h2>
                            <span class="badge rounded-pill {{ $ferramenta->status === 'Disponível' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark' }}">{{ $ferramenta->status }}</span>
                        </div>
                        <p class="small text-muted mb-1">{{ $ferramenta->modelo }} · {{ $ferramenta->estado_conservacao }}</p>
                        <p class="small flex-grow-1">{{ $ferramenta->descricao_tecnica }}</p>
                        <p class="fw-bold mb-3">R$ {{ number_format($ferramenta->valor_diaria, 2, ',', '.') }} / diária</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('cliente.ferramentas.edit', $ferramenta->EquipID) }}" class="btn btn-sm btn-outline-primary rounded-pill">Editar</a>
                            @if($ferramenta->status === 'Disponível')
                                <form action="{{ route('cliente.ferramentas.destroy', $ferramenta->EquipID) }}" method="POST" onsubmit="return confirm('Remover esta ferramenta?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill">Remover</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                    <h2 class="h5 fw-bold">Você ainda não cadastrou ferramentas</h2>
                    <p class="text-muted">Cadastre uma ferramenta para disponibilizá-la para locação.</p>
                    <a href="{{ route('cliente.ferramentas.create') }}" class="btn btn-primary rounded-pill px-4 align-self-center">Cadastrar primeira ferramenta</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
