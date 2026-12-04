# Examen Música API

API REST de una aplicación de música (canciones y cantantes) hecha con Laravel y protegida con JWT.

## Requisitos

- PHP 8.3 o superior
- Composer

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

La base de datos es SQLite. Si al migrar pregunta si quieres crear el archivo `database/database.sqlite`, responde que sí.
