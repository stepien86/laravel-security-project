# Laravel Security Demo

Projekt demonstracyjny analizy bezpieczeństwa frameworka Laravel.
Pokazuje różnicę między kodem podatnym a bezpiecznym w kontekście OWASP Top 10.

---

## Wymagania

- PHP 8.2+
- Composer 2.x
- MySQL 8.0+
- Node.js 18+

---

## Instalacja

### 1. Klonowanie repozytorium

```bash
git clone https://github.com/TWOJ_USER/laravel-security-demo.git
cd laravel-security-demo
```

### 2. Instalacja zależności PHP

```bash
composer install
```

### 3. Instalacja zależności frontendowych

```bash
npm install
npm run build
```

### 4. Konfiguracja środowiska

```bash
cp .env.example .env
php artisan key:generate
```

Otwórz plik `.env` i uzupełnij dane bazy danych:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_security_demo
DB_USERNAME=root
DB_PASSWORD=twoje_haslo
```

### 5. Baza danych

Utwórz bazę danych w MySQL:

```sql
CREATE DATABASE laravel_security_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Uruchom migracje:

```bash
php artisan migrate
```

### 6. Utwórz konto testowe

```bash
php artisan tinker --execute="App\Models\User::factory()->create(['name'=>'Test User','email'=>'test@test.com','password'=>bcrypt('password')])"
```

### 7. Uruchom aplikację

```bash
php artisan serve
```

Aplikacja dostępna pod adresem: **http://localhost:8000**

---

## Logowanie

```
Email:    test@test.com
Hasło:    password
```

---

## Struktura projektu

```
├── app/Http/Controllers/
│   ├── VulnerableController.php   ← podatny kod (demo)
│   └── SecureController.php       ← bezpieczny kod (demo)
├── resources/views/
│   ├── layouts/app.blade.php      ← główny layout z menu
│   ├── dashboard.blade.php        ← strona główna
│   ├── vulnerable/index.blade.php ← strona podatna
│   └── secure/index.blade.php     ← strona bezpieczna
└── routes/web.php
```

---
