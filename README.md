# OFF-Side API

API REST en **Laravel 12** para gestionar una plataforma deportiva: deportes, instalaciones, sesiones, actividades y usuarios, con autenticación por token mediante **Laravel Sanctum**.

![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)

## Recursos

| Recurso | Endpoints |
|---|---|
| Usuarios | `POST /api/usuarios` (registro), `POST /api/login`, `POST /api/logout`, `GET /api/profile`, recuperación de contraseña |
| Deportes | `GET/POST /api/deportes`, `GET/PATCH/DELETE /api/deportes/{id}` |
| Instalaciones | `GET/POST /api/instalaciones`, `GET/PATCH/DELETE /api/instalaciones/{id}` |
| Sesiones | CRUD + `GET /api/sesiones/filtrar/{nombre}` |
| Actividades | CRUD + `GET /api/actividades/sesion/{id}` y `/usuario/{id}` |

La documentación completa (cuerpos de petición y respuestas) está en el archivo `Documentación Api Rest OFF-Side.docx.md` de la raíz del repositorio.

## Ejecutarlo en local

Requisitos: PHP 8.2+, Composer y MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
# configura DB_DATABASE, DB_USERNAME y DB_PASSWORD en .env
php artisan migrate
php artisan serve
```

La API queda en `http://localhost:8000/api`.

## Autor

**Javier Saugar** · [LinkedIn](https://www.linkedin.com/in/javiersaugar12/) · [GitHub](https://github.com/javiSaugar)
