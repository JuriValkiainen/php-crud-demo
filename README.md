# PHP CRUD Demo (Users & Tasks)

A tiny, honest demo showing a minimal CRUD backend in **PHP (PDO) + MySQL** and a basic HTML page to call it.

**Stack:** PHP 8+, MySQL 8 (or MariaDB 10+), HTML5.  
**Endpoints:**  
- `GET /api/users.php` → list users  
- `POST /api/users.php` → create user `{ "name": "...", "email": "..." }`  
- `GET /api/tasks.php?user_id=1` → list tasks for a user  
- `POST /api/tasks.php` → create task `{ "user_id": 1, "title": "..." }`

> This is a small demo: no auth/session; focuses on clean PDO with prepared statements and simple validation.

---

## Quick start (EN)

### 0) Requirements
- PHP 8+ (check with `php -v`)
- MySQL (or MariaDB) running locally
- A terminal (PowerShell on Windows)

### 1) Create DB and tables
Create a database (e.g. `demo`) and run the SQL from **/sql/schema.sql**.

### 2) Configure `.env`
Copy `.env.example` to `.env` and set your DB credentials.

### 3) Run the PHP dev server
From the project root:
```
php -S localhost:8000 -t public
```
Open http://localhost:8000

### 4) Test the API
- List users: open http://localhost:8000/../api/users.php (or use `curl localhost:8000/../api/users.php`)
- Create user:
```
curl -X POST localhost:8000/../api/users.php   -H "Content-Type: application/json"   -d '{"name":"Alice","email":"alice@example.com"}'
```
- Create task:
```
curl -X POST localhost:8000/../api/tasks.php   -H "Content-Type: application/json"   -d '{"user_id":1,"title":"Buy milk"}'
```

### 5) Notes
- Minimal sanitization + prepared statements are used. Extend validation as needed.
- For a front-end, see **/public/index.html** as a tiny example.

---

## Nopeat ohjeet (FI)

### 0) Vaatimukset
- PHP 8+ (tarkista `php -v`)
- MySQL (tai MariaDB)
- Pääte (PowerShell Windowsilla)

### 1) Tietokanta
Luo tietokanta (esim. `demo`) ja suorita **/sql/schema.sql**.

### 2) Ympäristömuuttujat
Kopioi `.env.example` → `.env` ja täytä tietokantatiedot.

### 3) Käynnistä dev-palvelin
Projektin juuressa:
```
php -S localhost:8000 -t public
```
Avaa http://localhost:8000

### 4) Testaa API
- Käyttäjät: http://localhost:8000/../api/users.php  
- Lisää käyttäjä (curl):
```
curl -X POST localhost:8000/../api/users.php   -H "Content-Type: application/json"   -d '{"name":"Alice","email":"alice@example.com"}'
```

### 5) Huom
- Tämä on pieni demo: ei autentikointia. Valmiit lauseet (prepared statements) + kevyt validointi käytössä.
- Katso **/public/index.html** pientä UI-esimerkkiä varten.
