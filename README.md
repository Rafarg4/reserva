# reserva

Sitio web de **La Reserva del Ybytyruzu** con panel de administración para editar todo el contenido.

Hecho con Laravel 13 (PHP 8.3) y MySQL. No necesita `npm run build`: los estilos y scripts están en `public/css` y `public/js`.

## Páginas

- `/` Inicio
- `/country-club` Reserva Country Club
- `/la-cumbre` La Cumbre Resort Hotel
- `/parque-acuatico` Parque Acuático
- `/galeria` Galería
- `/blog` Blog

## Panel de administración

Se entra en `/admin/login`.

| Rol | Puede hacer |
|---|---|
| Desarrollador | Todo: contenido, blog, mensajes, campos editables y usuarios |
| Administrador | Editar el sitio (contenido, edición directa en la página, blog), ver mensajes y suscriptores |

El botón **Editar página** abre el sitio en modo edición: se hace clic en un texto o imagen para cambiarlo y se guarda solo.

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configura la base de datos en .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

`--seed` crea los usuarios iniciales y carga los textos e imágenes del sitio:

- Desarrollador: `dev@reserva.test`
- Administrador: `admin@reserva.test`

La contraseña inicial de ambos es `password`. **Cámbiala después del primer ingreso** desde "Mi perfil".

## Tests

```bash
php artisan test
```
