# 🖥️ API RESTful de Computadores con Laravel

Este proyecto consiste en el desarrollo de una API RESTful utilizando Laravel para la gestión de computadores, como parte de un taller académico de desarrollo backend.

La API permite realizar operaciones CRUD (Crear, Leer, Actualizar y Eliminar) sobre la entidad **computers**, implementando buenas prácticas como validaciones, arquitectura MVC y uso de Eloquent ORM.

---

## 🚀 Tecnologías utilizadas

- PHP 8+
- Laravel
- MySQL / PostgreSQL
- Composer

---

## 📂 Estructura del proyecto

El proyecto sigue el patrón **MVC (Modelo - Vista - Controlador)**:

- `app/Models` → Modelos Eloquent
- `app/Http/Controllers` → Controladores API
- `app/Http/Requests` → Validaciones (Form Request)
- `database/migrations` → Estructura de base de datos
- `routes/api.php` → Definición de rutas API

---

## 🧩 Funcionalidades implementadas

- ✔ Migración de la tabla `computers`
- ✔ Modelo Eloquent con asignación masiva (`$fillable`)
- ✔ Controlador tipo API Resource (CRUD completo)
- ✔ Validaciones mediante Form Request
- ✔ Respuestas en formato JSON

---

## 📊 Endpoints de la API

| Método | Endpoint            | Descripción              |
| ------ | ------------------- | ------------------------ |
| GET    | /api/computers      | Listar computadores      |
| POST   | /api/computers      | Crear un computador      |
| GET    | /api/computers/{id} | Obtener un computador    |
| PUT    | /api/computers/{id} | Actualizar un computador |
| DELETE | /api/computers/{id} | Eliminar un computador   |

---

## ⚙️ Instalación y ejecución

### 1. Clonar el repositorio

```bash
git clone https://github.com/andres930500/Taller_Laravel2.git
cd Taller_Laravel2
```

---

### 2. Instalar dependencias

```bash
composer install
```

---

### 3. Configurar variables de entorno

Copiar el archivo `.env`:

```bash
cp .env.example .env
```

Configurar la base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taller_dos
DB_USERNAME=root
DB_PASSWORD=
```

---

### 4. Generar clave de aplicación

```bash
php artisan key:generate
```

---

### 5. Ejecutar migraciones

```bash
php artisan migrate
```

---

### 6. Levantar servidor

```bash
php artisan serve
```

---

## 🧪 Pruebas de la API

Se recomienda usar herramientas como:

- Postman
- Thunder Client (VS Code)

Base URL:

```bash
http://127.0.0.1:8000/api/computers
```

---

## 🎯 Objetivo del proyecto

Aplicar los conocimientos adquiridos en el uso de Laravel para la construcción de APIs RESTful, incluyendo:

- Migraciones
- Modelos Eloquent
- Controladores API
- Validaciones
- Organización del código

---

## 👨‍💻 Autor

**Andres Gonzalez Lopez**
