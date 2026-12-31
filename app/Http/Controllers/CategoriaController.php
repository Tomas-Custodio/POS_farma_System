<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class CategoriaController extends Controller {

    public function produto_categoria(){

        $produtos_categoria = Categoria::with('produtos')->whereHas('produtos')->orderBy('nome')->get();

        return response()->json(['produto_categoria' => $produtos_categoria],200);

    }

    public function index() {

        $categorias = Categoria::orderBy('nome')->get();
        $produtos = Produto::with('categoria')->latest()->get();

        return response()->json([

                'produtos' => $produtos,
                'categorias' => $categorias],200);
    }

     public function store(Request $request) {

        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        $categoria = Categoria::create($dados);

        return response()->json($categoria, 201);
    }

    public function update(Request $request, Categoria $categoria) {

        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        $categoria->update($dados);

        return response()->json($categoria);
    }

    public function edit(Categoria $category)
    {
        //
    }

  
    public function destroy(Categoria $categoria) {

        $categoria->delete();
        return response()->noContent();
    }
}

