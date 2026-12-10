@extends('main')

@section('titulo', 'Meus Serviços')

@section('conteudo')
<div class="container my-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h1 class="h2 fw-bold text-dark mb-1">Meus Serviços</h1>
            <p class="text-muted mb-0">Gerencie os serviços oferecidos no seu perfil técnico.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('tecnico.servicos.create') }}" class="btn btn-primary rounded-pill px-4">
                + Cadastrar Serviço
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Serviço</th>
                        <th>Categoria</th>
                        <th>Preço base</th>
                        <th>Tipo de preço</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dados as $servico)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-semibold text-dark">{{ $servico->titulo }}</span>
                                @if($servico->descricao)
                                    <div class="text-muted small">{{ $servico->descricao }}</div>
                                @endif
                            </td>
                            <td>{{ $servico->categoria }}</td>
                            <td>R$ {{ number_format($servico->preco_base, 2, ',', '.') }}</td>
                            <td>{{ $servico->tipo_preco === 'Hora' ? 'Por hora' : 'Por serviço' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                Você ainda não cadastrou serviços.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
