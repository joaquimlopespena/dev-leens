# DevLeens

Plataforma para ajudar CTOs a encontrar e avaliar desenvolvedores open source a partir do GitHub.

## Tecnologias utilizadas

- Laravel 13
- PHP 8.3+
- PostgreSQL
- Livewire 3
- Alpine.js
- Tailwind CSS
- Laravel Breeze
- Laravel HTTP Client

## Como instalar

1. Clone o repositório.
2. Copie o arquivo de ambiente:
   ```bash
   cp .env.example .env
   ```
3. Inicie os containers:
   ```bash
   ./vendor/bin/sail up -d
   ```
4. Instale as dependências PHP:
   ```bash
   ./vendor/bin/sail composer install
   ```
5. Gere a chave da aplicação:
   ```bash
   ./vendor/bin/sail artisan key:generate
   ```
6. Execute as migrations:
   ```bash
   ./vendor/bin/sail artisan migrate
   ```
7. Instale as dependências do frontend:
   ```bash
   ./vendor/bin/sail npm install
   ```
8. Gere os assets:
   ```bash
   ./vendor/bin/sail npm run build
   ```

## Como executar

1. Garanta que os containers estão ativos:
   ```bash
   ./vendor/bin/sail up -d
   ```
2. Inicie o Vite:
   ```bash
   ./vendor/bin/sail npm run dev
   ```
3. Acesse `http://localhost/developers`.

## Estrutura de pastas

```text
app/
Actions/
DTOs/
Enums/
Exceptions/
Http/
    Controllers/
    Requests/
    Resources/
Jobs/
Models/
Policies/
Repositories/
Services/
    GitHub/
Support/
```
