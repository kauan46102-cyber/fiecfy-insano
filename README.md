# FIECfy — Projeto Final (Front-end + Back-end)

Clone do Spotify com React + Vite + Tailwind no front-end e Laravel 11 + MySQL no back-end.

## 1. Back-end (Laravel 11)

Crie o banco no MySQL (porta 3306, usuário `root`, sem senha):

```sql
CREATE DATABASE fiecfy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan config:clear
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

API em `http://127.0.0.1:8000/api`.

Usuário criado pelo seeder: `aluno@fiecfy.com` / `12345678`.

O `storage:link` é obrigatório: as capas e os MP3 ficam em `storage/app/public` e são servidos por `/storage/...`.

O player usa `GET /api/musicas/{id}/audio`, que responde com `206 Partial Content` e aceita Range. Sem isso a barra de progresso não avança no `php artisan serve`.

Para rodar os testes, crie o banco `fiecfy_teste` uma vez e rode `php artisan test` dentro de `backend`.

## 2. Front-end (React + Vite + Tailwind)

```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

Site em `http://localhost:5173`.

## 3. Endpoints

| Método | Rota | Autenticação |
| --- | --- | --- |
| GET | `/api/saude` | pública |
| POST | `/api/cadastrar` | pública |
| POST | `/api/entrar` | pública |
| GET | `/api/eu` | Bearer |
| POST | `/api/sair` | Bearer |
| GET | `/api/artistas` | pública |
| GET | `/api/artistas/{id}` | pública |
| POST/PUT/DELETE | `/api/artistas` | Bearer |
| GET | `/api/albums` | pública |
| GET | `/api/albums/{id}` | pública |
| POST/PUT/DELETE | `/api/albums` | Bearer |
| GET | `/api/musicas` | pública |
| GET | `/api/musicas/{id}` | pública |
| GET | `/api/musicas/{id}/audio` | pública |
| POST/PUT/DELETE | `/api/musicas` | Bearer |
| GET | `/api/playlists` | pública |
| GET | `/api/playlists/{id}` | pública |
| POST/PUT/DELETE | `/api/playlists` | Bearer |
| POST | `/api/playlists/{id}/restaurar` | Bearer |
| DELETE | `/api/playlists/{id}/definitivo` | Bearer |
| POST | `/api/playlists/{id}/musicas` | Bearer |
| DELETE | `/api/playlists/{id}/musicas/{musicaId}` | Bearer |
| POST | `/api/enviar-arquivo` | Bearer |

Listagens aceitam `busca`, `categoria` e `page`, e devolvem `dados` com `meta` (`total`, `por_pagina`, `pagina_atual`, `ultima_pagina`).

## 4. Tabelas

`usuarios`, `artistas`, `albums`, `musicas`, `playlists`, `playlist_musica` e `tokens_acesso`. As colunas de data usam `criado_em`, `atualizado_em` e `excluido_em`.

## 5. Conteúdo do catálogo

As 5 faixas em `backend/storage/app/public/songs/`:

| Arquivo | Música | Artista |
| --- | --- | --- |
| `kick_back.mp3` | KICK BACK | Kenshi Yonezu |
| `chouzetsu_dynamic.mp3` | Chouzetsu Dynamic | Kazuya Yoshii |
| `gurenge.mp3` | Gurenge | LiSA |
| `naruto_shippuden_op1.mp3` | Hero's Come Back!! | nobodyknows+ |
| `cruel_angels_thesis.mp3` | A Cruel Angel's Thesis | Yoko Takahashi |

Cada MP3 tem a capa do mesmo anime em `backend/storage/app/public/covers/`, com o mesmo nome do áudio. As capas de playlist são `cover_anime.jpg`, `cover_descobertas.jpg`, `cover_lofi.jpg` e `cover_top50.jpg`.

## 6. Collection da API

`database/FIECfy_ThunderClient_Postman_Collection.json` — importe no Thunder Client ou Postman, rode o `Entrar` e preencha a variável `token` com o valor devolvido.

## 7. Deploy

**API no Railway:** novo projeto com um banco MySQL e um serviço ligado ao repositório, com Root Directory `backend`. Variáveis do serviço:

```
APP_KEY=base64:...
APP_ENV=production
APP_DEBUG=false
APP_URL=https://SEU-APP.up.railway.app
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
MAIL_MAILER=log
LOG_CHANNEL=stderr
```

No primeiro deploy, use o Pre-Deploy Command `php artisan migrate --force --seed && php artisan storage:link`. Depois que o banco estiver populado, troque por `php artisan migrate --force && php artisan storage:link`, senão o seed roda a cada deploy.

**Front-end na Vercel:** importe o repositório com Root Directory `frontend` e a variável `VITE_API_URL=https://SEU-APP.up.railway.app/api`.

## 8. Entrega no Classroom

Poste os quatro itens:

1. Link do repositório no GitHub.
2. Link do site na Vercel.
3. URL base da API em produção, por exemplo `https://SEU-APP.up.railway.app/api`.
4. Arquivo `database/FIECfy_ThunderClient_Postman_Collection.json`.

Antes de postar, confirme que o repositório não tem `node_modules` nem `.env`:

```bash
git ls-files | grep -c node_modules
git ls-files | grep -c "\.env$"
```

Os dois comandos devem devolver `0`.
