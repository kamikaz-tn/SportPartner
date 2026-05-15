# Sport Partner

Find gym partners, padel teammates, and fitness friends based on your goals, discipline, and lifestyle.

Laravel 11 + Breeze (Blade + Tailwind) + Reverb realtime chat + SQLite.

## Stack

- Laravel 11, PHP 8.5
- Laravel Breeze (Blade) for auth scaffolding
- Tailwind CSS via Vite
- Laravel Reverb for realtime broadcasting
- SQLite

## Features

- Landing page (`/`)
- Register / Login / Forgot password (Breeze)
- Authenticated dashboard (`/dashboard`) with stats and quick links
- Profile with sport, level, city, goals, bio (`/profile`)
- Public profile view (`/users/{id}`)
- Browse and filter athletes (`/browse`)
- Partner requests: send, accept, decline (`/partners`)
- Realtime 1:1 chat with accepted partners (`/chat`)
- Nearby sport spots: gyms, padel courts, running spots (`/nearby`)

## Setup

```powershell
composer install
npm install
php artisan migrate:fresh --seed
npm run build
```

## Run

In separate terminals:

```powershell
php artisan serve
npm run dev
php artisan reverb:start
```

(`reverb:start` is only required for realtime chat.)

## Seeded credentials

- Email: `test@example.com`
- Password: `password`

Plus 10 random athletes across Casablanca, Rabat, Marrakech, Tangier, Agadir, and 10 sport spots.

## Routes

| Route | Purpose |
|---|---|
| `GET /` | Landing page |
| `GET /dashboard` | Authenticated home |
| `GET /browse` | Browse + filter athletes |
| `GET /users/{user}` | Public profile |
| `GET /partners` | Incoming, sent, accepted |
| `POST /partner-requests` | Send request |
| `PATCH /partner-requests/{id}/accept|decline` | Respond |
| `GET /chat` | Conversation list |
| `GET /chat/open/{user}` | Open or create conversation |
| `GET /chat/{conversation}` | Thread view |
| `POST /chat/{conversation}/messages` | Send message |
| `GET /nearby` | Sport spots |
| `GET /profile` | Edit profile |
