# Documentación del Proyecto CRM Educativo

## 1. Introducción

Este proyecto es un CRM diseñado para gestionar prospectos interesados
en programas académicos. Permite administrar preregistros, prospectos,
carreras, facultades, historial de acciones, envío masivo de correos y
procesos administrativos internos.

## 2. Tecnologías Utilizadas

-   Laravel 10+
-   PHP 8+
-   MySQL
-   TailwindCSS
-   Blade Templates
-   SMTP / Mailtrap para pruebas de correo

## 3. Instalación

### Requisitos

-   PHP 8.3+
-   Composer
-   Laravel 12
-   MySQL

### Pasos

``` bash
git clone <repositorio>
composer install
cp .env.example .env
php artisan key:generate
```

Configurar las credenciales de base de datos y correo en `.env`.

Ejecutar migraciones:

``` bash
php artisan migrate --seed
```

## 4. Estructura del Proyecto

    app
     |- Http
     |  |- Controllers
     |- Mail
     |- Models
    database
     |- migrations
     |- sedders
    resources
     |- views
    routes
     |- api.php
     |- web.php
    storage
     |- app
     |  |- estudiantes.json
    .env

    Esta es la lista de los diferentes directorios y archivos usados
    en el proyecto, cada uno con su propia función y estructura.

## 5. Modelos y Relaciones

### Carrera

-   Perteneciente a una Facultad
-   Asociada a Prospectos y Preregistros

### Preregistro

-   Contiene datos iniciales del usuario
-   Genera un Prospecto tras confirmación por email

### Prospecto

-   Pertenece a Facultad
-   Pertenece a Carrera
-   Tiene muchos registros de Historial
-   Se genera desde un Preregistro

### Estudiantes

- Se llena por medio del consumo del API
- Si comparte dni con un preregistro, se asocia con una PK

### Historial

-   Guarda acciones realizadas por usuarios internos
-   Incluye información de cambios y quien lo realiza (user_id)

Ejemplo:

``` php
public function registrarHistorial($descripcion, $tipo)
{
    $this->historial()->create([
        'descripcion' => $descripcion,
        'tipo' => $tipo,
        'user_id' => auth()->id(),
    ]);
}
```

## 6. Controladores

### DashboardController

- index(): Cuanta registros y los segmenta

### PreregistroController

Maneja el flujo de preregistro → confirmación → creación de prospecto.

### ProspectoController

-   index(): listar
-   actualizarEstadoSeguimiento(): actualiza estado
-   show(): Info. específica
-   update(): actualizar
-   marcarPerdido(): eliminar (softdelete)

## 7. Rutas Principales

    /Dahsboard
    /interesados
    /prospectos
    /estudiantes
    /mass-email

## 8. Vistas Importantes

-   Formulario de prospectos
-   Listado filtrado
-   Dashboard administrativo
-   Historial de acciones
-   Envío masivo de correos

## 9. Flujos del Sistema

### Flujo de preregistro

1.  Usuario llena preregistro
2.  Se envía email con token
3.  Confirma
4.  Se crea Prospecto
5.  Se registra historial

### Flujo de Prospecto

1. Recibe información por correo
2. Decide su interes
3. Se inscribe, decide hacerlo después
    o ya no está interesado

### Flujo de Estudiante

1. Se recibe la información por un API
2. Se filtran los estudiantes (carrera, notas, nivel)
3. Se obtienen dirección de correos y se envían emails.

## 10. Base de Datos

Tablas: 
- prospectos\
- preregistros\
- facultades\
- carreras\
- historial_acciones\
- estudiantes
- egresados
- users

Incluye claves foráneas y relaciones bien definidas.

## 11. Endpoints API

/api/estudiantes

## 12. Cómo Contribuir

-   Sigue estándares de Laravel
-   Escribe commits claros
-   Mantén controladores limpios
-   Usa migraciones correctamente

## 13. Tareas Pendientes (To-Do)

-   Mejorar dashboard estadístico
-   Agregar filtros avanzados
-   Integrar API institucional real
-   Integrar base de datos online
-   Mejoras gráficas y páginas 404
-   Despliegue