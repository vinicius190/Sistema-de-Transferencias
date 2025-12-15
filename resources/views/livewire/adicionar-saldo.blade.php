<div class="card p-4">
    <h5 class="mb-3">Adicionar saldo</h5>

    <form wire:submit.prevent="adicionar">
        <div class="mb-3">
            <div class="input-group">
                <span class="input-group-text">R$</span>
                <input wire:model.defer="saldo" type="text" name="saldo" id="saldo" class="form-control" placeholder="Saldo...">
            </div>

            @error('saldo')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Adicionar saldo</button>
    </form>
    <hr>
    <div class="text-center">
        <strong>Saldo atual:</strong>
        <span>R$ {{ number_format(auth()->user()->saldo, 2, ',', '.') }}</span>
    </div>
</div>
