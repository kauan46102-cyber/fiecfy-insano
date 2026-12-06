# FIECfy — Projeto Final (Front-end + Back-end)

Clone do Spotify com React + Vite + Tailwind no front-end e Laravel 11 + MySQL no back-end.

## Links

- Repositório: https://github.com/kauan46102-cyber/fiecfy-insano
- Site: https://fiecfy-insano.vercel.app/
- API: https://fiecfy-insano-production.up.railway.app/api

## Conta de teste

- E-mail: aluno@fiecfy.com
- Senha: 12345678

## Estrutura

- `frontend`: React com JavaScript, Vite e Tailwind CSS
- `backend`: Laravel 11 com Sanctum e MySQL
- `database`: collection do Thunder Client e do Postman

## Back-end

Requisitos: PHP 8.2 ou superior, Composer e MySQL.

```
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Ajuste no `.env` os dados do MySQL:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fiecfy
DB_USERNAME=root
DB_PASSWORD=
```

Depois crie o banco e popule:

```
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

A API sobe em `http://127.0.0.1:8000/api`.

## Front-end

Requisitos: Node.js 18 ou superior.

```
cd frontend
npm install
cp .env.example .env
npm run dev
```

No `.env`, aponte para a API:

```
VITE_API_URL=http://127.0.0.1:8000/api
```

O site sobe em `http://127.0.0.1:5173`.

## Rotas da API

As rotas públicas são `/api/saude`, `/api/cadastrar`, `/api/entrar` e as listagens de artistas, álbuns, músicas e playlists. As rotas de escrita exigem o cabeçalho `Authorization: Bearer <token>`, obtido em `/api/entrar`. O índice completo fica em `/api`.
