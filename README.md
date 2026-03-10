# Platformă Gestionare Evenimente

## Descriere
Aplicație web Laravel pentru gestionarea completă a evenimentelor. Permite utilizatorilor să adauge, vizualizeze, editeze și șteargă evenimente. Fiecare eveniment are asociate: titlu, descriere, dată, oră, locație.

## Funcționalități
- ✅ **Vizualizare Evenimente** - Afișare listă completă cu toate evenimentele
- ✅ **Adăugare Evenimente** - Formular pentru crearea de noi evenimente
- ✅ **Editare Evenimente** - Modificarea datelor unui eveniment existent
- ✅ **Ștergere Evenimente** - Ștergerea unui eveniment din bază de date
- ✅ **Validare Date** - Validare automată a datelor introduse
- ✅ **Design Responsiv** - Interfață prietenoasă și ușor de utilizat

## Cerințe de Sistem
- PHP >= 8.1
- Composer
- MySQL (XAMPP/Local)
- Laravel 10
- Node.js (opțional, pentru Vite)

## Instalare

### 1. Clonare/Setup Proiect
```bash
cd event_manager
```

### 2. Instalare Dependențe PHP
```bash
composer install
```

### 3. Configurare Environment
Copiază fișierul `.env.example` în `.env`:
```bash
copy .env.example .env
```

Sau editează `.env` cu detaliile MySQL:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_manager
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generare Application Key
```bash
php artisan key:generate
```

### 5. Rulare Migrații
```bash
php artisan migrate
```

### 6. Pornire Server
```bash
php artisan serve
```

Accesează aplicația: **http://127.0.0.1:8000**

## Structura Proiectului

```
event_manager/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── EventController.php      # Controllerul evenimentelor
│   └── Models/
│       └── Event.php                    # Modelul Event
├── database/
│   ├── migrations/
│   │   └── *_create_events_table.php   # Migrație tabel events
│   └── database.sqlite
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php           # Layout principal
│       └── events/
│           ├── index.blade.php         # Listare evenimente
│           ├── create.blade.php        # Formular creare
│           └── edit.blade.php          # Formular editare
├── routes/
│   └── web.php                         # Definire rute
├── .env                                # Variabile environment
└── composer.json
```

## Rute API

| Metodă | Rută | Descriere |
|--------|------|-----------|
| GET | `/events` | Afișare listă evenimente |
| GET | `/events/create` | Formular adăugare eveniment |
| POST | `/events` | Salvare eveniment nou |
| GET | `/events/{id}/edit` | Formular editare eveniment |
| PUT | `/events/{id}` | Actualizare eveniment |
| DELETE | `/events/{id}` | Ștergere eveniment |

## Model Event

**Tabel: `events`**

| Coloană | Tip | Descriere |
|---------|-----|-----------|
| id | INT | ID unic (Primary Key) |
| title | VARCHAR | Titlul evenimentului (obligatoriu) |
| description | TEXT | Descriere (opțional) |
| date | DATE | Data evenimentului (obligatoriu) |
| time | TIME | Ora evenimentului (opțional) |
| location | VARCHAR | Locația (opțional) |
| created_at | TIMESTAMP | Data creării |
| updated_at | TIMESTAMP | Data actualizării |

## Utilizare

### Adăugare Eveniment
1. Accesează `http://127.0.0.1:8000/events`
2. Apasă butonul **"Adaugă Eveniment"**
3. Completează formularul:
   - **Titlu** (obligatoriu)
   - **Data** (obligatoriu, format YYYY-MM-DD)
   - **Ora** (opțional, format HH:mm)
   - **Descriere** (opțional)
   - **Locație** (opțional)
4. Apasă **"Adaugă"**

### Vizualizare Evenimente
- Accesează `http://127.0.0.1:8000/events`
- Veți vedea tabel cu toate evenimentele sortate după dată

### Editare Eveniment
1. În tabel, apasă butonul **"Editare"** pe rândul evenimentului
2. Modifică datele dorite
3. Apasă **"Actualizează"**

### Ștergere Eveniment
1. În tabel, apasă butonul **"Ștergere"** pe rândul evenimentului
2. Confirmați ștergerea

## Validare

Aplicația validează următoarele:
- **title** - Obligatoriu, max 255 caractere
- **date** - Obligatoriu, format dată validă (YYYY-MM-DD)
- **time** - Opțional, format oră validă (HH:mm)
- **description** - Opțional, max 1000 caractere
- **location** - Opțional, max 255 caractere

## Baza de Date (phpMyAdmin)

Pentru a accesa baza de date:
1. Pornește XAMPP (Apache + MySQL)
2. Accesează `http://localhost/phpmyadmin`
3. Selectează baza de date `event_manager`
4. Veți vedea tabelul `events` cu toate evenimentele

## Comenzi Utile

```bash
# Pornire server
php artisan serve

# Rulare migrații
php artisan migrate

# Reset bază de date (ștergere + creare tabele)
php artisan migrate:refresh

# Afișare toate rutele
php artisan route:list

# Curățare cache
php artisan cache:clear
```

## Rezolvare Probleme

### Pagina albă
```bash
php artisan cache:clear
php artisan view:clear
```

### Erori bază de date
- Verifică configurația `.env`
- Asigură-te că MySQL este pornit
- Rulează `php artisan migrate`

### Erori de permisiuni
```bash
# Windows - N/A, dar asigură-te că folderul nu e read-only
# Linux/Mac
chmod -R 755 storage bootstrap/cache
```

## Tehnologii Folosite
- **Backend:** Laravel 10, PHP 8.1+
- **Frontend:** Blade Templates, CSS, Bootstrap
- **Bază de Date:** MySQL
- **ORM:** Eloquent

## Autor
Proiect de evaluare - Dezvoltarea Aplicațiilor Web

## Licență
MIT License