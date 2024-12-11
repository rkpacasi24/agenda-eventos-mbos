@extends('adminlte::page')

@section('title', 'Estadísticas')

@section('content_header')
    <h1></h1>
@stop

@section('content')
<div class="container-fluid">
    <!-- Tarjetas con estadísticas -->
    <div class="row">
        <!-- Primera columna: 2 tarjetas y el gráfico -->
        <div class="col-lg-6">
            <div class="row">
                <!-- Tarjeta Verde: Ingresos Económicos -->
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>${{ number_format($ingresosTotales, 2) }}</h3>
                            <p>Ingresos Económicos</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            Más información <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <!-- Tarjeta Azul: Eventos -->
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $totalEventos }}</h3>
                            <p>Total de Eventos</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <a href="{{ route('reportes.eventos') }}" class="small-box-footer">
                            Más información <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Gráfico debajo de las dos tarjetas -->
            <div class="row mt-4">
                <div class="col-12">
                    <h5 class="text-center">Ministerios con más eventos</h5>
                    <div class="d-flex justify-content-center">
                        <canvas id="eventosPorMinisterioChart" style="max-width: 400px; height: 300px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Segunda columna: otras dos tarjetas -->
        <div class="col-lg-6">
            <div class="row">
                <!-- Tarjeta Roja: Requerimientos -->
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $totalRequerimientos }}</h3>
                            <p>Requerimientos Registrados</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <a href="{{ route('reportes.requerimientos') }}" class="small-box-footer">
                            Más información <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <!-- Tarjeta Azul Oscuro: Ítems Más Usados -->
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{ $itemsMasUsados }}</h3>
                            <p>Préstamos</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <a href="{{ route('reportes.items-mas-usados') }}" class="small-box-footer">
                            Items más usados <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts para Chart.js -->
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
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            size: 10 // Tamaño de texto en la leyenda
                        }
                    }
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
</script>
@stop

@section('css')
<style>
    .small-box {
        margin-bottom: 20px;
    }
</style>
@stop
