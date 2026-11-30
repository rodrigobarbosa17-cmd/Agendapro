# 📅 AgendaPro

**Aluno:** Rodrigo Barbosa da Silveira **Nº:** 40

Sistema de agendamento e gestão desenvolvido em PHP/Laravel.

## 📋 Pré-requisitos

Antes de começar, certifique-se de ter instalado na sua máquina:
* **PHP** (8.1 ou superior)
* **Composer**
* **Banco de Dados** (MySQL, MariaDB ou SQLite)
* **Node.js & NPM** *(opcional, para compilar front-end)*

## 🚀 Como rodar o projeto localmente

1. **Clone o repositório:**
   `git clone https://github.com/rodrigobarbosa17-cmd/agendapro.git` e entre na pasta com `cd agendapro`

2. **Instale as dependências:**
   Rode `composer install` (e `npm install && npm run build` se usar Vite/Mix)

3. **Configure o ambiente:**
   Copie o arquivo de exemplo com `cp .env.example .env` e gere a chave com `php artisan key:generate`

4. **Configure o Banco de Dados:**
   Edite o arquivo `.env` com os dados do seu banco (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) e crie as tabelas rodando `php artisan migrate` *(ou `php artisan migrate --seed` para dados iniciais)*

5. **Inicie o servidor Artisan:**
   Rode `php artisan serve` no terminal

## 🌐 Acesso

Após iniciar o servidor, abra o navegador e acesse **http://127.0.0.1:8000** (ou `http://localhost:8000`).

## 🛠️ Dicas rápidas
* **Limpar cache do Laravel:** `php artisan optimize:clear`
* **Permissão de pastas (Linux/Mac):** `chmod -R 775 storage bootstrap/cache`
