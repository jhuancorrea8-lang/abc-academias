<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfessorController extends Controller
{
    // Exibir cadastro
    public function cadastro()
    {
        return view('auth.cadastro-professor');
    }

    // Registrar professor
    public function registrar(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:professores',
            'especialidade' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Professor::create([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'especialidade' => $dados['especialidade'],
            'password' => Hash::make($dados['password']),
            'ativo' => true,
        ]);

        return redirect()->route('login.professor')
            ->with('sucesso', 'Cadastro realizado! Faça seu login.');
    }

    // Exibir login
    public function login()
    {
        return view('auth.login-professor');
    }

    // Autenticar professor
    public function autenticar(Request $request)
    {
        $dados = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $professor = Professor::where('email', $dados['email'])
            ->where('ativo', true)
            ->first();

        if ($professor && Hash::check($dados['password'], $professor->password)) {
            $request->session()->put('professor_id', $professor->id);
            $request->session()->regenerate();

            return redirect()->route('professor.area')
    ->with('sucesso', 'Login de professor realizado!');
        }

        return back()->withErrors([
            'email' => 'E-mail ou senha incorretos.',
        ])->onlyInput('email');
    }
    // Área exclusiva do professor
public function minhaArea(Request $request)
{
    $professor = Professor::where('id', $request->session()->get('professor_id'))
        ->where('ativo', true)
        ->first();

    if (!$professor) {
        $request->session()->forget('professor_id');

        return redirect()->route('login.professor');
    }

    return view('professor.minha-area', compact('professor'));
}

    // Logout professor
    public function logout(Request $request)
    {
        $request->session()->forget('professor_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }
}