@extends('main')

@section('titulo', 'Alugar ferramentas - IService')

@section('conteudo')
<div class="container my-4">
    <div class="mb-4">
        <a href="{{ route('cliente.dashboard') }}" class="small text-decoration-none">&larr; Área do cliente</a>
        <h1 class="h3 fw-bold mt-2 mb-1">Alugar ferramentas</h1>
        <p class="text-muted mb-0">Encontre uma ferramenta disponível e informe o período da locação.</p>
    </div>

    <form action="{{ route('cliente.locacoes.create') }}" method="GET" class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <label for="busca-ferramenta" class="visually-hidden">Pesquisar ferramenta</label>
            <div class="input-group">
                <input id="busca-ferramenta" type="search" name="busca" value="{{ $busca }}" class="form-control" placeholder="Pesquisar por ferramenta, modelo ou descrição..." aria-label="Pesquisar ferramentas">
                <button type="submit" class="btn btn-primary px-4">Pesquisar</button>
                @if($busca !== '')
                    <a href="{{ route('cliente.locacoes.create') }}" class="btn btn-outline-secondary">Limpar</a>
                @endif
            </div>
        </div>
    </form>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if($ferramentas->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <h2 class="h5 fw-bold">{{ $busca !== '' ? 'Nenhuma ferramenta encontrada' : 'Nenhuma ferramenta disponível no momento' }}</h2>
            <p class="text-muted mb-0">{{ $busca !== '' ? 'Tente outra palavra ou limpe a pesquisa.' : 'Volte mais tarde para consultar novas ferramentas.' }}</p>
        </div>
    @else
        <form action="{{ route('cliente.locacoes.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-4">
                @foreach($ferramentas as $ferramenta)
                    <div class="col-md-6 col-xl-4">
                        <label class="card h-100 border rounded-4 overflow-hidden p-0">
                            @if($ferramenta->imagem)
                                <img src="{{ route('equipamentos.imagem', $ferramenta->EquipID) }}" alt="{{ $ferramenta->nome }}" class="w-100" style="height:180px;object-fit:cover">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-light text-muted" style="height:180px">Sem foto cadastrada</div>
                            @endif
                            <div class="card-body">
                                <div class="d-flex gap-2 align-items-start">
                                    <input type="radio" name="EquipID" value="{{ $ferramenta->EquipID }}" required class="form-check-input mt-1" @checked((string) old('EquipID') === (string) $ferramenta->EquipID)>
                                    <div>
                                        <h2 class="h5 fw-bold mb-1">{{ $ferramenta->nome }}</h2>
                                        <p class="small text-muted mb-2">{{ $ferramenta->modelo }} · {{ $ferramenta->estado_conservacao }}</p>
                                    </div>
                                </div>
                                <p class="small mb-2">{{ $ferramenta->descricao_tecnica }}</p>
                                <p class="small text-muted mb-1">Disponibilizada por {{ $ferramenta->usuario->nome_razao ?? 'Cliente IService' }}</p>
                                <p class="fw-bold text-primary mb-0">R$ {{ number_format($ferramenta->valor_diaria, 2, ',', '.') }} / diária</p>
                            </div>
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Período da locação</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="data_retirada" class="form-label">Retirada</label>
                            <input id="data_retirada" name="data_retirada" type="datetime-local" class="form-control" value="{{ old('data_retirada') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="data_devolucao" class="form-label">Devolução</label>
                            <input id="data_devolucao" name="data_devolucao" type="datetime-local" class="form-control" value="{{ old('data_devolucao') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 mt-4">Solicitar locação</button>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection
