@extends('main')

@section('titulo', 'Agendar serviço - IService')

@section('conteudo')
<div class="container my-4">
    <div class="mb-4">
        <a href="{{ route('cliente.dashboard') }}" class="small text-decoration-none">&larr; Área do cliente</a>
        <h1 class="h3 fw-bold mt-2 mb-1">Serviços disponíveis</h1>
        <p class="text-muted mb-0">Escolha um serviço para continuar e selecionar a data e o horário.</p>
    </div>

    <form action="{{ route('cliente.agendamentos.create') }}" method="GET" class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <label for="busca-servico" class="visually-hidden">Pesquisar serviços</label>
            <div class="input-group">
                <input id="busca-servico" type="search" name="busca" value="{{ $busca }}" class="form-control" placeholder="Pesquisar por serviço, categoria ou técnico..." aria-label="Pesquisar serviços">
                <button type="submit" class="btn btn-primary px-4">Buscar</button>
                @if($busca !== '')
                    <a href="{{ route('cliente.agendamentos.create') }}" class="btn btn-outline-secondary">Limpar</a>
                @endif
            </div>
        </div>
    </form>

    @if($servicos->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <h2 class="h5 fw-bold">{{ $busca !== '' ? 'Nenhum serviço encontrado' : 'Ainda não há serviços cadastrados' }}</h2>
            <p class="text-muted mb-0">{{ $busca !== '' ? 'Tente outra busca ou limpe o filtro.' : 'Volte mais tarde para consultar os serviços disponíveis.' }}</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($servicos as $servico)
                <div class="col-md-6 col-xl-4">
                    <article class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="badge rounded-pill bg-primary-subtle text-primary align-self-start mb-3">{{ $servico->categoria }}</span>
                            <h2 class="h5 fw-bold">{{ $servico->titulo }}</h2>
                            <p class="small text-muted mb-3">{{ $servico->descricao ?: 'Serviço técnico especializado.' }}</p>
                            <div class="small text-muted mb-2">Técnico: {{ $servico->tecnico->usuario->nome_razao ?? 'Técnico' }}</div>
                            <div class="fw-bold text-primary mb-4">
                                R$ {{ number_format($servico->preco_base, 2, ',', '.') }}
                                {{ $servico->tipo_preco === 'Hora' ? '/ hora' : '/ serviço' }}
                            </div>
                            <a href="{{ route('cliente.agendamentos.schedule', $servico->ServicoID) }}" class="btn btn-primary rounded-pill mt-auto">Escolher horário</a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
