<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;


// 1. Categorias e Produtos (CRUD completo de API)
Route::apiResource('categorias', CategoriaController::class);
Route::get('/produto-categoria', [CategoriaController::class, 'produto_categoria']);
Route::apiResource('produtos', ProdutoController::class);

// 2. Lotes (ex: controle de validade e stock da farmácia)
Route::apiResource('lotes', LoteController::class);

// Rota extra útil: listar todos os lotes de um produto específico
Route::get('produtos/{produto}/lotes', [LoteController::class, 'porProduto']);

// 3. Pedidos (Orders)
Route::apiResource('orders', OrderController::class);

// Rota extra útil: finalizar/fechar o pedido no POS e baixar o stock
Route::post('orders/{order}/finalizar', [OrderController::class, 'finalizar']);

Route::get('/dashboard', [DashboardController::class, 'index']);

// // 4. Itens do Pedido (Order Items)
// Route::apiResource('order-items', OrderItemController::class);

// // Rota aninhada para adicionar ou listar itens diretamente dentro de um pedido
// Route::get('orders/{order}/items', [OrderItemController::class, 'index']);
// Route::post('orders/{order}/items', [OrderItemController::class, 'store']);


// Rotas públicas (não precisam de token)

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Rotas protegidas (precisam de token no header: Authorization: Bearer <token>)
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me',      [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});