<?php

use App\Http\Controllers\EstudanteController;
use App\Http\Controllers\AlunoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::get('/', function () {
    return view('welcome');
});

Route::get('/estudantes', [EstudanteController::class, 'index'])->name('estudantes.index');
Route::get('/estudantes/{id}', [EstudanteController::class, 'show'])->name('estudantes.show');

Route::get('/alunos', [AlunoController::class, 'index'])->name('alunos.index');

Route::get('/alunos/create', [AlunoController::class, 'create'])->name('alunos.create');

Route::post('/alunos', [AlunoController::class, 'store'])->name('alunos.store');

Route::get('/alunos/{aluno}', [AlunoController::class, 'show'])->name('alunos.show');

Route::get('/alunos/{aluno}/edit', [AlunoController::class, 'edit'])->name('alunos.edit');

Route::put('/alunos/{aluno}', [AlunoController::class, 'update'])->name('alunos.update');

Route::delete('/alunos/{aluno}', [AlunoController::class, 'destroy'])->name('alunos.destroy');
