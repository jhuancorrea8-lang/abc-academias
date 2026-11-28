<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AlunoController extends Controller
{
    public function index()
    {
        return response('TESTE DO CONTROLLER', 200);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:alunos',
            'telefone' => 'required|string|min:8|confirmed',
            'senha' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Digite a senha do aluno.',
            
        ]);

        DB::insert(
    'insert into alunos (nome, email, telefone, senha) values (:nome, :email, :telefone, :senha)',
    [
        'nome' => $dados['nome'],
        'email' => $dados['email'],
        'telefone' => $dados['telefone'],
        'senha' => Hash::make($dados['senha']),
    ]
);
    }
}