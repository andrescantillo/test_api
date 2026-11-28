# Solati API

API REST para la gestión de compañías y empleados, con autenticación por token, roles y auditoría de actividad.

[![CI](https://github.com/andrescantillo/test_api/actions/workflows/ci.yml/badge.svg)](https://github.com/andrescantillo/test_api/actions/workflows/ci.yml)

## Características

* Autenticación con tokens de Laravel Sanctum (registro, login, logout y `me`). Los tokens expiran y el login revoca los anteriores.
* Autorización por roles con Policies: cualquier usuario autenticado consulta y crea; solo el creador o un administrador edita; solo un administrador elimina.
* Validación con Form Requests y respuestas JSON con una misma estructura: `status`, `message`, `data`, `pagination`, `errors` y `code`.
* Códigos HTTP correctos: `201` al crear, `401`, `403`, `404`, `409` al eliminar una compañía con empleados, `422` en validación y `429` al superar los intentos de login.
* Listados paginados (`per_page`, máximo 100), búsqueda de compañías (`search`) y filtro de empleados por compañía (`company_id`).
* Límite de 5 intentos por minuto en login y registro.
* Registro de actividad (`log_activities`) de cada operación y de cada error, sin exponer detalles internos al cliente.
* Pruebas de feature con PHPUnit, Docker con MySQL e integración continua con GitHub Actions.

## Instalación con Docker (recomendada)

```
cd solati_api
export APP_KEY="base64:$(openssl rand -base64 32)"
docker compose up -d --build
```

La API queda en `http://127.0.0.1:8000/api`. Al iniciar se ejecutan las migraciones y los seeders con datos de prueba.

Usuario administrador: `pruebas` / `password` (se cambia con `SEED_ADMIN_PASSWORD`).

## Instalación local

### Pre-requisitos

* PHP 8.1 o superior y [Composer](https://getcomposer.org/download/).
* MySQL 8.

### Pasos

 1. Instale las dependencias
    ```
    cd solati_api
    composer install
    ```
 2. Cree el archivo `.env` y configure la base de datos `solati_api`
    ```
    cp .env.example .env
    php artisan key:generate
    ```
 3. Ejecute las migraciones con los datos de prueba
    ```
    php artisan migrate --seed
    ```
 4. Inicie el servidor
    ```
    php artisan serve --port=8000
    ```
 5. Ejecute las pruebas (usan SQLite en memoria, no tocan su base de datos)
    ```
    php artisan test
    ```

## Endpoints

Todas las rutas, excepto registro y login, requieren el header `Authorization: Bearer {token}`.

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/api/auth/register` | Registro de usuario |
| POST | `/api/auth/login` | Inicio de sesión |
| POST | `/api/auth/logout` | Cierra la sesión actual |
| GET | `/api/auth/me` | Usuario autenticado |
| GET | `/api/companies?search=&per_page=` | Lista de compañías |
| POST | `/api/companies` | Crear compañía |
| GET | `/api/companies/{id}` | Ver compañía |
| PUT | `/api/companies/{id}` | Editar compañía (creador o admin) |
| DELETE | `/api/companies/{id}` | Eliminar compañía (admin) |
| GET | `/api/employees?company_id=&per_page=` | Lista de empleados |
| POST | `/api/employees` | Crear empleado |
| GET | `/api/employees/{id}` | Ver empleado |
| PUT | `/api/employees/{id}` | Editar empleado (creador o admin) |
| DELETE | `/api/employees/{id}` | Eliminar empleado (admin) |

La colección de Postman está en `documentations/solati_api.postman_collection.json`. El diagrama de la base de datos está en `documentations/solati_uml_database.pdf`.

## Construido con 🛠️

* PHP 8 y [Laravel 10](https://laravel.com/docs/10.x).
* Laravel Sanctum.
* MySQL 8.
* PHPUnit, Docker y GitHub Actions.

# Solati Frontend
## Descripción

Solati fronted esta desarrollado con las siguientes tecnologias:

* HTML5
* Bootstrap 5
* SweetAlert
* Datatable
* JavaScript Vanilla

Esta aplicación cuenta con:

* Inicio de session 
* Consumo EndPoints con Fectch
* Validacion de session
* Pagina DashBoard
* Lista de Compañías
* Lista de Empleados
* Responsive Design

## Instalación de solati_front

### Project setup

```
Copiar todo el contenido de la carpeta solati_front de su servidor apache (Laragon, XAMPP,WAMP etc...)
```

```
Escribir la URL del servidor local y el nombre de la carpeta, en mi caso http://localhost/solati_front
```
