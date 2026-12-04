# Gestor Nike

Aplicación web en **Laravel 12** para gestionar un catálogo de productos Nike (tenis, camisas, buzos, pantalones y accesorios). Incluye autenticación, roles, CRUD de productos, búsqueda/filtros, paginación y administración de usuarios.

## Stack

- PHP 8.2 + Laravel 12
- Breeze (Blade) + Tailwind CSS
- MySQL/MariaDB
- Vite

## Módulos

- **Productos**: CRUD con validación, SKU único, categoría, talla, precio y stock.
- **Usuarios (admin)**: gestión de cuentas y roles `admin`, `vendedor`, `cliente`.
- **Perfil**: actualización de datos y contraseña (Breeze).

## Roles y permisos

| Rol | Productos | Usuarios |
|---|---|---|
| `admin` | ver, crear, editar, eliminar | gestionar |
| `vendedor` | ver, crear, editar | sin acceso |
| `cliente` | ver | sin acceso |

## Inicio rápido

```bash
composer install
cp .env.example .env
php artisan key:generate
# configura DB_* y ADMIN_* en .env
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Usuarios sembrados (si usas el `.env.example`): `admin@nike.test` / `password`, `vendedor@nike.test` / `password`, `cliente@nike.test` / `password`.
