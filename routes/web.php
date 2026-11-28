<?php

use App\Http\Controllers\AcademiaController;
use App\Http\Controllers\AlunoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfessorController;

Route::view('/', 'inicio')->name('inicio');
Route::view('/sobre', 'sobre')->name('sobre');

Route::view('/modalidades', 'modalidades')->name('modalidades');

Route::view('/planos', 'planos')->name('planos');

Route::get('/horarios', function (AcademiaController $academia) {
    $horarios = collect($academia->modalidades()->getData(true))
        ->map(function ($modalidade) use ($academia) {
            $resposta = $academia->horarios($modalidade['id']);

            return $resposta->getStatusCode() === 200
                ? $resposta->getData(true)
                : null;
        })
        ->filter()
        ->values();

    $professores = $academia->professores()->getData(true);

    return view('horarios', compact('horarios', 'professores'));
})->name('horarios');

Route::view('/contato', 'contato')->name('contato');

Route::get('/alunos', [AlunoController::class, 'index'])->name('alunos.index');
Route::post('/alunos', [AlunoController::class, 'store'])->name('alunos.store');
// Autenticação
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'autenticar'])->name('login.autenticar');

Route::get('/cadastro', [AuthController::class, 'cadastro'])->name('cadastro');
Route::post('/cadastro', [AuthController::class, 'registrar'])->name('cadastro.registrar');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Autenticação de professores
Route::get('/professor/cadastro', [ProfessorController::class, 'cadastro'])
    ->name('cadastro.professor');

Route::post('/professor/cadastro', [ProfessorController::class, 'registrar'])
    ->name('cadastro.professor.registrar');

Route::get('/professor/login', [ProfessorController::class, 'login'])
    ->name('login.professor');

Route::post('/professor/login', [ProfessorController::class, 'autenticar'])
    ->name('login.professor.autenticar');

Route::post('/professor/logout', [ProfessorController::class, 'logout'])
    ->name('logout.professor');

// Área exclusiva do professor
Route::get('/professor/minha-area', [ProfessorController::class, 'minhaArea'])
    ->name('professor.area');
    
    // Área exclusiva do aluno
Route::get('/minha-area', [AuthController::class, 'minhaArea'])
    ->middleware('auth')
    ->name('aluno.area');