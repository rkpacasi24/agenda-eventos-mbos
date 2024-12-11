@extends('adminlte::page')

@section('title', 'Estadísticas')

@section('content_header')
    <h1></h1>
@stop

@section('content')
<div class="container-fluid d-flex justify-content-center">
    <!-- Tarjetas con estadísticas -->
    <div class="row w-100 justify-content-center">
        <!-- Tarjeta Verde: Ingresos Económicos -->
        <div class="col-lg-3 col-6">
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
        <div class="col-lg-3 col-6">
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
        <!-- Tarjeta Roja: Requerimientos -->
        <div class="col-lg-3 col-6">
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
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $itemsMasUsados }}</h3>
                    <p>Préstamos</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
                <a href="{{ route('reportes.items-mas-usados')}}" class="small-box-footer">
                    Items más usados<i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">

    <div class="col-md-6">
        <canvas id="graficoIngresos"></canvas>
    </div>
    <div class="col-md-6">
        <canvas id="graficoItems"></canvas>
    </div>
</div>
<div class="row mt-4">
    <div class="col-md-6">
        <canvas id="graficoAmbientes"></canvas>
    </div>
    <div class="col-md-6">
        <canvas id="graficoMinisterios"></canvas>
    </div>
</div>

@stop
@include('estadistica.scripts')
@section('css')
@stop

@section('js')
@stop
