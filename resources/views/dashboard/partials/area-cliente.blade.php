<section id="area-cliente" class="mt-5 border-top pt-4">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <span class="badge rounded-pill bg-primary-subtle text-primary mb-2">Área de cliente</span>
            <h2 class="h3 fw-bold mb-1">Serviços, ferramentas e cadastro</h2>
            <p class="text-muted mb-0">Acesse tudo o que você utiliza como cliente, sem sair do painel.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('cliente.agendamentos.create') }}" class="btn btn-primary rounded-pill">Agendar serviço</a>
            <a href="{{ route('cliente.locacoes.create') }}" class="btn btn-outline-primary rounded-pill">Alugar ferramenta</a>
            <a href="{{ route('cliente.ferramentas.index') }}" class="btn btn-outline-primary rounded-pill">Minhas ferramentas</a>
            <a href="{{ route('cliente.perfil.edit') }}" class="btn btn-outline-secondary rounded-pill">Usuário</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <span class="small text-muted text-uppercase fw-semibold">Agendamentos</span>
                <strong class="fs-3">{{ $cliente['metricas']['total_agendamentos'] }}</strong>
                <span class="small text-muted">Solicitações feitas por você</span>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <span class="small text-muted text-uppercase fw-semibold">Em andamento</span>
                <strong class="fs-3 text-warning">{{ $cliente['metricas']['pendentes'] }}</strong>
                <span class="small text-muted">Pendentes ou aceitos</span>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <span class="small text-muted text-uppercase fw-semibold">Concluídos</span>
                <strong class="fs-3 text-success">{{ $cliente['metricas']['concluidos'] }}</strong>
                <span class="small text-muted">Serviços finalizados</span>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <span class="small text-muted text-uppercase fw-semibold">Locações</span>
                <strong class="fs-3">{{ $cliente['metricas']['total_locacoes'] }}</strong>
                <span class="small text-muted">Ferramentas alugadas</span>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <span class="small text-muted text-uppercase fw-semibold">Minhas ferramentas</span>
                <strong class="fs-3">{{ $cliente['metricas']['total_ferramentas'] }}</strong>
                <span class="small text-muted">Cadastradas por você</span>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h3 class="h5 fw-bold mb-0">Meus endereços</h3>
                        <small class="text-muted">Locais vinculados à sua conta</small>
                    </div>
                    <a href="{{ route('cliente.enderecos.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Gerenciar endereços</a>
                </div>
                <div class="card-body pt-0">
                    @forelse($cliente['enderecos'] as $endereco)
                        <div class="border-top py-3">
                            <strong>{{ $endereco->apelido }}</strong>
                            <div class="small text-muted">{{ $endereco->rua }}, {{ $endereco->numero }} · {{ $endereco->bairro }}</div>
                            <div class="small text-muted">{{ $endereco->cidade }}, {{ $endereco->estado }} {{ $endereco->cep }}</div>
                        </div>
                    @empty
                        <p class="border-top pt-3 mb-0 small text-muted">Nenhum endereço cadastrado. Adicione um para agilizar seus próximos atendimentos.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h3 class="h5 fw-bold mb-0">Minhas ferramentas</h3>
                        <small class="text-muted">Equipamentos que você cadastrou</small>
                    </div>
                    <a href="{{ route('cliente.ferramentas.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Ver lista / cadastrar</a>
                </div>
                <div class="card-body pt-0">
                    @forelse($cliente['ferramentas']->take(4) as $ferramenta)
                        <div class="border-top py-3 d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <strong>{{ $ferramenta->nome }}</strong>
                                <div class="small text-muted">{{ $ferramenta->modelo }} · R$ {{ number_format($ferramenta->valor_diaria, 2, ',', '.') }} / diária</div>
                            </div>
                            <span class="badge rounded-pill {{ $ferramenta->status === 'Disponível' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark' }}">{{ $ferramenta->status }}</span>
                        </div>
                    @empty
                        <p class="border-top pt-3 mb-0 small text-muted">Você ainda não cadastrou ferramentas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h3 class="h5 fw-bold mb-0">Meus agendamentos de serviço</h3>
                <small class="text-muted">Solicitações feitas por você como cliente</small>
            </div>
            <a href="{{ route('cliente.agendamentos.create') }}" class="btn btn-sm btn-outline-primary rounded-pill">Novo agendamento</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Serviço</th>
                        <th>Técnico</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Detalhes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cliente['agendamentos'] as $agenda)
                        <tr>
                            <td class="ps-4 fw-semibold">#{{ $agenda->AgendamentoID }}</td>
                            <td>{{ $agenda->servico->titulo ?? 'Serviço' }}</td>
                            <td>{{ $agenda->tecnico->usuario->nome_razao ?? 'Aguardando atribuição' }}</td>
                            <td>{{ $agenda->data_hora_inicio ? \Carbon\Carbon::parse($agenda->data_hora_inicio)->format('d/m/Y H:i') : 'A definir' }}</td>
                            <td><span class="badge rounded-pill bg-light text-dark">{{ $agenda->status_servico }}</span></td>
                            <td class="text-end pe-4">
                                <a href="{{ route('cliente.agendamentos.show', $agenda->AgendamentoID) }}" class="btn btn-sm btn-outline-primary rounded-pill">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Você ainda não solicitou serviços.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h3 class="h5 fw-bold mb-0">Minhas locações</h3>
                <small class="text-muted">Ferramentas alugadas por você</small>
            </div>
            <a href="{{ route('cliente.locacoes.create') }}" class="btn btn-sm btn-outline-primary rounded-pill">Alugar ferramenta</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Ferramenta</th>
                        <th>Retirada</th>
                        <th>Devolução</th>
                        <th>Pagamento</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cliente['locacoes'] as $locacao)
                        <tr>
                            <td class="ps-4">{{ $locacao->equipamento->nome ?? 'Ferramenta' }}</td>
                            <td>{{ $locacao->data_retirada ? \Carbon\Carbon::parse($locacao->data_retirada)->format('d/m/Y') : '—' }}</td>
                            <td>{{ $locacao->data_devolucao ? \Carbon\Carbon::parse($locacao->data_devolucao)->format('d/m/Y') : '—' }}</td>
                            <td>
                                @if($locacao->pagamento)
                                    <span class="badge rounded-pill bg-success-subtle text-success">Pago</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">Pendente</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Você ainda não possui locações.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
