# Agenda de Eventos · MBOS

Sistema web para **planificar y gestionar los eventos** de una institución religiosa con varios ministerios (Misión Boliviana Occidental Sur). Lo desarrollé con **Laravel 10**.

Permite organizar el calendario de eventos, controlar el inventario de equipos y los préstamos que se hacen para cada evento, gestionar los requerimientos de cada ministerio y ver estadísticas.

## Funcionalidades

- 📅 **Calendario de eventos** con FullCalendar: vista mensual, semanal y diaria.
- 🎪 **Eventos**: crear, editar y asignar a un ministerio, un tipo de evento y una ubicación. Exportación a **PDF**.
- 📦 **Inventario de equipos**, organizado por categorías e ítems.
- 🔁 **Préstamos y devoluciones** de equipos para cada evento o requerimiento.
- 📝 **Requerimientos** de los ministerios, con su propio PDF.
- 👥 **Clientes**, **cuentas bancarias**, **ministerios**, **tipos de evento** y **ubicaciones**.
- 📊 **Estadísticas y reportes** con gráficos de Chart.js, por ejemplo de eventos por ministerio.
- 🔐 **Usuarios con roles y permisos** (Spatie Laravel Permission) y autenticación con Jetstream.

## Tecnologías

| Área | Tecnología |
|---|---|
| Backend | PHP 8.1, Laravel 10, Eloquent ORM |
| Autenticación y permisos | Laravel Jetstream, Spatie Laravel Permission |
| Interfaz | Blade, Livewire 3, AdminLTE 3, Tailwind CSS |
| Calendario y gráficos | FullCalendar, Chart.js |
| PDF | DomPDF |
| Base de datos | MySQL |

## Cómo ejecutarlo

Requisitos: **PHP 8.1+**, **Composer**, **Node.js** y **MySQL**. Por ejemplo, con [Laragon](https://laragon.org/).

```bash
git clone https://github.com/rkpacasi24/proyecto_agenda.git
cd proyecto_agenda

composer install
npm install && npm run build

cp .env.example .env     # configura la conexión a MySQL
php artisan key:generate
php artisan migrate --seed
php artisan serve        # http://localhost:8000
```

**Usuario de prueba:** `admin@example.com` / `password`

> Los datos que se cargan con `--seed` son **ficticios**.

## Equipo

- **Romina Pacasi**: desarrollo principal (eventos, requerimientos, préstamos, estadísticas, roles y usuarios).
- **Luis Villegas**: préstamos y devoluciones en las vistas de eventos.
