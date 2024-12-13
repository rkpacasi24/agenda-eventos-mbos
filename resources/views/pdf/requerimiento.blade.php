<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Requerimiento</title>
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
            margin-bottom: 20px;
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

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .section-title {
            background-color: #658ee0;
            color: white;
            font-weight: bold;
            padding: 5px;
            margin-top: 15px;
            text-align: center;
        }

        .field {
            margin: 5px 0;
        }

        .field strong {
            display: inline-block;
            width: 180px;
        }

        .data-container {
            margin: 10px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .field {
            margin: 5px 0; 
            padding: 5px 10px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            background-color: #fff; 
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
        .row-inline {
            display: flex;
            justify-content: space-between;
            gap: 15px;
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
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('vendor/adminlte/dist/img/MBOSblue.png') }}" alt="Logo">
        <div class="title">
            MISIÓN BOLIVIANA OCCIDENTAL SUR<br>
            FORMULARIO DE REQUERIMIENTO
        </div>
        <div class="form-id">
            FORM-RQ-{{ $requerimiento->id }}
        </div>
    </div>

    <!-- Datos Generales -->
    <div class="section-title">DATOS GENERALES DEL REQUERIMIENTO</div>
    <div class="data-container">
        <div class="row-inline">
            <div class="field"><strong>Solicitante:</strong> {{ $requerimiento->cliente->nombre ?? 'N/A' }}</div>
            <div class="field"><strong>CI:</strong> {{ $requerimiento->cliente->ci ?? 'N/A' }}</div>
            <div class="field"><strong>Celular/Telefono:</strong> {{ $requerimiento->cliente->celular ?? 'N/A' }}</div>
            <div class="field"><strong>Registrado por:</strong> {{ $requerimiento->user->name ?? 'N/A' }}</div>
        </div>
        <div class="field"><strong>Descripción:</strong> {{ $requerimiento->descripcion }}</div>
    </div>

    <!-- Detalle de Items -->
    <div class="section-title">DETALLE DE ITEMS</div>
    <table class="table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Cantidad</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @php
                $agrupados = $requerimiento->prestamos->groupBy('item.nombre')->map(function ($items) {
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

    <!-- Firmas -->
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
            <p>FIRMA RESPONSABLE</p>
        </div>
    </div>
</body>
</html>
