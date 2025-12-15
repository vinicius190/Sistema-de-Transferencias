# 💸 Transferências Light

O **Transferências Light** é uma aplicação web desenvolvida em **Laravel**, focada em operações simples e seguras de **gestão de saldo e transferência de valores entre usuários**. O projeto foi pensado para ser leve e didático.

---

## 📌 Visão Geral

O sistema permite que usuários realizem cadastro, autenticação e operações financeiras básicas dentro da aplicação, tudo de forma intuitiva e centralizada em uma tela principal (Home).

### Funcionalidades principais:

* Cadastro de usuários
* Login e logout
* Visualização de saldo da conta logada
* Adição de saldo à conta
* Pesquisa de usuários
* Transferência de valores entre usuários

---

## 🧩 Arquitetura e Conceitos

O projeto segue boas práticas do ecossistema Laravel:

* Arquitetura **MVC**
* Componentização com **Livewire**
* Validações no backend
* Interface simples e objetiva
* Disparo de email

---

## 🛠️ Tecnologias Utilizadas

* **PHP** >= 8.1
* **Laravel** 10.x / 11.x
* **MySQL** (InnoDB)
* **Blade** (Template Engine)
* **Livewire**
* **Bootstrap 5.3**
* **Jquery 3.7**
* **Composer**

---

## 📂 Estrutura do Projeto

```
app/
 ├── Livewire/
 │   ├── AdicionarSaldo.php
 │   └── TransferirSaldo.php
 ├── Mail/
 │   └── EmailTransferencia.php
 ├── Models/
 │   └── User.php
 ├── Http/
 │   └── Controllers/
 │       └── UserController.php

database/
 ├── migrations/
 │   └── create_users_table.php

resources/
 ├── views/
 │   ├── components/
 │   │   └── layout.blade.php
 │   ├── livewire/
 │   │   ├── adicionar-saldo.blade.php
 │   │   └── transferir-saldo.blade.php
 │   ├── mail/
 │   │   └── transferencia.blade.php
 │   ├── form-user.blade.php
 │   ├── home.blade.php
 │   └── login.blade.php

routes/
 └── web.php
```

---

## 🔐 Autenticação

O sistema conta com autenticação de usuários, garantindo que apenas usuários logados possam acessar a tela principal e realizar operações financeiras.

* Login
* Cadastro
* Logout
* Proteção de rotas com middleware `auth`

---

## 🏠 Tela Home

A tela principal do sistema exibe:

* Saldo atual do usuário logado
* Dois componentes **Livewire** principais:

### ➕ Adicionar Saldo

Componente responsável por:

* Inserir valores na conta do usuário logado
* Validar o valor informado
* Atualizar o saldo em tempo real

### 🔁 Transferir Saldo

Componente responsável por:

* Pesquisar usuários pelo nome
* Selecionar o usuário de destino
* Informar o valor da transferência
* Validar saldo disponível
* Realizar a transferência de forma segura

---

## ⚙️ Requisitos

Antes de iniciar o projeto, certifique-se de ter instalado:

* PHP >= 8.1
* Composer
* MySQL

---

## 🚀 Instalação

### 1️⃣ Clonar o repositório

```bash
git clone https://github.com/vinicius190/Sistema-de-Transferencias.git
cd transferencias-light
```

### 2️⃣ Instalar dependências

```bash
composer install
```

### 3️⃣ Criar e configurar o ambiente

```bash
cp .env.example .env
php artisan key:generate
```

Configure corretamente as variáveis de banco de dados no arquivo `.env`.

### 4️⃣ Rodar migrations

```bash
php artisan migrate
```

### 5️⃣ Iniciar o servidor

```bash
php artisan serve
```

A aplicação estará disponível em:

```
http://127.0.0.1:8000
```

---

## 👤 Autor

Desenvolvido por **Vinicius Nogueira de Lima**
