<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrinquedoController;
use App\Http\Controllers\PacoteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CambioController;
use App\Http\Controllers\IngressoController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\LojaController;
use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\PerfilController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('usuarios', UsuarioController::class);
    
    // LOJA / E-COMMERCE ROUTES
    Route::get('/loja/atracoes', [LojaController::class, 'atracoes'])->name('loja.atracoes');
    Route::get('/loja/pacotes', [LojaController::class, 'pacotes'])->name('loja.pacotes');
    
    Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho.index');
    Route::post('/carrinho/add', [CarrinhoController::class, 'add'])->name('carrinho.add');
    Route::post('/carrinho/remove', [CarrinhoController::class, 'remove'])->name('carrinho.remove');
    Route::post('/carrinho/checkout', [CarrinhoController::class, 'checkout'])->name('carrinho.checkout');
    Route::post('/carrinho/update', [CarrinhoController::class, 'update'])->name('carrinho.update');
    
    Route::get('/minhas-compras', [LojaController::class, 'minhasCompras'])->name('loja.compras');
    
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::post('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    
    // Admin only routes can be protected inside controllers or with middleware, using controllers is fine for now based on logic inside.
    Route::resource('cambios', CambioController::class);
    Route::resource('ingressos', IngressoController::class);
    Route::resource('brinquedos', BrinquedoController::class);
    Route::resource('pacotes', PacoteController::class);
    
    Route::get('/vendas/relatorio', [VendaController::class, 'relatorio'])->name('vendas.relatorio');
    Route::post('/vendas/relatorio', [VendaController::class, 'gerarRelatorio'])->name('vendas.gerar_relatorio');
    Route::resource('vendas', VendaController::class);
});
Route::get('/vendas/horarios-disponiveis', [App\Http\Controllers\VendaController::class, 'getHorariosDisponiveis'])->name('vendas.horarios');
Route::get('/vendas/saldos-disponiveis', [App\Http\Controllers\VendaController::class, 'getSaldosUsuario'])->name('vendas.saldos');

Route::get('/usuarios/create', [App\Http\Controllers\UsuarioController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [App\Http\Controllers\UsuarioController::class, 'store'])->name('usuarios.store');

