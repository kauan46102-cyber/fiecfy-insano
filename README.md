# FIECfy — Projeto Final (Front-end + Back-end)

Clone do Spotify com React + Vite + Tailwind no front-end e Laravel 11 + MySQL no back-end.

## 1. Back-end (Laravel 11)

Crie o banco no MySQL (porta 3306, usuário `root`, sem senha):

```sql
CREATE DATABASE Fiecfy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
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

## 2. Front-end (React + Vite + Tailwind)

```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

Site em `http://localhost:5173`.

## 3. Conteúdo do catálogo

As 5 faixas em `backend/storage/app/public/songs/`:

| Arquivo | Música | Artista |
| --- | --- | --- |
| `kick_back.mp3` | KICK BACK | Kenshi Yonezu |
| `chouzetsu_dynamic.mp3` | Chouzetsu Dynamic | Kazuya Yoshii |
| `gurenge.mp3` | Gurenge | LiSA |
| `naruto_shippuden_op1.mp3` | Hero's Come Back!! | nobodyknows+ |
| `cruel_angels_thesis.mp3` | A Cruel Angel's Thesis | Yoko Takahashi |

As capas `capa_1.jpg` a `capa_5.jpg` ficam em `backend/storage/app/public/covers/` e as capas de playlist são `cover_anime.jpg`, `cover_descobertas.jpg`, `cover_lofi.jpg` e `cover_top50.jpg`.

## 4. Collection da API

`database/FIECfy_ThunderClient_Postman_Collection.json` — importe no Thunder Client ou Postman, rode o Login e preencha a variável `token`.

## 5. Deploy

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

O Railway roda as migrations e o `storage:link` sozinho. No primeiro deploy, use o Pre-Deploy Command `php artisan migrate --force && php artisan db:seed --force` e depois apague.

**Front-end na Vercel:** importe o repositório com Root Directory `frontend` e a variável `VITE_API_URL=https://SEU-APP.up.railway.app/api`.
