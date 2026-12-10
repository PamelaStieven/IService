@extends('main')

@section('titulo', 'Agendar serviço - IService')

@section('conteudo')
<div class="container my-4" style="max-width: 860px;">
    <div class="mb-4">
        <a href="{{ route('cliente.agendamentos.create') }}" class="small text-decoration-none">&larr; Voltar aos serviços</a>
        <h1 class="h3 fw-bold mt-2 mb-1">Agendar serviço</h1>
        <p class="text-muted mb-0">Escolha o período desejado. O técnico confirmará sua solicitação.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
            <div class="rounded-4 bg-light p-3 mb-4">
                <span class="badge rounded-pill bg-primary-subtle text-primary mb-2">{{ $servico->categoria }}</span>
                <h2 class="h5 fw-bold mb-1">{{ $servico->titulo }}</h2>
                <p class="small text-muted mb-2">{{ $servico->tecnico->usuario->nome_razao ?? 'Técnico' }}</p>
                <strong class="text-primary">R$ {{ number_format($servico->preco_base, 2, ',', '.') }} {{ $servico->tipo_preco === 'Hora' ? '/ hora' : '/ serviço' }}</strong>
            </div>

            <form action="{{ route('cliente.agendamentos.store') }}" method="POST">
                @csrf
                <input type="hidden" name="ServicoID" value="{{ $servico->ServicoID }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="data_hora_inicio" class="form-label">Data e hora de início</label>
                        <input id="data_hora_inicio" name="data_hora_inicio" type="datetime-local" class="form-control" value="{{ old('data_hora_inicio') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="data_hora_fim" class="form-label">Data e hora de término</label>
                        <input id="data_hora_fim" name="data_hora_fim" type="datetime-local" class="form-control" value="{{ old('data_hora_fim') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>
                </div>
                <div class="mt-4 d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('cliente.agendamentos.create') }}" class="btn btn-light rounded-pill px-4">Voltar</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Solicitar agendamento</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
