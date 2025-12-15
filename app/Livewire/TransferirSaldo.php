<?php

namespace App\Livewire;

use App\Mail\EmailTransferencia;
use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class TransferirSaldo extends Component
{
    public $busca = '';
    public $usuarioDestino = null;
    public $usuarioDestinoNome = null;
    public $usuarioDestinoEmail = null;
    public $saldo_transfer;

    protected $rules = [
        'usuarioDestino' => 'required|exists:users,id',
        'saldo_transfer' => 'required|min:0.01',
    ];

    protected $messages = [
        'usuarioDestino.required' => 'Informe o usuário que deseja transferir saldo.',
        'saldo_transfer.required' => 'Informe um valor.',
        'saldo_transfer.min'      => 'O valor deve ser maior que zero.',
    ];

    public function selecionarUsuario($id)
    {
        try {
            $usuario = User::findOrFail($id);
            $this->usuarioDestino = $usuario->id;
            $this->usuarioDestinoNome = $usuario->name;
            $this->usuarioDestinoEmail = $usuario->email;
            $this->busca = '';
            $this->dispatch('aplicar-mascara');
        } catch (\Throwable $th) {
            throw new \Exception ('Erro ao buscar usuários.');
        }
    }

    public function transferir()
    {
        try {
            $this->validate();

            if (strlen($this->saldo_transfer) > 2) {
                $somenteNumeros = preg_replace('/\D/', '', $this->saldo_transfer);
                $valorFloat = ((int) $somenteNumeros) / 100;
                $valorFormatado = number_format($valorFloat, 2, ',', '.');
                $this->saldo_transfer = floatval(str_replace(['.', ','], ['', '.'], $valorFormatado));
            }else{
                $this->saldo_transfer = floatval($this->saldo_transfer);
            }

            DB::transaction(function () {
                /** @var User $origem */
                $origem = auth()->user();
                $destino = User::findOrFail($this->usuarioDestino);

                if ($origem->saldo < $this->saldo_transfer) {
                    throw new \Exception('Saldo insuficiente!');
                }

                if ($origem->id === $destino->id) {
                    throw new \Exception('Transferência inválida!');
                }

                $origem->decrement('saldo', $this->saldo_transfer);
                $destino->increment('saldo', $this->saldo_transfer);
            });

            $status = 'success';
            $msg = 'Transferência realizada com sucesso!';

            Mail::to($this->usuarioDestinoEmail)->send(
                new EmailTransferencia($this->usuarioDestinoEmail, $this->usuarioDestinoNome, $this->saldo_transfer, auth()->user()->name)
            );

            $this->reset(['saldo_transfer', 'usuarioDestino', 'usuarioDestinoNome', 'busca']);
            $this->dispatch('saldo-atualizado');
        } catch (\Throwable $th) {
            $status = 'danger';
            $msg = $th->getMessage();
        }

        $this->dispatch('notify', type: $status, message: $msg);
    }

    public function render()
    {
        $usuarios = collect();

        try {
            if (strlen($this->busca) >= 1) {
                $usuarios = User::where('id', '!=', auth()->id())
                    ->where('email', 'like', "%{$this->busca}%")
                    ->limit(5)
                    ->get();
            }
        } catch (\Throwable $th) {
            throw new \Exception ('Erro ao buscar usuários.');
        }

        return view('livewire.transferir-saldo', compact('usuarios'));
    }
}
