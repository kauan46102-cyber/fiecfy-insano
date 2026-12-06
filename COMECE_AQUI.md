# Comece aqui

O projeto não vem com o arquivo `.env` (ele não pode ir para o GitHub). Sem ele o Laravel usa SQLite e entra em modo produção, e as migrations falham. Crie o `.env` antes de qualquer comando.

## Backend

```bash
cd backend
cp .env.example .env
php artisan key:generate
```

Crie o banco no MySQL:

```sql
CREATE DATABASE fiecfy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Depois:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

No PowerShell, se `cp` não funcionar, use:

```powershell
Copy-Item .env.example .env
```

## Frontend

```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

## Login de teste

`aluno@fiecfy.com` / senha `12345678`

## Rodar os testes

Os testes usam um banco separado, `fiecfy_teste`. Crie uma vez:

```sql
CREATE DATABASE fiecfy_teste CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Depois, dentro de `backend`:

```bash
php artisan test
```

## Se aparecer "APPLICATION IN PRODUCTION"

Significa que o `.env` não existe. Rode `cp .env.example .env` e `php artisan key:generate`.

## Se aparecer erro de SQLite

Mesma causa: sem `.env`, o Laravel usa SQLite. Crie o `.env` e rode `php artisan config:clear`.
