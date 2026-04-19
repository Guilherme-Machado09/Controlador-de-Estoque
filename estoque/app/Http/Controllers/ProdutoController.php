<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    // Index 
    public function index(Request $request)
    {
        $query = Produto::query();

        if ($request->filled('filtro') && $request->filtro == 'baixo') {
            $query->where('quantidade', '<=', 5);
        }

        $produtos = $query->orderBy('nome', 'asc')->get();
        
        return view('produtos.index', compact('produtos'));
    }

    // Cadastrar produtos 
    public function create()
    {
        return view('produtos.create');
    }

    // Cadastrar produtos 
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'categoria' => 'required|string|max:255',
            'quantidade' => 'required|integer|min:0',
            'preco' => 'required|numeric|min:0',
            'fornecedor' => 'required|string|max:255',
        ]);

        Produto::create($request->all());

        return redirect()->route('produtos.index')->with('success', 'Produto cadastrado com sucesso!');
    }

    // Editar produtos 
    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    // Editar produtos e Atualizar
    public function update(Request $request, Produto $produto)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'categoria' => 'required|string|max:255',
            'quantidade' => 'required|integer|min:0',
            'preco' => 'required|numeric|min:0',
            'fornecedor' => 'required|string|max:255',
        ]);

        $produto->update($request->all());

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');
    }

    // Excluir produtos
    public function destroy(Produto $produto)
    {
        $produto->delete();
        return redirect()->route('produtos.index')->with('success', 'Produto excluído do sistema.');
    }
}