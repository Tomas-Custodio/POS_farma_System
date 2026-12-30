<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index()
    {
        $produtos = Produto::with('categoria')->orderBy('nome')->get();

        return response()->json($produtos);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([

            'categoria_id' => 'required|exists:categorias,id',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'img' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',

        ]);

        $produto = Produto::create($dados);

        return response()->json($produto->load('categoria'), 201);
    }

    public function show(Produto $produto)
    {
        return response()->json($produto->load('categoria'));
    }

    public function update(Request $request, Produto $produto) {
        
        $dados = $request->validate([

            'categoria_id' => 'required|exists:categorias,id',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'img' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
        ]);

        $produto->update($dados);

        return response()->json($produto->load('categoria'));
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();

        return response()->noContent();
    }
}
