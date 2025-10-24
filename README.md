# Car Parts Inventory Management System

Webová aplikácia na správu inventára auto-dielov vytvorená pomocou Laravel 12 (backend) a Vue.js 3 (frontend).

## Požiadavky

- PHP >= 8.2
- Composer
- Node.js >= 16
- MySQL databáza
- Laravel Valet/Laragon alebo iný lokálny server

## Inštalácia

### Backend (Laravel)

1. Prejdite do Laravel priečinka:
```bash
cd laravel
```

2. Nainštalujte závislosti:
```bash
composer install
```

3. Vytvorte `.env` súbor (ak neexistuje):
```bash
cp .env.example .env
```

4. Nastavte databázové pripojenie v `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=car_parts_inventory
DB_USERNAME=root
DB_PASSWORD=
```

5. Vygenerujte aplikačný kľúč:
```bash
php artisan key:generate
```

6. Vytvorte databázu `car_parts_inventory` v MySQL

7. Spustite migrácie:
```bash
php artisan migrate
```

8. Spustite Laravel server:
```bash
php artisan serve
```
Server bude dostupný na `http://localhost:8000`

### Frontend (Vue.js)

1. V novom termináli prejdite do Vue priečinka:
```bash
cd vue
```

2. Nainštalujte závislosti:
```bash
npm install
```

3. Spustite vývojový server:
```bash
npm run dev
```
Aplikácia bude dostupná na `http://localhost:5173`

## Funkcie

### Správa áut
- Zobrazenie zoznamu áut s možnosťou filtrovania
- Pridávanie nových áut
- Úprava existujúcich áut
- Mazanie áut (iba ak nemajú priradené diely)
- Detail auta s prehľadom jeho dielov

### Správa dielov
- Zobrazenie zoznamu dielov s možnosťou filtrovania
- Pridávanie nových dielov
- Úprava existujúcich dielov
- Mazanie dielov
- Priradenie dielu k autu

### Validácia
- Povinné polia: názov auta, názov dielu, sériové číslo
- Evidenčné číslo je povinné ak je auto registrované
- Sériové číslo musí byť jedinečné
- Vlastné validačné pravidlá pomocou Form Request tried

### Filtrovanie
- Autá: vyhľadávanie podľa názvu/EČV, filter podľa registrácie
- Diely: vyhľadávanie podľa názvu/sériového čísla, filter podľa auta

## Technológie

### Backend
- Laravel 12
- MySQL databáza
- Laravel Sanctum pre API
- Form Request validácia
- API Resources pre response formátovanie
- Eloquent ORM s relationships

### Frontend
- Vue.js 3 s Composition API
- TypeScript
- Vue Router
- Axios pre API komunikáciu
- Bootstrap 5 pre dizajn
- Vite build tool

## API Endpoints

### Autá
- `GET /api/cars` - zoznam áut
- `GET /api/cars/{id}` - detail auta
- `POST /api/cars` - vytvorenie auta
- `PUT /api/cars/{id}` - úprava auta
- `DELETE /api/cars/{id}` - zmazanie auta

### Diely
- `GET /api/parts` - zoznam dielov
- `GET /api/parts/{id}` - detail dielu
- `POST /api/parts` - vytvorenie dielu
- `PUT /api/parts/{id}` - úprava dielu
- `DELETE /api/parts/{id}` - zmazanie dielu

## Best Practices

- PSR-12 coding standards pre PHP
- TypeScript pre type safety vo Vue.js
- Vlastné Form Request triedy pre validáciu
- API Resources pre konzistentné response formáty
- Kompozícia komponentov vo Vue.js
- Debouncing pre search inputy
- Loading states a error handling
- CORS konfigurácia pre cross-origin requests
