<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Evento</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12px;
            margin: 20px;
            padding: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header img {
            width: 80px;
        }

        .header .title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        .header .form-id {
            font-size: 12px;
            text-align: right;
        }

        .section-title {
            background-color: #4a73c6;
            color: white;
            font-weight: bold;
            padding: 5px;
            margin-top: 15px;
            text-align: center;
        }

        .data-container {
            margin: 10px 0;
        }

        .row-inline {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .field {
            flex: 1;
            text-align: left;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
            font-size: 12px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #e0e0e0;
        }

        .signature {
            margin-top: 30px;
            text-align: center;
        }

        .signature div {
            display: inline-block;
            width: 30%;
            margin: 0 10px;
        }

        .additional-info {
            margin-top: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('vendor/adminlte/dist/img/MBOSblue.png') }}" alt="Logo">
        <div class="title">
            MISIÓN BOLIVIANA OCCIDENTAL SUR<br>
            FORMULARIO DE SOLICITUD PARA EVENTO
        </div>
        <div class="form-id">
            FORM-LE-{{ $evento->id }}
        </div>
    </div>

    <div class="section-title">DATOS IMPORTANTES DEL EVENTO</div>
    <div class="data-container">
        <div class="field"><strong>Nombre del Evento:</strong> {{ $evento->nombre }}</div>
        <div class="field"><strong>Descripción:</strong> {{ $evento->descripcion }}</div>
        <div class="row-inline">
            <div class="field"><strong>Ambiente:</strong> {{ $evento->ubicacion->nombre ?? 'N/A' }}</div>
            <div class="field"><strong>Tipo de Evento:</strong> {{ $evento->tipo->nombre ?? 'N/A' }}</div>
            <div class="field"><strong>Ministerio:</strong> {{ $evento->ministerio->nombre ?? 'N/A' }}</div>
        </div>
    </div>

    <div class="section-title">FECHA Y HORA DEL EVENTO</div>
    <div class="data-container">
        <div class="row-inline">
            <div class="field"><strong>Fecha de Inicio:</strong> {{ $evento->fechahora_ini }}</div>
            <div class="field"><strong>Fecha de Fin:</strong> {{ $evento->fechahora_fin }}</div>
        </div>
    </div>
 
    <div class="section-title">DATOS DEL SOLICITANTE</div>
    <div class="data-container">
        <div class="row-inline">
            <div class="field"><strong>Nombre:</strong> {{ $evento->cliente->nombre ?? '' }}</div>
            <div class="field"><strong>CI:</strong> {{ $evento->cliente->ci ?? '' }}</div>
            <div class="field"><strong>Celular:</strong> {{ $evento->cliente->celular ?? '' }}</div>
        </div>
    </div>

    <div class="section-title">DATOS ADICIONALES</div>
    <table class="table">
        <thead>
            <tr>
                <th>Estacionamiento</th>
                <th>Limpieza</th>
                <th>Baños</th>
                <th>Encargado de Limpieza</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $evento->parqueo ? 'Sí' : 'No' }}</td>
                <td>{{ $evento->limpieza ? 'Sí' : 'No' }}</td>
                <td>{{ $evento->banios ? 'Sí' : 'No' }}</td>
                <td>{{ $evento->encargado }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">DATOS DE LOS PRÉSTAMOS</div>
    <table class="table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Cantidad</th>
                <th>Fecha Devolución</th>
            </tr>
        </thead>
        <tbody>
            @php
                $agrupados = $evento->prestamos->groupBy('item.nombre')->map(function ($items) {
                    return [
                        'cantidad' => $items->sum('cantidad'),
                        'ultima_fecha' => $items->max('fechahora_devolucion'),
                    ];
                });
            @endphp

            @forelse ($agrupados as $item => $datos)
                <tr>
                    <td>{{ $item }}</td>
                    <td>{{ $datos['cantidad'] }}</td>
                    <td>{{ $datos['ultima_fecha'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No hay préstamos registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">DATOS FINANCIEROS</div>
    <div class="data-container">
        <div class="field"><strong>Banco:</strong> {{ $evento->cuenta->nombre ?? '' }}</div>
        <div class="field"><strong>Número de Cuenta:</strong> {{ $evento->cuenta->nrocuenta ?? '' }}</div>
        <div class="field"><strong>Precio:</strong> Bs. {{ number_format($evento->precio, 2, '.', ',') }}</div>
    </div>

    <div class="signature">
        <div>
            <p></p>
            <p>_________________________</p>
            <p>FIRMA VB ADMINISTRADOR</p>
        </div>
        <div>
            <p></p>
            <p>_________________________</p>
            <p>FIRMA SOLICITANTE</p>
        </div>
        <div>      
            <p></p>      
            <p>_________________________</p>
            <p>FIRMA ENCARGADO EVENTOS</p>
        </div>
    </div>

</body>
</html>
