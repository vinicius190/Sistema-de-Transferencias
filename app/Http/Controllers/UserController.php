<?php

namespace App\Http\Controllers;

use App\Models\Transfer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        return view('form-user');
    }

    public function home()
    {
        return view('home');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|unique:users|min:11',
            'tipo' => 'required|integer',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ],[
            'name.required' => 'O campo NOME é obrigatório.',
            'cpf.required' => 'O campo CPF é obrigatório.',
            'cpf.min' => 'O campo CPF precisa ter no mínimo :min dígitos.',
            'cpf.unique' => 'O CPF digitado já existe.',
            'tipo.required' => 'O campo LOJISTA é obrigatório.',
            'email.required' => 'O campo E-MAIL é obrigatório.',
            'email.unique' => 'O E-MAIL digitado já existe.',
            'email.email' => 'O E-MAIL digitado está fora do padrão.',
            'password.required' => 'O campo SENHA é obrigatório.',
            'password.min' => 'O campo SENHA precisa ter no mínimo :min dígitos.',
        ]);

        try {
            User::create([
                'name' => $validated['name'],
                'cpf' => $validated['cpf'],
                'tipo' => $validated['tipo'],
                'saldo' => 0,
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
            ]);

            $status = 'success';
            $msg = 'Usuário criado!';
        } catch (\Throwable $th) {
            $status = 'danger';
            $msg = 'Não foi possível criar o usuário!';
        }
        return redirect()->back()->with($status, $msg);
    }

    public function login(Request $request)
    {
        $credenciais = [
            'email' => $request->get('email'),
            'password' => $request->get('password'),
        ];

        if (Auth::attempt($credenciais)) {
            return redirect('/home');
        } else {
            return redirect()->back()->with('danger', 'E-mail e/ou senha incorreto!');
        }
    }

    public function addBalance(Request $request)
    {
        try {
            $usuario = User::find(Auth::id());
            $usuario->saldo = floatval($usuario->saldo) + floatval(str_replace(['.', ','], ['', '.'], $request->get('saldo')));
            $usuario->save();

            $status = 'success';
            $msg = 'Saldo inserido com sucesso!';
        } catch (\Throwable $th) {
            $status = 'danger';
            $msg = 'Não foi possível inserir o saldo!';
        }
        return redirect()->back()->with($status, $msg);
    }
}
