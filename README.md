# Primer Parcial - API REST de Computadoras y Categorias

Proyecto desarrollado en Laravel para la gestion de inventario tecnologico, implementando operaciones CRUD para computadoras y categorias, relaciones Eloquent, validaciones con Form Requests, seeders y factories.

## Tecnologias Utilizadas

- Laravel 11
- PHP 8.x
- MySQL
- Eloquent ORM
- Form Requests de Laravel
- Reglas de validacion de Laravel (required, unique, exists, boolean, integer, min, max)

## Instrucciones de Instalacion

1. Clonar el repositorio.

```bash
git clone https://github.com/andres930500/Taller_Laravel2.git
cd Taller_Laravel2
```

2. Instalar dependencias.

```bash
composer install
```

3. Configurar el archivo .env.

```bash
cp .env.example .env
php artisan key:generate
```

4. Ejecutar el comando maestro para crear estructura y datos iniciales.

```bash
php artisan migrate:fresh --seed
```

## Estructura del Proyecto (Puntos Clave)

- Se implementa una relacion 1 a N entre categorias y computadoras:
    - Una categoria tiene muchas computadoras.
    - Una computadora pertenece a una categoria.
- Se usan Form Requests independientes para categorias:
    - CreateCategoryRequest para creacion.
    - UpdateCategoryRequest para edicion.
- En computadoras se usa Eager Loading para exponer la categoria relacionada en respuestas de consulta (show e index).

## Endpoints de la API

| Metodo | Endpoint                              | Descripcion                                                                       |
| ------ | ------------------------------------- | --------------------------------------------------------------------------------- |
| GET    | /api/computers                        | Listar computadoras                                                               |
| GET    | /api/categories                       | Listar categorias                                                                 |
| GET    | /api/categories/active-with-computers | Metodo adicional solicitado: categorias activas con sus computadoras relacionadas |

## Decisiones Tecnicas

En la migracion que agrega category_id y barcode a la tabla computers, ambos campos se dejaron nullable temporalmente para mantener compatibilidad con datos existentes en la base de datos sin usar valores por defecto, cumpliendo el requerimiento del punto 4.1.2 sobre no definir default para barcode.

Esta decision permite migrar sin romper registros previos y mantener integridad referencial durante la evolucion del esquema.

## Ejemplos de Respuesta y Peticion

### Ejemplo de creacion de computadora (POST)

Endpoint: POST /api/computers

```json
{
    "category_id": 1,
    "computer_brand": "Dell",
    "computer_model": "XPS 15",
    "barcode": "7701234567890",
    "computer_price": 5499.99,
    "computer_ram_size": 16,
    "computer_is_laptop": true
}
```

### Ejemplo de respuesta del show de computadora (Eager Loading)

Endpoint: GET /api/computers/1

```json
{
    "success": true,
    "data": {
        "id_computer": 1,
        "category_id": 1,
        "computer_brand": "Dell",
        "computer_model": "XPS 15",
        "barcode": "7701234567890",
        "computer_price": 5499.99,
        "computer_ram_size": 16,
        "computer_is_laptop": true,
        "created_at": "2026-04-16T10:20:30.000000Z",
        "updated_at": "2026-04-16T10:20:30.000000Z",
        "category": {
            "id": 1,
            "name": "Laptops",
            "description": "Portable computers for work and study.",
            "status": true,
            "display_order": 5,
            "created_at": "2026-04-16T10:00:00.000000Z",
            "updated_at": "2026-04-16T10:00:00.000000Z"
        }
    },
    "message": "Computer fetched successfully with category relation."
}
```

### Ejemplo de respuesta del metodo adicional

Endpoint: GET /api/categories/active-with-computers

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Laptops",
            "description": "Portable computers for work and study.",
            "status": true,
            "display_order": 5,
            "created_at": "2026-04-16T10:00:00.000000Z",
            "updated_at": "2026-04-16T10:00:00.000000Z",
            "computers": [
                {
                    "id_computer": 1,
                    "category_id": 1,
                    "computer_brand": "Dell",
                    "computer_model": "XPS 15",
                    "barcode": "7701234567890",
                    "computer_price": 5499.99,
                    "computer_ram_size": 16,
                    "computer_is_laptop": true,
                    "created_at": "2026-04-16T10:20:30.000000Z",
                    "updated_at": "2026-04-16T10:20:30.000000Z"
                },
                {
                    "id_computer": 2,
                    "category_id": 1,
                    "computer_brand": "Lenovo",
                    "computer_model": "ThinkPad T14",
                    "barcode": "7701234567891",
                    "computer_price": 4299.5,
                    "computer_ram_size": 32,
                    "computer_is_laptop": true,
                    "created_at": "2026-04-16T10:22:10.000000Z",
                    "updated_at": "2026-04-16T10:22:10.000000Z"
                }
            ]
        }
    ],
    "message": "Active categories with computers fetched successfully."
}
```
