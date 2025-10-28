# Proyecto Parcial - Sistema de Gestión de Empleados

Sistema CRUD de empleados desarrollado con Laravel (Backend).

## 📋 Descripción del Proyecto

Aplicación web para gestionar información de empleados que incluye:
- API REST con Laravel
- Base de datos MySQL
- Operaciones CRUD (Listar y Crear empleados)
- Validaciones de datos
- Seeders con datos de prueba

## 🛠️ Tecnologías Utilizadas

### Backend
- Laravel 10.x
- MySQL
- Laravel Sanctum (preparado para autenticación)
- PHP 8.1+

## 📦 Estructura de la Base de Datos

### Tabla: empleados
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | PK, AI | Identificador único |
| nombre | string | Nombre del empleado (requerido) |
| apellido | string | Apellido del empleado (requerido) |
| correo | string | Email único (requerido) |
| salario | decimal(10,2) | Salario del empleado (requerido) |
| timestamps | timestamps | Fechas de creación y actualización |

## 🚀 Instalación y Configuración

### Backend (Laravel)

1. **Clonar el repositorio**
```bash
git clone git@github.com:Fernixp/parcial-be.git
cd proyecto-parcial
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar variables de entorno**
```bash
cp .env.example .env
```

Editar el archivo `.env` con la configuración de tu base de datos:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=parcial_be
DB_USERNAME=root
DB_PASSWORD=
```

4. **Generar key de la aplicación**
```bash
php artisan key:generate
```

5. **Ejecutar migraciones y seeders**
```bash
php artisan migrate --seed
```

Esto creará la tabla `empleados` y poblará con 3 empleados de prueba.

6. **Iniciar servidor de desarrollo**
```bash
php artisan serve
```

El backend estará disponible en: `http://localhost:8000`


## 👨‍💻 Autor

Desarrollado por [Fernixp](https://github.com/Fernixp) con ❤️ usando Laravel 12

## 📄 Licencia

Este proyecto fue desarrollado como parte de un examen parcial.
