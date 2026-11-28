<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Exibir página de login
    public function login()
    {
        return view('auth.login');
    }

    // Processar login
    public function autenticar(Request $request)
    {
        $dados = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($dados)) {
            $request->session()->regenerate();

            return redirect()->route('aluno.area');
        }

        return back()->withErrors([
            'email' => 'E-mail ou senha incorretos.',
        ])->onlyInput('email');
    }

    // Exibir cadastro
    public function cadastro()
    {
        return view('auth.cadastro');
    }

    // Processar cadastro
    public function registrar(Request $request)
    {
        $dados = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $usuario = User::create([
            'name' => $dados['name'],
            'email' => $dados['email'],
            'password' => Hash::make($dados['password']),
            'tipo' => 'aluno',
        ]);

        Auth::login($usuario);

        $request->session()->regenerate();

        return redirect()->route('aluno.area');
    }
    // Área do aluno
public function minhaArea()
{
    if (Auth::user()->tipo !== 'aluno') {
        return redirect()->route('aluno.area');
    }

    return view('aluno.minha-area');
}

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }
}