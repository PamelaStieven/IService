<?php

namespace App\Http\Controllers;

use App\Enums\CategoriaServico;
use App\Models\Servico;
use App\Models\Tecnicos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ServicoController extends Controller
{
    public function index(Request $request)
    {
        $valor = $request->input('valor');
        $tipo = $request->input('tipo', 'titulo');

        if (! in_array($tipo, ['titulo', 'categoria', 'tecnico'], true)) {
            $tipo = 'titulo';
        }

        $dados = Servico::with('tecnico.usuario')
            ->when(! empty($valor), function ($query) use ($tipo, $valor) {
                if ($tipo === 'tecnico') {
                    $query->whereHas('tecnico.usuario', function ($q) use ($valor) {
                        $q->where('nome_razao', 'like', '%'.$valor.'%');
                    });
                } else {
                    $query->where($tipo, 'like', '%'.$valor.'%');
                }
            })->get();

        return view('Servico.list', [
            'dados' => $dados,
            'tipo' => $tipo,
            'valor' => $valor,
        ]);
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function create()
    {
        $dado = new Servico;
        $tecnicos = Tecnicos::with('usuario')->get();
        $categorias = CategoriaServico::cases();

        return view('Servico.form', compact('dado', 'tecnicos', 'categorias'));
    }

    private function validateForm(Request $request, ?Tecnicos $tecnico = null): array
    {
        $rules = [
            'titulo' => 'required|string|max:100',
            'categoria' => ['required', 'string', Rule::in(CategoriaServico::values())],
            'descricao' => 'nullable|string',
            'preco_base' => 'required|numeric|min:0',
            'tipo_preco' => 'required|in:Hora,Por Serviço',
        ];

        if (! $tecnico) {
            $rules['TecnicoID'] = 'required|exists:tecnicos,TecnicoID';
        }

        $dados = $request->validate($rules, [
            'TecnicoID.required' => 'Selecione um técnico.',
            'TecnicoID.exists' => 'Técnico selecionado é inválido.',
            'titulo.required' => 'O título do serviço é obrigatório.',
            'categoria.required' => 'A categoria é obrigatória.',
            'categoria.in' => 'Selecione uma categoria válida.',
            'preco_base.required' => 'Informe o preço base.',
            'preco_base.numeric' => 'Informe um preço válido.',
            'tipo_preco.required' => 'Selecione o tipo de preço.',
        ]);

        if ($tecnico) {
            $dados['TecnicoID'] = $tecnico->TecnicoID;
        }

        $dados['descricao'] = $dados['descricao'] ?? '';

        return $dados;
    }

    public function store(Request $request)
    {
        Servico::create($this->validateForm($request));

        return redirect()->route('servicos.index')->with('success', 'Serviço cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $dado = Servico::findOrFail($id);
        $tecnicos = Tecnicos::with('usuario')->get();
        $categorias = CategoriaServico::cases();

        return view('Servico.form', compact('dado', 'tecnicos', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $servico = Servico::findOrFail($id);
        $servico->update($this->validateForm($request));

        return redirect()->route('servicos.index')->with('success', 'Serviço atualizado com sucesso!');
    }

    public function destroy($id)
    {
        Servico::destroy($id);

        return redirect()->route('servicos.index')->with('success', 'Serviço removido com sucesso!');
    }

    public function meusServicos()
    {
        $tecnico = $this->tecnicoAutenticado();
        $dados = Servico::where('TecnicoID', $tecnico->TecnicoID)
            ->orderByDesc('ServicoID')
            ->get();

        return view('Servico.tecnico-list', compact('dados'));
    }

    public function novoServico()
    {
        $dado = new Servico;
        $categorias = CategoriaServico::cases();
        $tecnicoCadastro = true;

        return view('Servico.form', compact('dado', 'categorias', 'tecnicoCadastro'));
    }

    public function salvarServico(Request $request)
    {
        Servico::create($this->validateForm($request, $this->tecnicoAutenticado()));

        return redirect()->route('tecnico.servicos.index')
            ->with('success', 'Serviço cadastrado com sucesso!');
    }

    private function tecnicoAutenticado(): Tecnicos
    {
        $tecnico = Tecnicos::where('UserID', Auth::id())->first();
        abort_unless($tecnico, 403);

        return $tecnico;
    }
}
