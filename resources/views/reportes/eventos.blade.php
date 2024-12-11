@extends('adminlte::page')

@section('title', 'Reporte de Eventos')

@section('content_header')
    <div class="text-center">
        <h1 class="font-weight-bold text-danger ">REPORTE DE EVENTOS</h1>
    </div>
    <form method="GET" action="{{ route('reportes.eventos') }}">
        <label for="mes">Mes:</label>
        <select name="mes" id="mes">
            @for($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ $i == $mes ? 'selected' : '' }}>Mes {{ $i }}</option>
            @endfor
        </select>

        <label for="anio">Año:</label>
        <select name="anio" id="anio">
            @for($i = date('Y') - 5; $i <= date('Y'); $i++)
                <option value="{{ $i }}" {{ $i == $anio ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>

        <button type="submit" class="btn btn-primary">Filtrar</button>
    </form>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="card mt-4">
                <div class="card-body">
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table id="datatable" class="table table-bordered table-striped table-hover nowrap" width="100%">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Nombre del Evento</th>
                                    <th>Cliente</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Finalización</th>
                                    <th>Precio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eventos as $evento)
                                    <tr>
                                        <td>{{ $evento->nombre }}</td>
                                        <td>{{ $evento->cliente->nombre }}</td>
                                        <td>{{ $evento->fechahora_ini}}</td>
                                        <td>{{ $evento->fechahora_fin }}</td>
                                        <td>Bs. {{ number_format($evento->precio, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('reportes.eventos.pdf', ['mes' => $mes, 'anio' => $anio]) }}" target="_blank" class="btn btn-secondary mt-3">
                        Generar PDF
                    </a>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
    @include('reportes.partials.css')
@stop

@section('js')
    @include('reportes.partials.scripts-reportes')
@stop
