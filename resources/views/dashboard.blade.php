@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1></h1>
@stop

@section('content')
    <p> </p>
    <div class="container">
        <div id="calendar"></div>
    </div>
@stop

@section('css')
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core/main.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid/main.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid/main.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css" rel="stylesheet">

<style>
    #calendar {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }
    
    /* Cambiar el color de los días del calendario */
    .fc-daygrid-day-number {
            color: #4a4a4a; /* Plomo oscuro */
        }

    /* Personalización de los eventos */
    .fc-event {
        background-color: #618fcf; /* Color de fondo del evento */
        border: 1px solid #03121d; /* Borde del evento */
        color: white;             /* Color del texto */
        font-weight: bold;        /* Texto en negrita */
        border-radius: 4px;       /* Bordes redondeados */
        padding: 2px;             /* Espaciado interno */
    }

    /* Opcional: personalizar el encabezado del calendario */
    .fc-toolbar {
        background-color: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px;
    }
</style>
@stop

@section('js')
    <!-- Script de FullCalendar -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');

            if (!calendarEl) {
                console.error('El contenedor #calendar no existe en el DOM.');
                return;
            }

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today', 
                    center: 'title',         
                    right: 'dayGridMonth,timeGridWeek,timeGridDay' 
                },
                locale: 'es', 
                events: '/events', 
                dateClick: function(info) {
                // Redirigir al formulario de registro con la fecha seleccionada
                window.location.href = `/eventos/create?date=${info.dateStr}`;
            }
            });

            calendar.render();
        });
    </script>
@stop
