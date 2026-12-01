<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use Illuminate\Http\Request;

class EquipamentoController extends Controller
{
    // Listar equipamentos
    public function index()
    {
        $equipamentos = Equipamento::orderBy('id', 'desc')->get();

        return view('equipamentos.index', compact('equipamentos'));
    }

    // Exibir formulário de cadastro
    public function create()
    {
        return view('equipamentos.create');
    }

    // Cadastrar equipamento
    public function store(Request $request)
    {
        $dadosValidados = $request->validate([
            'nome' => 'required|min:3|max:105',
            'categoria' => 'required',
            'localizacao' => 'required|min:3|max:105',
            'status' => 'required',
        ]);

        Equipamento::create($dadosValidados);

        return redirect()->route('equipamentos.index')
            ->with('sucesso', 'Equipamento cadastrado com sucesso!');
    }

    // Exibir detalhes
    public function show(Equipamento $equipamento)
    {
        return view('equipamentos.show', compact('equipamento'));
    }

    // Exibir formulário de edição
    public function edit(Equipamento $equipamento)
    {
        return view('equipamentos.edit', compact('equipamento'));
    }

    // Atualizar equipamento
    public function update(Request $request, Equipamento $equipamento)
    {
        $dadosValidados = $request->validate([
            'nome' => 'required|min:3|max:105',
            'categoria' => 'required',
            'localizacao' => 'required|min:3|max:105',
            'status' => 'required',
        ]);

        $equipamento->update($dadosValidados);

        return redirect()->route('equipamentos.index')
            ->with('sucesso', 'Equipamento atualizado com sucesso!');
    }

    // Excluir equipamento
    public function destroy(Equipamento $equipamento)
    {
        $equipamento->delete();

        return redirect()->route('equipamentos.index')
            ->with('sucesso', 'Equipamento excluído com sucesso!');
    }
}
