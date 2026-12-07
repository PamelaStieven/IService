<?php

namespace Tests\Feature;

use App\Models\Agendamento;
use App\Models\Enderecos;
use App\Models\Equipamentos;
use App\Models\Servico;
use App\Models\Tecnicos;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_and_technician_have_their_own_dashboards(): void
    {
        $customer = $this->createUser('Usuário');
        $this->actingAs($customer)
            ->get(route('cliente.dashboard'))
            ->assertOk();
        $this->get(route('tecnico.dashboard'))->assertForbidden();

        $technician = $this->createUser('Técnico');
        $this->actingAs($technician)
            ->get(route('tecnico.dashboard'))
            ->assertOk()
            ->assertSee('Área de cliente')
            ->assertSee('Meus endereços')
            ->assertSee('Minhas ferramentas')
            ->assertSee('Meus serviços')
            ->assertSee('Cadastrar serviço')
            ->assertDontSee('Meu Painel')
            ->assertDontSee('Painel Técnico')
            ->assertDontSee('Área do Cliente')
            ->assertDontSee('Cadastros')
            ->assertDontSee('Operações')
            ->assertDontSee('Financeiro')
            ->assertDontSee('Análises');
        $this->get(route('cliente.dashboard'))->assertRedirect(route('tecnico.dashboard'));
    }

    public function test_non_admin_users_cannot_access_administrative_pages(): void
    {
        $customer = $this->createUser('Usuário');

        $this->actingAs($customer)
            ->get(route('dashboard.graficos'))
            ->assertForbidden();
        $this->get(route('usuario.index'))->assertForbidden();
    }

    public function test_administrator_can_access_administrative_pages(): void
    {
        $administrator = $this->createUser('Administrador');

        $this->actingAs($administrator)
            ->get(route('dashboard.graficos'))
            ->assertOk()
            ->assertSee('Cadastros')
            ->assertSee('Operações')
            ->assertSee('Financeiro')
            ->assertSee('Análises')
            ->assertDontSee('Meu Painel');
        $this->get(route('usuario.index'))->assertOk();
        $this->get(route('modulos.show', 'operacoes'))
            ->assertOk()
            ->assertSee('Alugar ferramentas');
    }

    public function test_technician_can_use_customer_self_service_pages(): void
    {
        $technician = $this->createUser('Técnico');

        $this->actingAs($technician)
            ->get(route('cliente.perfil.edit'))
            ->assertOk();
        $this->get(route('cliente.ferramentas.index'))->assertOk();
        $this->get(route('cliente.locacoes.create'))->assertOk();
        $this->get(route('cliente.agendamentos.create'))->assertOk();
    }

    public function test_customer_can_filter_rental_tools_and_schedule_from_service_cards(): void
    {
        $customer = $this->createUser('Usuário');
        $owner = $this->createUser('Usuário');
        $technicianUser = $this->createUser('Técnico');
        $technician = Tecnicos::create(['UserID' => $technicianUser->UserID]);
        $service = Servico::create([
            'TecnicoID' => $technician->TecnicoID,
            'titulo' => 'Reparo de furadeira',
            'categoria' => 'Reparo',
            'descricao' => 'Manutenção de furadeira.',
            'preco_base' => 80,
            'tipo_preco' => 'Por Serviço',
        ]);
        Servico::create([
            'TecnicoID' => $technician->TecnicoID,
            'titulo' => 'Instalação elétrica',
            'categoria' => 'Instalação',
            'descricao' => 'Instalação residencial.',
            'preco_base' => 120,
            'tipo_preco' => 'Por Serviço',
        ]);
        Equipamentos::create([
            'UserID' => $owner->UserID,
            'nome' => 'Furadeira profissional',
            'modelo' => 'FP-100',
            'descricao_tecnica' => 'Furadeira de impacto.',
            'estado_conservacao' => 'Bom',
            'valor_diaria' => 30,
            'data_compra' => now(),
            'valor_aluguel' => 30,
            'status' => 'Disponível',
        ]);
        Equipamentos::create([
            'UserID' => $owner->UserID,
            'nome' => 'Serra circular',
            'modelo' => 'SC-200',
            'descricao_tecnica' => 'Serra circular portátil.',
            'estado_conservacao' => 'Bom',
            'valor_diaria' => 40,
            'data_compra' => now(),
            'valor_aluguel' => 40,
            'status' => 'Disponível',
        ]);

        $this->actingAs($customer)
            ->get(route('cliente.locacoes.create', ['busca' => 'furadeira']))
            ->assertOk()
            ->assertSee('Furadeira profissional')
            ->assertDontSee('Serra circular');

        $this->get(route('cliente.agendamentos.create'))
            ->assertOk()
            ->assertSee('Reparo de furadeira')
            ->assertSee(route('cliente.agendamentos.schedule', $service->ServicoID))
            ->assertDontSee('data_hora_inicio');

        $this->get(route('cliente.agendamentos.create', ['busca' => 'furadeira']))
            ->assertOk()
            ->assertSee('Reparo de furadeira')
            ->assertDontSee('Instalação elétrica');

        $this->get(route('cliente.agendamentos.schedule', $service->ServicoID))
            ->assertOk()
            ->assertSee('data_hora_inicio')
            ->assertSee('name="ServicoID"', false);
    }

    public function test_technician_can_register_services_only_for_their_own_profile(): void
    {
        $technicianUser = $this->createUser('Técnico');
        $otherTechnicianUser = $this->createUser('Técnico');
        $customer = $this->createUser('Usuário');
        $technician = Tecnicos::create(['UserID' => $technicianUser->UserID]);
        $otherTechnician = Tecnicos::create(['UserID' => $otherTechnicianUser->UserID]);
        $otherService = Servico::create([
            'TecnicoID' => $otherTechnician->TecnicoID,
            'titulo' => 'Serviço de outro técnico',
            'categoria' => 'Reparo',
            'descricao' => 'Serviço cadastrado por outro técnico.',
            'preco_base' => 50,
            'tipo_preco' => 'Por Serviço',
        ]);

        $this->actingAs($technicianUser)
            ->get(route('tecnico.servicos.create'))
            ->assertOk()
            ->assertDontSee('name="TecnicoID"');
        $this->post(route('tecnico.servicos.store'), [
            'TecnicoID' => $otherTechnician->TecnicoID,
            'titulo' => 'Meu serviço',
            'categoria' => 'Manutenção',
            'descricao' => '',
            'preco_base' => 90,
            'tipo_preco' => 'Hora',
        ])->assertRedirect(route('tecnico.servicos.index'));

        $this->assertDatabaseHas('servico', [
            'TecnicoID' => $technician->TecnicoID,
            'titulo' => 'Meu serviço',
            'descricao' => '',
        ]);

        $this->get(route('tecnico.servicos.index'))
            ->assertOk()
            ->assertSee('Meu serviço')
            ->assertDontSee($otherService->titulo);

        $this->actingAs($customer)
            ->get(route('tecnico.servicos.create'))
            ->assertForbidden();
    }

    public function test_technician_dashboard_combines_customer_and_assigned_work_data(): void
    {
        $technicianUser = $this->createUser('Técnico');
        $otherTechnicianUser = $this->createUser('Técnico');
        $customer = $this->createUser('Usuário');
        $technician = Tecnicos::create(['UserID' => $technicianUser->UserID]);
        $otherTechnician = Tecnicos::create(['UserID' => $otherTechnicianUser->UserID]);
        $service = Servico::create([
            'TecnicoID' => $technician->TecnicoID,
            'titulo' => 'Atendimento do técnico',
            'categoria' => 'Manutenção',
            'descricao' => 'Serviço atribuído',
            'preco_base' => 80,
            'tipo_preco' => 'Hora',
        ]);
        $booking = Agendamento::create([
            'TecnicoID' => $technician->TecnicoID,
            'ServicoID' => $service->ServicoID,
            'UserID' => $customer->UserID,
            'data_hora_inicio' => now()->addDay(),
            'data_hora_fim' => now()->addDay()->addHour(),
            'status_servico' => 'Pendente',
        ]);
        Agendamento::create([
            'TecnicoID' => $otherTechnician->TecnicoID,
            'ServicoID' => Servico::create([
                'TecnicoID' => $otherTechnician->TecnicoID,
                'titulo' => 'Serviço solicitado como cliente',
                'categoria' => 'Reparo',
                'descricao' => 'Solicitação do técnico como cliente',
                'preco_base' => 60,
                'tipo_preco' => 'Por Serviço',
            ])->ServicoID,
            'UserID' => $technicianUser->UserID,
            'data_hora_inicio' => now()->addDays(3),
            'data_hora_fim' => now()->addDays(3)->addHour(),
            'status_servico' => 'Pendente',
        ]);
        Enderecos::create([
            'userID' => $technicianUser->UserID,
            'apelido' => 'Meu endereço',
            'rua' => 'Rua do técnico',
            'numero' => 1,
            'bairro' => 'Centro',
            'cep' => '01000000',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'pais' => 'Brasil',
        ]);
        Equipamentos::create([
            'UserID' => $technicianUser->UserID,
            'nome' => 'Ferramenta do técnico',
            'modelo' => 'FT-1',
            'descricao_tecnica' => 'Ferramenta própria',
            'estado_conservacao' => 'Bom',
            'valor_diaria' => 20,
            'data_compra' => now(),
            'valor_aluguel' => 20,
            'status' => 'Disponível',
        ]);

        $this->actingAs($technicianUser)
            ->get(route('tecnico.dashboard'))
            ->assertOk()
            ->assertSee('Atendimento do técnico')
            ->assertSee('Serviço solicitado como cliente')
            ->assertSee('Meu endereço')
            ->assertSee('Ferramenta do técnico')
            ->assertSee(route('tecnico.atendimentos.show', $booking->AgendamentoID));

        $this->get(route('tecnico.atendimentos.show', $booking->AgendamentoID))->assertOk();

        $otherService = Servico::create([
            'TecnicoID' => $otherTechnician->TecnicoID,
            'titulo' => 'Atendimento alheio',
            'categoria' => 'Reparo',
            'descricao' => 'Outro serviço',
            'preco_base' => 50,
            'tipo_preco' => 'Por Serviço',
        ]);
        $otherBooking = Agendamento::create([
            'TecnicoID' => $otherTechnician->TecnicoID,
            'ServicoID' => $otherService->ServicoID,
            'UserID' => $customer->UserID,
            'data_hora_inicio' => now()->addDays(2),
            'data_hora_fim' => now()->addDays(2)->addHour(),
            'status_servico' => 'Pendente',
        ]);

        $this->get(route('tecnico.atendimentos.show', $otherBooking->AgendamentoID))
            ->assertNotFound();
    }

    public function test_technician_cannot_access_another_technicians_certificate(): void
    {
        $loggedInUser = $this->createUser('Técnico');
        $otherUser = $this->createUser('Técnico');
        $otherTechnician = Tecnicos::create(['UserID' => $otherUser->UserID]);

        $this->actingAs($loggedInUser)
            ->get(route('tecnicos.certificado', $otherTechnician->TecnicoID))
            ->assertForbidden();
    }

    private function createUser(string $role): Usuario
    {
        static $counter = 0;
        $counter++;

        return Usuario::create([
            'nome_razao' => 'Usuário de teste '.$counter,
            'email' => 'role-test-'.$counter.'@example.com',
            'password' => Hash::make('password'),
            'cpf_cnpj' => '0000000000'.$counter,
            'data_nascimento' => '1990-01-01',
            'telefone' => '11999999999',
            'tipo' => $role,
        ]);
    }
}
