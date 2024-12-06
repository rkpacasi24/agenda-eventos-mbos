@extends('adminlte::page')

@section('title', 'Estadísticas')

@section('content')
<div class="container">
    <h1>Estadísticas de Ministerios y Eventos</h1>

    <!-- Filtros -->
    <form method="GET" action="{{ route('estadisticas.index') }}" class="mb-4">
        <div class="row">
            <!-- Filtro Año -->
            <div class="col-md-4">
                <label for="anio">Año:</label>
                <select name="anio" id="anio" class="form-control">
                    @php
                        $currentYear = date('Y');
                    @endphp
                    @for($year = $currentYear; $year >= $currentYear - 10; $year--)
                        <option value="{{ $year }}" {{ $anio == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endfor
                </select>
            </div>
    
            <!-- Filtro Mes -->
            <div class="col-md-4">
                <label for="mes">Mes:</label>
                <select name="mes" id="mes" class="form-control">
                    <option value="all" {{ $mes == 'all' ? 'selected' : '' }}>Todos los meses</option>
                    <option value="1" {{ $mes == 1 ? 'selected' : '' }}>Enero</option>
                    <option value="2" {{ $mes == 2 ? 'selected' : '' }}>Febrero</option>
                    <option value="3" {{ $mes == 3 ? 'selected' : '' }}>Marzo</option>
                    <option value="4" {{ $mes == 4 ? 'selected' : '' }}>Abril</option>
                    <option value="5" {{ $mes == 5 ? 'selected' : '' }}>Mayo</option>
                    <option value="6" {{ $mes == 6 ? 'selected' : '' }}>Junio</option>
                    <option value="7" {{ $mes == 7 ? 'selected' : '' }}>Julio</option>
                    <option value="8" {{ $mes == 8 ? 'selected' : '' }}>Agosto</option>
                    <option value="9" {{ $mes == 9 ? 'selected' : '' }}>Septiembre</option>
                    <option value="10" {{ $mes == 10 ? 'selected' : '' }}>Octubre</option>
                    <option value="11" {{ $mes == 11 ? 'selected' : '' }}>Noviembre</option>
                    <option value="12" {{ $mes == 12 ? 'selected' : '' }}>Diciembre</option>
                </select>
            </div>
    
            <!-- Botón Filtrar -->
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-secondary btn-sm w-100">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
            </div>
        </div>
    </form>

    <hr>

    <div class="row">
        <!-- Gráfico -->
        <div style="width: 300px; height: 300px; margin: auto;">
            <canvas id="eventosPorMinisterioChart" width="200" height="200"></canvas>
        </div>

        <!-- Datos del ministerio -->
        <!-- Tabla -->
        <div class="col-md-6">
            <h3>Ministerios con Eventos en el Período Seleccionado</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ministerio</th>
                        <th>Cantidad de Eventos</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ministeriosPorEventos as $ministerio)
                        <tr>
                            <td>{{ $ministerio->nombre }}</td>
                            <td>{{ $ministerio->eventos_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Datos para el gráfico en rosquilla
    const ministeriosPorEventos = @json($ministeriosPorEventos);
    const ministerios = ministeriosPorEventos.map(item => item.nombre); // Nombres de ministerios
    const eventos = ministeriosPorEventos.map(item => item.eventos_count); // Cantidad de eventos

    // Generar colores dinámicos
    const backgroundColors = [];
    for (let i = 0; i < ministerios.length; i++) {
        const r = Math.floor(Math.random() * 256);
        const g = Math.floor(Math.random() * 256);
        const b = Math.floor(Math.random() * 256);
        backgroundColors.push(`rgba(${r}, ${g}, ${b}, 0.6)`);
    }

    // Renderizar gráfico de rosquilla
    const ctx = document.getElementById('eventosPorMinisterioChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut', // Tipo rosquilla
        data: {
            labels: ministerios,
            datasets: [{
                data: eventos,
                backgroundColor: backgroundColors,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            return `${label}: ${value} evento(s)`;
                        }
                    }
                }
            }
        }
    });

    // Asignar colores generados a la variable `colors` para la tabla
    window.colors = backgroundColors;
</script>
@stop