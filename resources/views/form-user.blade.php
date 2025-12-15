<x-layout title="Cadastro de Usuário">
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card">
            <div class="card-body">
                <h2 class="text-center my-2">Cadastro de usuário</h2>
                <form action="/cadastro" method="POST">
                    @csrf
                    <div class="my-2 text-center">
                        <label for="tipo">Você é Lojista?</label>
                    </div>
                    <div class="my-2 text-center">
                        <input type="radio" class="form-check-input" name="tipo" id="lojista_sim" value="1" required>
                        <label for="lojista_sim" class="me-4">Sim</label>
                        <input type="radio" class="form-check-input ms-4" name="tipo" id="lojista_nao" value="0">
                        <label for="lojista_nao">Não</label>
                    </div>
                    <div class="my-2">
                        <label for="name">Nome</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="my-2">
                        <label for="cpf">CPF</label>
                        <input type="text" name="cpf" id="cpf" class="form-control" required>
                    </div>
                    <div class="my-2">
                        <label for="email">E-mail</label>
                        <input type="text" name="email" class="form-control" required>
                    </div>
                    <div class="my-2">
                        <label for="password">Senha</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="my-2 text-center">
                        <input type="submit" class="btn btn-outline-primary w-100" value="Salvar">
                    </div>
                </form>
                <p class="m-4 text-center">Voltar a tela de <a href="/">login</a> agora.</p>
            </div>
        </div>
    </div>
</x-layout>
