<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LoteController extends Controller {

    // Listar todos os lotes (ordenados pelos que vencem primeiro - FEFO)

    public function index() {

        $lotes = Lote::with('produto')
            ->orderBy('data_validade', 'asc')
            ->get();

        return response()->json(['lotes' =>$lotes]);
    }

    // Registar a entrada de um novo lote na farmácia

    public function store(Request $request) {

        $dados = $request->validate([

            'produto_id'         => 'required|exists:produtos,id',
            'data_validade'      => 'required|date|after:today',
            'quantidade_inicial' => 'required|integer|min:1',
            'preco_compra'       => 'nullable|numeric|min:0',

        ]);

        $dados['numero_lote'] = 'LOTE-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        // Quando o lote entra, a quantidade atual é igual à inicial

        $dados['quantidade_atual'] = $dados['quantidade_inicial'];
        $dados['ativo'] = true;

        $lote = Lote::create($dados);

        return response()->json([
            'message' => 'Lote registado com sucesso!',
            'lote' => $lote->load('produto')
        ], 201);
    }

    // Mostrar detalhes de um lote específico
    public function show(Lote $lote)
    {
        return response()->json($lote->load('produto'));
    }

    // Atualizar dados do lote (ex: corrigir validade ou bloquear lote)
    public function update(Request $request, Lote $lote)
    {
        $dados = $request->validate([
            'numero_lote'      => 'sometimes|string|max:100',
            'data_validade'    => 'sometimes|date',
            'quantidade_atual' => 'sometimes|integer|min:0',
            'preco_compra'     => 'nullable|numeric|min:0',
            'ativo'            => 'sometimes|boolean',
        ]);

        $lote->update($dados);

        return response()->json([

            'message' => 'Lote atualizado!',
            'lote' => $lote
        ]);
    }

    // Apagar lote
    public function destroy(Lote $lote)
    {
        $lote->delete();

        return response()->json([
            'message' => 'Lote removido com sucesso!'
        ]);
    }
}
