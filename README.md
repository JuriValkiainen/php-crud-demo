# PHP CRUD Demo (Users & Tasks)

A tiny, honest demo showing a minimal CRUD backend in **PHP (PDO) + MySQL** and a basic HTML page to call it.

- **Stack:** PHP 8+, MySQL 8+ (or MariaDB 10+), Apache (XAMPP) or PHP built-in server, Vanilla JS.
- **Focus:** clean PDO with prepared statements, small but correct validation, proper HTTP status codes.

---

## Project structure

```
php-crud-demo/
├─ api/
│  ├─ db.php          # PDO bootstrap, helpers (respond/json_input)
│  ├─ users.php       # GET list, POST create (409 on duplicate email)
│  └─ tasks.php       # GET list(+filter), POST create, PUT update status, DELETE
├─ public/
│  └─ index.html      # minimal UI to exercise the API
├─ sql/
│  └─ schema.sql      # users/tasks tables; uq_users_email named UNIQUE constraint
├─ .env.example       # environment template (no secrets)
├─ README.md
└─ .gitignore
```

---

## Quick start (Windows + XAMPP)

1. Start **XAMPP Control Panel** → **Apache** + **MySQL** = Start.  
2. Open **phpMyAdmin** → create DB **`demo`** (collation `utf8mb4_unicode_ci`).  
3. Import **`/sql/schema.sql`** into `demo`.  
4. Copy **`.env.example` → `.env`** and set local credentials:
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=demo
   DB_USER=root
   DB_PASS=
   DB_CHARSET=utf8mb4
   ```
5. Open **http://localhost/php-crud-demo/public/**

### API base (XAMPP)
- `GET  http://localhost/php-crud-demo/api/users.php`
- `POST http://localhost/php-crud-demo/api/users.php`
- `GET  http://localhost/php-crud-demo/api/tasks.php?user_id=ID[&status=open|done]`
- `POST http://localhost/php-crud-demo/api/tasks.php`
- `PUT  http://localhost/php-crud-demo/api/tasks.php`
- `DELETE http://localhost/php-crud-demo/api/tasks.php?id=ID`

---

## Quick start (PHP built-in server, no XAMPP)

Run from the **project root** (so `/api` and `/public` are reachable as paths):

```bash
php -S localhost:8000
```

- Frontend: **http://localhost:8000/public/**
- API base: **http://localhost:8000/api/**

---

## API reference

### Users
- **GET** `/api/users.php`  
  Returns: array of users `[{ id, name, email, created_at }]`.
- **POST** `/api/users.php`  
  Body (JSON or `application/x-www-form-urlencoded`):
  ```json
  { "name": "Alice Demo", "email": "alice.demo@example.com" }
  ```
  Responses:
  - `201 Created` → `{ id, name, email }`
  - `409 Conflict` → `{ "error": "email must be unique" }`
  - `400 Bad Request` → `{ "error": "name and email are required" }`
  - `400 Bad Request` → `{ "error": "invalid email" }`

> Schema note: `users.email` has a named UNIQUE constraint **`uq_users_email`**.

### Tasks
- **GET** `/api/tasks.php?user_id=ID[&status=open|done]`  
  Returns tasks for a user; optional status filter.  
  Response: array of `{ id, user_id, title, status, created_at }`.
- **POST** `/api/tasks.php`  
  Body (JSON or form):
  ```json
  { "user_id": 1, "title": "Buy milk", "status": "open" }
  ```
  Response: `201 Created` with `{ id, user_id, title, status }`.
- **PUT** `/api/tasks.php`  
  Body:
  ```json
  { "id": 123, "status": "open" }
  ```
  Response: `200 OK` with updated task.
- **DELETE** `/api/tasks.php?id=123`  
  Response: `200 OK` → `{ "deleted": true, "id": 123 }`.

---

## Quick test (PowerShell)

```powershell
# List users
Invoke-RestMethod -Uri "http://localhost/php-crud-demo/api/users.php" -Method Get

# Create user (JSON)
$new = @{ name="Demo User"; email=("demo"+(Get-Random)+"@example.com") } | ConvertTo-Json
Invoke-RestMethod -Uri "http://localhost/php-crud-demo/api/users.php" -Method Post -Body $new -ContentType "application/json"

# Duplicate email (409)
$dup = @{ name="Dup"; email="alice.demo@example.com" } | ConvertTo-Json
try {
  Invoke-RestMethod -Uri "http://localhost/php-crud-demo/api/users.php" -Method Post -Body $dup -ContentType "application/json" -ErrorAction Stop
} catch { "HTTP status: " + $_.Exception.Response.StatusCode.value__ }

# Create task (JSON)
$task = @{ user_id=1; title="Sample task"; status="open" } | ConvertTo-Json
Invoke-RestMethod -Uri "http://localhost/php-crud-demo/api/tasks.php" -Method Post -Body $task -ContentType "application/json"

# List tasks (filter: done/open)
Invoke-RestMethod -Uri "http://localhost/php-crud-demo/api/tasks.php?user_id=1&status=open" -Method Get
```

*(Using the built-in server? Replace the base URL with `http://localhost:8000/`.)*

---

## Environment & security

- `.env` is **gitignored**; only `.env.example` is in the repo.  
- In production, ensure **`.env` and `/sql` are not web-accessible** (move them outside web root or deny via web server rules).  
- Errors are returned as JSON; display of PHP notices in browser should be disabled for production.  
- All DB operations use **PDO prepared statements**.

---

## Data model (summary)

- **users**: `id (PK)`, `name`, `email (UNIQUE uq_users_email)`, `created_at`
- **tasks**: `id (PK)`, `user_id (FK → users.id ON DELETE CASCADE)`, `title`, `status ('open'|'done')`, `created_at`

---

## Notes

- Minimal, framework-free PHP for clarity.  
- Frontend is a single HTML file (`public/index.html`) that exercises all endpoints.  
- Good next steps: pagination for tasks, simple auth (JWT or session), CORS if hosting frontend separately, vhost (`php-crud-demo.local`) for cleaner URLs.
