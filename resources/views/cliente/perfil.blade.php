@extends('main')

@section('titulo', 'Usuário - IService')

@section('conteudo')
<div class="container my-4" style="max-width: 900px;">
    <div class="mb-4">
        <a href="{{ route($usuario->tipo === 'Técnico' ? 'tecnico.dashboard' : 'cliente.dashboard') }}" class="small text-decoration-none">&larr; Voltar ao painel</a>
        <h1 class="h3 fw-bold mt-2 mb-1">Usuário</h1>
        <p class="text-muted mb-0">Atualize seus dados pessoais e informações de acesso.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('cliente.perfil.update') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4">
        @csrf
        @method('PUT')
        <div class="card-body p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4">
                @if($usuario->foto)
                    <img src="{{ route('usuario.foto', $usuario->UserID) }}" alt="Foto de {{ $usuario->nome_razao }}" class="rounded-circle object-fit-cover" style="width: 76px; height: 76px;">
                @else
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold fs-3" style="width: 76px; height: 76px;">
                        {{ mb_substr($usuario->nome_razao, 0, 1) }}
                    </div>
                @endif
                <div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary">{{ $usuario->tipo }}</span>
                    <div class="small text-muted mt-1">Os dados profissionais do técnico são gerenciados no perfil técnico.</div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome_razao" class="form-label">Nome completo ou razão social</label>
                    <input id="nome_razao" name="nome_razao" class="form-control" maxlength="55" value="{{ old('nome_razao', $usuario->nome_razao) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">E-mail</label>
                    <input id="email" name="email" type="email" class="form-control" maxlength="55" value="{{ old('email', $usuario->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="cpf_cnpj" class="form-label">CPF ou CNPJ</label>
                    <input id="cpf_cnpj" name="cpf_cnpj" class="form-control" maxlength="18" value="{{ old('cpf_cnpj', $usuario->cpf_cnpj) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="telefone" class="form-label">Telefone</label>
                    <input id="telefone" name="telefone" class="form-control" maxlength="14" value="{{ old('telefone', $usuario->telefone) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="data_nascimento" class="form-label">Data de nascimento / fundação</label>
                    <input id="data_nascimento" name="data_nascimento" type="date" class="form-control" value="{{ old('data_nascimento', $usuario->data_nascimento ? $usuario->data_nascimento->format('Y-m-d') : '') }}" required>
                </div>
                <div class="col-md-6">
                    <label for="foto" class="form-label">Foto do perfil</label>
                    <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                    <div class="form-text">JPG, PNG ou WEBP; até 5 MB.</div>
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label">Nova senha <span class="text-muted">(opcional)</span></label>
                    <input id="password" name="password" type="password" class="form-control" minlength="6" autocomplete="new-password">
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">Confirme a nova senha</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" minlength="6" autocomplete="new-password">
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary px-4">Salvar alterações</button>
            </div>
        </div>
    </form>

    <section class="card border-0 shadow-sm rounded-4 mt-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">Meus endereços</h2>
                    <p class="small text-muted mb-0">Endereços vinculados à sua conta.</p>
                </div>
                <a href="{{ route('cliente.enderecos.index') }}" class="btn btn-outline-primary btn-sm">Gerenciar endereços</a>
            </div>
            @forelse($enderecos as $endereco)
                <div class="border-top py-3">
                    <strong>{{ $endereco->apelido }}</strong>
                    <div class="small text-muted">{{ $endereco->rua }}, {{ $endereco->numero }} · {{ $endereco->bairro }}</div>
                    <div class="small text-muted">{{ $endereco->cidade }}, {{ $endereco->estado }} {{ $endereco->cep }}</div>
                </div>
            @empty
                <p class="border-top pt-3 mb-0 small text-muted">Você ainda não cadastrou endereços.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
