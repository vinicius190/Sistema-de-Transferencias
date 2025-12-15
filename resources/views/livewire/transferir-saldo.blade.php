<div class="card p-4 position-relative">
    <h5 class="mb-3">Transferir saldo</h5>

    <form wire:submit.prevent="transferir">
        <div class="mb-3 position-relative">
            <label class="form-label">Buscar usuário</label>
            <input type="text" class="form-control" placeholder="Digite o email" wire:model.live="busca">

            @if($usuarios->count() && $busca !== '')
                <ul class="list-group position-absolute w-100 mt-1" style="z-index: 1000;">
                    @foreach($usuarios as $user)
                        <li class="list-group-item list-group-item-action" wire:click="selecionarUsuario({{ $user->id }})">
                            {{ $user->name }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        @if ($usuarioDestinoNome)
            <div class="mb-3">
                <label class="form-label">
                    Usuário selecionado:
                    <span class="text-center fw-semibold">
                        {{ $usuarioDestinoNome ?: '' }}
                    </span>
                </label>
            </div>

            <div class="mb-3">
                <label class="form-label">Valor da transferência</label>
                <div class="input-group">
                    <span class="input-group-text">R$</span>
                    <input wire:model.defer="saldo_transfer" type="text" name="saldo_transfer" id="saldo_transfer" class="form-control" placeholder="Saldo...">
                </div>
                @error('saldo_transfer')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Transferir</button>
        @endif
    </form>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('aplicar-mascara', () => {
            $('#saldo_transfer').mask('000.000.000,00', { reverse: true });
        });
    });
</script>
