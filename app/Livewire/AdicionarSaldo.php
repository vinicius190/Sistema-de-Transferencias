<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;

class AdicionarSaldo extends Component
{
    public $saldo;
    protected $rules = ['saldo' => 'required|min:0.01'];

    protected $messages = [
        'saldo.required' => 'Informe um valor.',
        'saldo.min'      => 'O valor deve ser maior que zero.',
    ];

    public function adicionar()
    {
        $this->validate();
        /** @var User $user */
        $user = auth()->user();
        $user->increment('saldo', floatval(str_replace(['.', ','], ['', '.'], $this->saldo)));
        $this->dispatch('notify', type: 'success', message: 'Saldo adicionado com sucesso!');
    }

    #[On('saldo-atualizado')]
    public function atualizarSaldo()
    {
        /** @var User $user */
        $user = auth()->user();
        $this->saldo = $user->fresh()->saldo;
    }

    public function render()
    {
        return view('livewire.adicionar-saldo');
    }
}
