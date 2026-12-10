<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Equipamentos;
use App\Models\LocacaoEquip;
use App\Models\Servico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ClienteController extends Controller
{
    public function perfil()
    {
        $usuario = Auth::user();
        $enderecos = $usuario->enderecos()->orderBy('apelido')->get();
        $isOwnProfile = true;

        return view('cliente.perfil', compact('usuario', 'enderecos'));
    }

    public function atualizarPerfil(Request $request)
    {
        $usuario = Auth::user();
        $dados = $request->validate([
            'nome_razao' => 'required|string|max:55',
            'email' => ['required', 'email', 'max:55', Rule::unique('usuario', 'email')->ignore($usuario->UserID, 'UserID')],
            'telefone' => 'required|string|max:14',
            'cpf_cnpj' => ['required', 'string', 'max:18', Rule::unique('usuario', 'cpf_cnpj')->ignore($usuario->UserID, 'UserID')],
            'data_nascimento' => 'required|date',
            'password' => 'nullable|string|min:6|confirmed',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $fotoAnterior = $usuario->foto;
        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('fotos/usuarios', 'public');
            if (! $foto) {
                return back()->withInput()->withErrors([
                    'foto' => 'Não foi possível salvar a foto. Tente novamente.',
                ]);
            }
            $dados['foto'] = $foto;
        } else {
            unset($dados['foto']);
        }

        if (! empty($dados['password'])) {
            $dados['password'] = Hash::make($dados['password']);
        } else {
            unset($dados['password']);
        }

        try {
            $usuario->update($dados);
        } catch (\Throwable $exception) {
            if ($foto) {
                Storage::disk('public')->delete($foto);
            }

            throw $exception;
        }

        if ($foto && $fotoAnterior) {
            Storage::disk('public')->delete($fotoAnterior);
        }

        return redirect()->route('cliente.perfil.edit')->with('success', 'Seus dados foram atualizados.');
    }

    public function ferramentas()
    {
        $ferramentas = Equipamentos::where('UserID', Auth::id())
            ->orderByDesc('EquipID')
            ->get();

        return view('cliente.ferramentas', compact('ferramentas'));
    }

    public function novaFerramenta()
    {
        $dado = new Equipamentos;
        $cliente = true;

        return view('Equipamentos.form', compact('dado', 'cliente'));
    }

    public function salvarFerramenta(Request $request)
    {
        $dados = $this->validarFerramenta($request);
        $imagem = null;

        if ($request->hasFile('imagem')) {
            $imagem = $request->file('imagem')->store('imagens/equipamentos', 'public');
            if (! $imagem) {
                return back()->withInput()->withErrors([
                    'imagem' => 'Não foi possível salvar a imagem. Tente novamente.',
                ]);
            }
        }

        $dados['UserID'] = Auth::id();
        $dados['status'] = 'Disponível';
        $dados['imagem'] = $imagem;
        $dados['data_compra'] = now();
        $dados['valor_aluguel'] = $dados['valor_diaria'];

        try {
            Equipamentos::create($dados);
        } catch (\Throwable $exception) {
            if ($imagem) {
                Storage::disk('public')->delete($imagem);
            }

            throw $exception;
        }

        return redirect()->route('cliente.ferramentas.index')
            ->with('success', 'Ferramenta cadastrada e disponível para locação.');
    }

    public function editarFerramenta($id)
    {
        $dado = $this->buscarFerramentaDoCliente($id);
        $cliente = true;

        return view('Equipamentos.form', compact('dado', 'cliente'));
    }

    public function atualizarFerramenta(Request $request, $id)
    {
        $equipamento = $this->buscarFerramentaDoCliente($id);
        $dados = $this->validarFerramenta($request);
        $imagemAnterior = $equipamento->imagem;
        $imagem = null;

        if ($request->hasFile('imagem')) {
            $imagem = $request->file('imagem')->store('imagens/equipamentos', 'public');
            if (! $imagem) {
                return back()->withInput()->withErrors([
                    'imagem' => 'Não foi possível salvar a imagem. Tente novamente.',
                ]);
            }
            $dados['imagem'] = $imagem;
        }

        $dados['valor_aluguel'] = $dados['valor_diaria'];

        try {
            $equipamento->update($dados);
        } catch (\Throwable $exception) {
            if ($imagem) {
                Storage::disk('public')->delete($imagem);
            }

            throw $exception;
        }

        if ($imagem && $imagemAnterior) {
            Storage::disk('public')->delete($imagemAnterior);
        }

        return redirect()->route('cliente.ferramentas.index')
            ->with('success', 'Ferramenta atualizada.');
    }

    public function excluirFerramenta($id)
    {
        $equipamento = $this->buscarFerramentaDoCliente($id);
        abort_unless($equipamento->status === 'Disponível', 409, 'Uma ferramenta alugada não pode ser removida.');

        $imagem = $equipamento->imagem;
        $equipamento->delete();
        if ($imagem) {
            Storage::disk('public')->delete($imagem);
        }

        return redirect()->route('cliente.ferramentas.index')
            ->with('success', 'Ferramenta removida.');
    }

    public function alugarFerramenta(Request $request)
    {
        $busca = trim((string) $request->input('busca', ''));
        $ferramentas = Equipamentos::with('usuario')
            ->where('status', 'Disponível')
            ->where('UserID', '!=', Auth::id())
            ->when($busca !== '', function ($query) use ($busca) {
                $query->where(function ($query) use ($busca) {
                    $query->where('nome', 'like', '%'.$busca.'%')
                        ->orWhere('modelo', 'like', '%'.$busca.'%')
                        ->orWhere('descricao_tecnica', 'like', '%'.$busca.'%');
                });
            })
            ->orderBy('nome')
            ->get();

        return view('cliente.alugar-ferramentas', compact('ferramentas', 'busca'));
    }

    public function salvarLocacao(Request $request)
    {
        $dados = $request->validate([
            'EquipID' => 'required|integer|exists:equipamentos,EquipID',
            'data_retirada' => 'required|date|after_or_equal:today',
            'data_devolucao' => 'required|date|after_or_equal:data_retirada',
        ], [
            'data_retirada.after_or_equal' => 'A retirada deve ser hoje ou em uma data futura.',
            'data_devolucao.after_or_equal' => 'A devolução deve ser no mesmo dia ou após a retirada.',
        ]);

        DB::transaction(function () use ($dados) {
            $equipamento = Equipamentos::where('EquipID', $dados['EquipID'])
                ->where('status', 'Disponível')
                ->where('UserID', '!=', Auth::id())
                ->lockForUpdate()
                ->first();

            if (! $equipamento) {
                throw ValidationException::withMessages([
                    'EquipID' => 'Esta ferramenta não está mais disponível para locação.',
                ]);
            }

            LocacaoEquip::create([
                'UserID' => Auth::id(),
                'EquipID' => $equipamento->EquipID,
                'data_retirada' => $dados['data_retirada'],
                'data_devolucao' => $dados['data_devolucao'],
            ]);

            $equipamento->update(['status' => 'Alugado']);
        });

        return redirect()->route($this->painelClienteRoute())
            ->with('success', 'Locação solicitada com sucesso.');
    }

    public function agendarServico(Request $request)
    {
        $filtros = $request->validate([
            'busca' => 'nullable|string|max:100',
        ]);
        $busca = trim($filtros['busca'] ?? '');
        $servicos = Servico::with('tecnico.usuario')
            ->when($busca !== '', function ($query) use ($busca) {
                $query->where(function ($query) use ($busca) {
                    $query->where('titulo', 'like', '%'.$busca.'%')
                        ->orWhere('categoria', 'like', '%'.$busca.'%')
                        ->orWhere('descricao', 'like', '%'.$busca.'%')
                        ->orWhereHas('tecnico.usuario', function ($query) use ($busca) {
                            $query->where('nome_razao', 'like', '%'.$busca.'%');
                        });
                });
            })
            ->orderBy('titulo')
            ->get();

        return view('cliente.agendar-servico', compact('servicos', 'busca'));
    }

    public function agendarHorario($id)
    {
        $servico = Servico::with('tecnico.usuario')->findOrFail($id);

        return view('cliente.agendar-horario', compact('servico'));
    }

    public function salvarAgendamento(Request $request)
    {
        $dados = $request->validate([
            'ServicoID' => 'required|integer|exists:servico,ServicoID',
            'data_hora_inicio' => 'required|date|after_or_equal:today',
            'data_hora_fim' => 'required|date|after:data_hora_inicio',
        ], [
            'data_hora_inicio.after_or_equal' => 'O agendamento deve começar hoje ou em uma data futura.',
            'data_hora_fim.after' => 'O término deve ser posterior ao início.',
        ]);

        $servico = Servico::findOrFail($dados['ServicoID']);
        Agendamento::create([
            'UserID' => Auth::id(),
            'TecnicoID' => $servico->TecnicoID,
            'ServicoID' => $servico->ServicoID,
            'data_hora_inicio' => $dados['data_hora_inicio'],
            'data_hora_fim' => $dados['data_hora_fim'],
            'status_servico' => 'Pendente',
        ]);

        return redirect()->route($this->painelClienteRoute())
            ->with('success', 'Agendamento solicitado. Acompanhe o status no seu painel.');
    }

    public function detalheAgendamento($id)
    {
        $agendamento = Agendamento::with(['tecnico.usuario', 'servico', 'usuario', 'pagamento'])
            ->where('UserID', Auth::id())
            ->findOrFail($id);
        $cliente = true;
        $painelClienteRoute = $this->painelClienteRoute();

        return view('Agendamento.show', compact('agendamento', 'cliente', 'painelClienteRoute'));
    }

    public function detalheAtendimento($id)
    {
        $agendamento = Agendamento::with(['tecnico.usuario', 'servico', 'usuario', 'pagamento'])
            ->whereHas('tecnico', function ($query) {
                $query->where('UserID', Auth::id());
            })
            ->findOrFail($id);
        $cliente = true;
        $painelClienteRoute = 'tecnico.dashboard';

        return view('Agendamento.show', compact('agendamento', 'cliente', 'painelClienteRoute'));
    }

    private function validarFerramenta(Request $request): array
    {
        return $request->validate([
            'nome' => 'required|string|max:55',
            'modelo' => 'required|string|max:55',
            'descricao_tecnica' => 'required|string',
            'estado_conservacao' => 'required|in:Pessimo,Bom,Muito Bom',
            'valor_diaria' => 'required|numeric|min:0',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
    }

    private function buscarFerramentaDoCliente($id): Equipamentos
    {
        return Equipamentos::where('UserID', Auth::id())->findOrFail($id);
    }

    private function painelClienteRoute(): string
    {
        return Auth::user()->tipo === 'Técnico' ? 'tecnico.dashboard' : 'cliente.dashboard';
    }
}
