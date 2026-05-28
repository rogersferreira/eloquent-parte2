<?php

use Illuminate\Support\Facades\Route;
use App\Models\Aluno;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\TelefoneController;
use App\Http\Controllers\EmprestimoController;

Route::get('/', function () {
    return view('index');
})->name('raiz');

# ROTAS DE ALUNO ==================================================================================
Route::get('/aluno',                [AlunoController::class, 'index'])->name('aluno.index');
Route::get('/aluno/create',         [AlunoController::class, 'create'])->name('aluno.create');
Route::post('/aluno',               [AlunoController::class, 'store'])->name('aluno.store');
Route::get('/aluno/{id}/view',      [AlunoController::class, 'view'])->name('aluno.view');
Route::post('/aluno/{id}/update',   [AlunoController::class, 'update'])->name('aluno.update');
Route::get('/aluno/{id}/destroy',   [AlunoController::class, 'destroy'])->name('aluno.destroy');
Route::get('/aluno/search',         [AlunoController::class, 'search'])->name('aluno.search');

# ROTAS DE LIVRO ==================================================================================
Route::get('/livro',                [LivroController::class, 'index'])->name('livro.index');

# ROTAS DE TELEFONE ===============================================================================
Route::get('/telefone',             [TelefoneController::class, 'index'])->name('telefone.index');

# ROTAS DE EMPRÉSTIMO =============================================================================
Route::get('/emprestimo',           [EmprestimoController::class, 'index'])->name('emprestimo.index');
