# CMS API

Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Base de datos

Configurar `.env` (SQLite o MySQL)

```bash
php artisan migrate
```

Ejecutar

```bash
php artisan serve
```

---

Autenticación

Login

POST /api/login

Body:

```json
{
  "email": "test@example.com",
  "password": "password"
}
```

Usar el token en headers:

```
Authorization: Bearer {token}
```

---

Endpoints

Users

* GET /api/users
* POST /api/users
* PUT /api/users/{id}
* DELETE /api/users/{id}

Articles

* GET /api/articles
* POST /api/articles
* PUT /api/articles/{id}
* DELETE /api/articles/{id}

Categories

* GET /api/categories
* POST /api/categories
* PUT /api/categories/{id}
* DELETE /api/categories/{id}

---

Reglas de negocio

* El slug de artículos se genera automáticamente y es único
* Un artículo puede tener múltiples categorías
* No se pueden eliminar categorías con artículos asociados
* Solo usuarios activos pueden crear o editar artículos