<style>
    html,
    body {
        overflow-x: clip;
    }

    /* IService Navbar Styles - Funciona perfeitamente com Tailwind ou Bootstrap */
    .iservice-navbar {
        background: rgba(255, 255, 255, .96);
        border-bottom: 1px solid #e5edf5;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 8px 24px rgba(15, 35, 65, .055);
        backdrop-filter: blur(14px);
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }
    .iservice-nav-container {
        max-width: 1360px;
        margin: 0 auto;
        padding: 0 1.5rem;
        min-height: 4.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
    }
    .iservice-nav-brand {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        text-decoration: none !important;
        flex-shrink: 0;
    }
    .iservice-logo-box {
        width: 42px;
        height: 42px;
        background: linear-gradient(145deg, #008acb, #005f99);
        color: #ffffff;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: -.04em;
        box-shadow: 0 5px 12px rgba(0, 119, 182, .2);
    }
    .iservice-brand-copy {
        display: flex;
        flex-direction: column;
        line-height: 1.1;
    }
    .iservice-brand-text {
        font-weight: 700;
        font-size: 1.08rem;
        color: #0f172a;
        letter-spacing: -0.02em;
    }
    .iservice-brand-subtitle {
        margin-top: .22rem;
        color: #718198;
        font-size: .63rem;
        font-weight: 600;
        letter-spacing: .045em;
        text-transform: uppercase;
    }
    .iservice-nav-links {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.2rem;
        flex: 1;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .iservice-nav-item {
        position: relative;
    }
    .iservice-nav-dropdown {
        position: relative;
    }
    .iservice-nav-dropdown summary {
        list-style: none;
    }
    .iservice-nav-dropdown summary::-webkit-details-marker {
        display: none;
    }
    .iservice-nav-dropdown[open] > summary {
        color: #0077B6 !important;
        background: #e8f5fb;
    }
    .iservice-dropdown-menu {
        position: absolute;
        top: calc(100% + .55rem);
        left: 0;
        z-index: 20;
        display: grid;
        gap: .15rem;
        min-width: 220px;
        padding: .45rem;
        border: 1px solid #e5edf5;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 16px 36px rgba(15, 35, 65, .14);
    }
    .iservice-dropdown-link {
        display: block;
        padding: .65rem .75rem;
        border-radius: .7rem;
        color: #475569 !important;
        font-size: .82rem;
        font-weight: 600;
        text-decoration: none !important;
        transition: color .15s ease, background .15s ease;
    }
    .iservice-dropdown-link:hover,
    .iservice-dropdown-link.active {
        background: #e8f5fb;
        color: #0077B6 !important;
    }
    .iservice-mobile-group {
        padding: .15rem 0;
        border-bottom: 1px solid #f0f3f7;
    }
    .iservice-mobile-group summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .75rem .85rem;
        border-radius: .75rem;
        color: #34445c;
        cursor: pointer;
        font-size: .9rem;
        font-weight: 700;
        list-style: none;
    }
    .iservice-mobile-group summary::-webkit-details-marker {
        display: none;
    }
    .iservice-mobile-group[open] > summary {
        color: #0077B6;
        background: #f2f8fc;
    }
    .iservice-mobile-submenu {
        padding: 0 .4rem .45rem .8rem;
    }
    .iservice-mobile-submenu .iservice-mobile-link {
        padding-left: 1rem;
        font-size: .86rem;
    }
    .iservice-nav-link {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.6rem 0.72rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: #53647b !important;
        text-decoration: none !important;
        border-radius: 0.8rem;
        transition: color .18s ease, background .18s ease, transform .18s ease;
        white-space: nowrap;
        background: transparent;
        border: none;
        cursor: pointer;
    }
    .iservice-nav-link:hover {
        color: #0077B6 !important;
        background-color: #f2f8fc;
    }
    .iservice-nav-link.active {
        color: #0077B6 !important;
        background: #e8f5fb;
        font-weight: 700;
        box-shadow: inset 0 0 0 1px rgba(0, 119, 182, .07);
    }
    /* Mobile Toggle */
    .iservice-nav-toggle {
        display: none;
        background: #f3f7fc;
        border: 1px solid #e3eaf3;
        padding: 0.55rem;
        color: #34445c;
        cursor: pointer;
        border-radius: 0.85rem;
        line-height: 0;
        transition: background .16s ease, border-color .16s ease;
    }
    .iservice-nav-toggle:hover {
        background-color: #eaf3fb;
        border-color: #cbd9e9;
    }
    /* Mobile Menu */
    .iservice-mobile-menu {
        display: none;
        background: #fff;
        border-top: 1px solid #edf1f6;
        padding: .8rem max(1.5rem, calc((100% - 1360px) / 2)) 1.25rem;
        box-shadow: 0 12px 20px rgba(15, 35, 65, .045);
    }
    .iservice-mobile-menu.show {
        display: block;
    }
    .iservice-mobile-link {
        display: block;
        padding: .7rem .85rem;
        font-size: .9rem;
        font-weight: 600;
        color: #34445c !important;
        text-decoration: none !important;
        border-radius: .75rem;
        transition: color .15s, background .15s;
    }
    .iservice-mobile-link:hover, .iservice-mobile-link.active {
        background-color: #e8f5fb;
        color: #0077B6 !important;
        font-weight: 700;
    }

    .iservice-nav-actions {
        display: flex;
        align-items: center;
        gap: .8rem;
        flex-shrink: 0;
    }

    .iservice-account {
        display: flex;
        align-items: center;
        gap: .65rem;
        border-left: 1px solid #e7edf4;
        padding-left: 1rem;
    }

    @media (max-width: 767.98px) {
        .iservice-desktop-account {
            display: none;
        }
    }

    .iservice-login-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: .48rem .95rem;
        border-radius: 999px;
        background: #e9f5fb;
        color: #0077B6 !important;
        font-size: .77rem;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        transition: background .16s ease, transform .16s ease;
    }

    .iservice-login-link:hover {
        background: #dceef8;
        transform: translateY(-1px);
    }

    .iservice-login-link {
        padding: .5rem 1.05rem;
        background: #0077B6;
        color: #fff !important;
    }

    .iservice-login-link:hover {
        background: #005F91;
    }

    .iservice-account-info {
        text-align: right;
        line-height: 1.2;
    }

    .iservice-user-name {
        display: block;
        max-width: 138px;
        overflow: hidden;
        color: #1e293b;
        font-size: .82rem;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .iservice-user-role {
        color: #64748b;
        font-size: .66rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .iservice-logout {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        min-height: 36px;
        padding: .4rem .8rem;
        border: 1px solid #f0d7d6;
        border-radius: 999px;
        background: #fff7f6;
        color: #b54747;
        cursor: pointer;
        font-size: .78rem;
        font-weight: 700;
        transition: background .16s ease;
    }

    .iservice-logout:hover {
        background: #ffedeb;
    }

    .iservice-mobile-account {
        margin-top: .75rem;
        padding-top: .85rem;
        border-top: 1px solid #edf1f6;
    }

    .iservice-mobile-actions {
        display: flex;
        gap: .5rem;
        padding: .4rem .75rem 0;
    }

    .iservice-mobile-actions a,
    .iservice-mobile-actions button {
        flex: 1;
        justify-content: center;
        text-align: center;
    }

    .iservice-mobile-actions form {
        flex: 1;
    }

    .iservice-mobile-actions button {
        width: 100%;
    }

    @media (max-width: 1399px) {
        .iservice-nav-links {
            display: none;
        }
        .iservice-nav-toggle {
            display: block;
        }
    }

    @media (max-width: 575px) {
        .iservice-nav-container {
            min-height: 4.2rem;
            padding: 0 1rem;
        }
        .iservice-brand-text {
            font-size: 1rem;
        }
        .iservice-logo-box {
            width: 38px;
            height: 38px;
            border-radius: 12px;
        }
        .iservice-brand-subtitle {
            font-size: .58rem;
        }
        .iservice-mobile-menu {
            padding: .65rem 1rem 1rem;
        }
    }
</style>

<nav class="iservice-navbar">
    <div class="iservice-nav-container">
        <!-- Logo / Marca -->
        <a href="{{ url('/') }}" class="iservice-nav-brand">
            <div class="iservice-logo-box">IS</div>
            <span class="iservice-brand-copy">
                <span class="iservice-brand-text">IService</span>
                <span class="iservice-brand-subtitle">Soluções técnicas</span>
            </span>
        </a>

        <!-- Links Desktop -->
        <ul class="iservice-nav-links">
            @if(Auth::check() && Auth::user()->tipo === 'Administrador')
                <li class="iservice-nav-item">
                    <details class="iservice-nav-dropdown">
                        <summary class="iservice-nav-link {{ request()->is('usuario*', 'usuarios*', 'tecnicos*', 'equipamentos*', 'enderecos*', 'habilidades*') ? 'active' : '' }}">
                            Cadastros
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="iservice-dropdown-menu">
                            <a href="{{ route('usuario.index') }}" class="iservice-dropdown-link {{ request()->is('usuario*', 'usuarios*') ? 'active' : '' }}">Usuários</a>
                            <a href="{{ route('tecnicos.index') }}" class="iservice-dropdown-link {{ request()->is('tecnicos*') ? 'active' : '' }}">Técnicos</a>
                            <a href="{{ route('equipamentos.index') }}" class="iservice-dropdown-link {{ request()->is('equipamentos*') ? 'active' : '' }}">Equipamentos</a>
                            <a href="{{ route('enderecos.index') }}" class="iservice-dropdown-link {{ request()->is('enderecos*') ? 'active' : '' }}">Endereços</a>
                            <a href="{{ route('habilidades.index') }}" class="iservice-dropdown-link {{ request()->is('habilidades*') ? 'active' : '' }}">Habilidades</a>
                        </div>
                    </details>
                </li>
                <li class="iservice-nav-item">
                    <details class="iservice-nav-dropdown">
                        <summary class="iservice-nav-link {{ request()->is('servicos*', 'servico*', 'agendamentos*', 'itens-servico*', 'locacoes-equipamentos*') ? 'active' : '' }}">
                            Operações
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="iservice-dropdown-menu">
                            <a href="{{ route('servicos.index') }}" class="iservice-dropdown-link {{ request()->is('servicos*', 'servico*') ? 'active' : '' }}">Serviços</a>
                            <a href="{{ route('agendamentos.index') }}" class="iservice-dropdown-link {{ request()->is('agendamentos*') ? 'active' : '' }}">Agendamentos</a>
                            <a href="{{ route('itens-servico.index') }}" class="iservice-dropdown-link {{ request()->is('itens-servico*') ? 'active' : '' }}">Itens de serviço</a>
                            <a href="{{ route('locacoes-equipamentos.index') }}" class="iservice-dropdown-link {{ request()->is('locacoes-equipamentos*') ? 'active' : '' }}">Alugar ferramentas</a>
                        </div>
                    </details>
                </li>
                <li class="iservice-nav-item">
                    <details class="iservice-nav-dropdown">
                        <summary class="iservice-nav-link {{ request()->is('pagamentos*', 'dados-bancarios*', 'relatorios*') ? 'active' : '' }}">
                            Financeiro
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="iservice-dropdown-menu">
                            <a href="{{ route('pagamentos.index') }}" class="iservice-dropdown-link {{ request()->is('pagamentos*') ? 'active' : '' }}">Pagamentos</a>
                            <a href="{{ route('dados-bancarios.index') }}" class="iservice-dropdown-link {{ request()->is('dados-bancarios*') ? 'active' : '' }}">Dados bancários</a>
                            <a href="{{ route('relatorios.index') }}" class="iservice-dropdown-link {{ request()->is('relatorios*') ? 'active' : '' }}">Relatório financeiro</a>
                        </div>
                    </details>
                </li>
                <li class="iservice-nav-item">
                    <details class="iservice-nav-dropdown">
                        <summary class="iservice-nav-link {{ request()->is('dashboard/graficos') ? 'active' : '' }}">
                            Análises
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="iservice-dropdown-menu">
                            <a href="{{ route('dashboard.graficos') }}" class="iservice-dropdown-link {{ request()->is('dashboard/graficos') ? 'active' : '' }}">Gráficos e métricas</a>
                            <a href="{{ route('relatorios.index') }}" class="iservice-dropdown-link {{ request()->is('relatorios*') ? 'active' : '' }}">Relatório financeiro</a>
                        </div>
                    </details>
                </li>
            @elseif(Auth::check() && Auth::user()->tipo === 'Técnico')
                <li class="iservice-nav-item">
                    <a href="{{ route('tecnico.servicos.index') }}" class="iservice-nav-link {{ request()->is('tecnico/servicos') ? 'active' : '' }}">Meus serviços</a>
                </li>
                <li class="iservice-nav-item">
                    <a href="{{ route('cliente.ferramentas.index') }}" class="iservice-nav-link {{ request()->is('minha-conta/ferramentas*') ? 'active' : '' }}">Minhas ferramentas</a>
                </li>
                <li class="iservice-nav-item">
                    <a href="{{ route('tecnico.servicos.create') }}" class="iservice-nav-link {{ request()->is('tecnico/servicos/criar') ? 'active' : '' }}">Cadastrar serviço</a>
                </li>
                <li class="iservice-nav-item">
                    <a href="{{ route('cliente.locacoes.create') }}" class="iservice-nav-link {{ request()->is('minha-conta/alugar-ferramentas') ? 'active' : '' }}">Alugar ferramentas</a>
                </li>
                <li class="iservice-nav-item">
                    <a href="{{ route('cliente.agendamentos.create') }}" class="iservice-nav-link {{ request()->is('minha-conta/agendamentos*') ? 'active' : '' }}">Serviços</a>
                </li>
                <li class="iservice-nav-item">
                    <a href="{{ route('cliente.perfil.edit') }}" class="iservice-nav-link {{ request()->is('minha-conta/perfil') ? 'active' : '' }}">Usuário</a>
                </li>
            @elseif(Auth::check())
                <li class="iservice-nav-item">
                    <a href="{{ route('cliente.ferramentas.index') }}" class="iservice-nav-link {{ request()->is('minha-conta/ferramentas*') ? 'active' : '' }}">Minhas Ferramentas</a>
                </li>
                <li class="iservice-nav-item">
                    <a href="{{ route('cliente.locacoes.create') }}" class="iservice-nav-link {{ request()->is('minha-conta/alugar-ferramentas') ? 'active' : '' }}">Alugar Ferramentas</a>
                </li>
                <li class="iservice-nav-item">
                    <a href="{{ route('cliente.agendamentos.create') }}" class="iservice-nav-link {{ request()->is('minha-conta/agendamentos*') ? 'active' : '' }}">Serviços</a>
                </li>
                <li class="iservice-nav-item">
                    <a href="{{ route('cliente.perfil.edit') }}" class="iservice-nav-link {{ request()->is('minha-conta/perfil') ? 'active' : '' }}">Usuário</a>
                </li>
            @endif
        </ul>

        <div class="iservice-nav-actions">
            @if(Auth::check())
                <div class="iservice-account iservice-desktop-account">
                    <div class="iservice-account-info">
                        <span class="iservice-user-name">
                            {{ Auth::user()->nome_razao }}
                        </span>
                        <span class="iservice-user-role">
                            {{ Auth::user()->tipo }}
                        </span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="iservice-logout" title="Sair da conta">
                            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Sair</span>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="iservice-login-link">
                    Entrar
                </a>
            @endif

            <button type="button" class="iservice-nav-toggle" onclick="toggleIserviceMobileMenu(this)" aria-label="Abrir menu"
                    aria-controls="iserviceMobileMenu" aria-expanded="false">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div class="iservice-mobile-menu" id="iserviceMobileMenu">
        @if(Auth::check() && Auth::user()->tipo === 'Administrador')
            <details class="iservice-mobile-group" {{ request()->is('usuario*', 'usuarios*', 'tecnicos*', 'equipamentos*', 'enderecos*', 'habilidades*') ? 'open' : '' }}>
                <summary>Cadastros</summary>
                <div class="iservice-mobile-submenu">
                    <a href="{{ route('usuario.index') }}" class="iservice-mobile-link {{ request()->is('usuario*', 'usuarios*') ? 'active' : '' }}">Usuários</a>
                    <a href="{{ route('tecnicos.index') }}" class="iservice-mobile-link {{ request()->is('tecnicos*') ? 'active' : '' }}">Técnicos</a>
                    <a href="{{ route('equipamentos.index') }}" class="iservice-mobile-link {{ request()->is('equipamentos*') ? 'active' : '' }}">Equipamentos</a>
                    <a href="{{ route('enderecos.index') }}" class="iservice-mobile-link {{ request()->is('enderecos*') ? 'active' : '' }}">Endereços</a>
                    <a href="{{ route('habilidades.index') }}" class="iservice-mobile-link {{ request()->is('habilidades*') ? 'active' : '' }}">Habilidades</a>
                </div>
            </details>
            <details class="iservice-mobile-group" {{ request()->is('servicos*', 'servico*', 'agendamentos*', 'itens-servico*', 'locacoes-equipamentos*') ? 'open' : '' }}>
                <summary>Operações</summary>
                <div class="iservice-mobile-submenu">
                    <a href="{{ route('servicos.index') }}" class="iservice-mobile-link {{ request()->is('servicos*', 'servico*') ? 'active' : '' }}">Serviços</a>
                    <a href="{{ route('agendamentos.index') }}" class="iservice-mobile-link {{ request()->is('agendamentos*') ? 'active' : '' }}">Agendamentos</a>
                    <a href="{{ route('itens-servico.index') }}" class="iservice-mobile-link {{ request()->is('itens-servico*') ? 'active' : '' }}">Itens de serviço</a>
                    <a href="{{ route('locacoes-equipamentos.index') }}" class="iservice-mobile-link {{ request()->is('locacoes-equipamentos*') ? 'active' : '' }}">Alugar ferramentas</a>
                </div>
            </details>
            <details class="iservice-mobile-group" {{ request()->is('pagamentos*', 'dados-bancarios*', 'relatorios*') ? 'open' : '' }}>
                <summary>Financeiro</summary>
                <div class="iservice-mobile-submenu">
                    <a href="{{ route('pagamentos.index') }}" class="iservice-mobile-link {{ request()->is('pagamentos*') ? 'active' : '' }}">Pagamentos</a>
                    <a href="{{ route('dados-bancarios.index') }}" class="iservice-mobile-link {{ request()->is('dados-bancarios*') ? 'active' : '' }}">Dados bancários</a>
                    <a href="{{ route('relatorios.index') }}" class="iservice-mobile-link {{ request()->is('relatorios*') ? 'active' : '' }}">Relatório financeiro</a>
                </div>
            </details>
            <details class="iservice-mobile-group" {{ request()->is('dashboard/graficos') ? 'open' : '' }}>
                <summary>Análises</summary>
                <div class="iservice-mobile-submenu">
                    <a href="{{ route('dashboard.graficos') }}" class="iservice-mobile-link {{ request()->is('dashboard/graficos') ? 'active' : '' }}">Gráficos e métricas</a>
                    <a href="{{ route('relatorios.index') }}" class="iservice-mobile-link {{ request()->is('relatorios*') ? 'active' : '' }}">Relatório financeiro</a>
                </div>
            </details>
        @elseif(Auth::check() && Auth::user()->tipo === 'Técnico')
            <a href="{{ route('tecnico.servicos.index') }}" class="iservice-mobile-link {{ request()->is('tecnico/servicos') ? 'active' : '' }}">Meus serviços</a>
            <a href="{{ route('cliente.ferramentas.index') }}" class="iservice-mobile-link {{ request()->is('minha-conta/ferramentas*') ? 'active' : '' }}">Minhas ferramentas</a>
            <a href="{{ route('tecnico.servicos.create') }}" class="iservice-mobile-link {{ request()->is('tecnico/servicos/criar') ? 'active' : '' }}">Cadastrar serviço</a>
            <a href="{{ route('cliente.locacoes.create') }}" class="iservice-mobile-link {{ request()->is('minha-conta/alugar-ferramentas') ? 'active' : '' }}">Alugar ferramentas</a>
            <a href="{{ route('cliente.agendamentos.create') }}" class="iservice-mobile-link {{ request()->is('minha-conta/agendamentos*') ? 'active' : '' }}">Serviços</a>
            <a href="{{ route('cliente.perfil.edit') }}" class="iservice-mobile-link {{ request()->is('minha-conta/perfil') ? 'active' : '' }}">Usuário</a>
        @elseif(Auth::check())
            <a href="{{ route('cliente.ferramentas.index') }}" class="iservice-mobile-link {{ request()->is('minha-conta/ferramentas*') ? 'active' : '' }}">Minhas Ferramentas</a>
            <a href="{{ route('cliente.locacoes.create') }}" class="iservice-mobile-link {{ request()->is('minha-conta/alugar-ferramentas') ? 'active' : '' }}">Alugar Ferramentas</a>
            <a href="{{ route('cliente.agendamentos.create') }}" class="iservice-mobile-link {{ request()->is('minha-conta/agendamentos*') ? 'active' : '' }}">Serviços</a>
            <a href="{{ route('cliente.perfil.edit') }}" class="iservice-mobile-link {{ request()->is('minha-conta/perfil') ? 'active' : '' }}">Usuário</a>
        @endif

        @if(Auth::check())
            <div class="iservice-mobile-account">
                <div style="padding: 0 0.75rem 0.4rem;">
                    <span class="iservice-user-name" style="max-width:none">
                        {{ Auth::user()->nome_razao }}
                    </span>
                    <span class="iservice-user-role">
                        {{ Auth::user()->tipo }}
                    </span>
                </div>
                <div class="iservice-mobile-actions">
                    <form action="{{ route('logout') }}" method="POST" class="flex-grow-1">
                        @csrf
                        <button type="submit" class="iservice-logout w-100">Sair da conta</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</nav>

<script>
    function toggleIserviceMobileMenu(button) {
        var mobileMenu = document.getElementById('iserviceMobileMenu');
        if (mobileMenu) {
            var isOpen = mobileMenu.classList.toggle('show');
            button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            button.setAttribute('aria-label', isOpen ? 'Fechar menu' : 'Abrir menu');
        }
    }

</script>
