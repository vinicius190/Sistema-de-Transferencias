<x-layout title="Login">
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card">
            <div class="card-body">
                <h2 class="text-center">Login</h2>
                <form action="/login" method="POST">
                    @csrf
                    <div class="my-2">
                        <label for="email">Email</label>
                        <input type="text" name="email" class="form-control" required>
                    </div>
                    <div class="my-2">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mt-4 text-center">
                        <input type="submit" class="btn btn-outline-primary w-100" value="Entrar">
                    </div>
                </form>
                <p class="m-4">Não possui login? <a href="/cadastro">Cadastre-se</a> agora.</p>
            </div>
        </div>
    </div>
</x-layout>
