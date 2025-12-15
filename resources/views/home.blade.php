<x-layout title="Home">
    <div class="d-flex flex-column justify-content-center align-items-center vh-100">
        <div class="d-flex gap-4 mb-4">
            <livewire:adicionar-saldo />
            @if (auth()->user()->tipo == 0)
                <livewire:transferir-saldo />
            @endif
        </div>
        <div class="w-100 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100">Sair</button>
            </form>
        </div>
    </div>
</x-layout>
