<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Categoria;
use App\Models\Lote;
use App\Models\Order; // ajusta se for Venda
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller {

    public function index() {

        $totalUsers = User::count();
        $produtos   = Produto::count();
        $categorias = Categoria::count();

        $lotesAtivos = Lote::where('ativo', true)->count();

        $lotesVencendo = Lote::where('ativo', true)
            ->whereDate('data_validade', '>=', now())
            ->whereDate('data_validade', '<=', now()->addDays(30))
            ->count();

        $lotesVencidos = Lote::where('ativo', true)
            ->whereDate('data_validade', '<', now())
            ->count();

        $totalVendas = Order::count();
        $valorTotalVendas = Order::sum('total'); // ajusta o campo

        $ultimasVendas = Order::with('user') // se existir
            ->latest()
            ->take(5)
            ->get();


    return response()->json([
        'produtos'           => $produtos,
        'categorias'         => $categorias,
        'lotes_ativos'       => $lotesAtivos,
        'lotes_vencendo'     => $lotesVencendo,
        'lotes_vencidos'     => $lotesVencidos,
        'total_users'        => $totalUsers,
        'total_vendas'       => $totalVendas,
        'valor_total_vendas' => $valorTotalVendas,
        'ultimas_vendas'     => $ultimasVendas,
    ]);
    }
}