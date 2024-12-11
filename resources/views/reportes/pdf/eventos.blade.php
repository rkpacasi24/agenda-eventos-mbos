<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Eventos</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12px;
            margin: 20px;
            padding: 0;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }
        .header img {
            width: 80px;
            margin-right: 15px;
        }
        .header .title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }
        .table-container {
            margin-top: 20px;
        }
        .section-title {
            background-color: #4a73c6;
            color: white;
            text-align: center;
            padding: 5px 10px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
        }
    </style>
</head>

                <body>
                    <div class="header">
                        <img src="{{ public_path('vendor/adminlte/dist/img/MBOSblue.png') }}" alt="Logo">
                        <div class="title">
                            MISIÓN BOLIVIANA OCCIDENTAL SUR<br>
                            REPORTE DE EVENTOS<br>
                            <span style="font-size: 14px;">Mes: {{ $mesNombre }} - Año: {{ $anio }}</span>
                        </div>
                    </div>
                
                    <div class="table-container">
                        <div class="section-title">Datos Importantes</div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Cliente</th>
                                    <th>Fecha de inicio</th>
                                    <th>Fecha de finalización</th>
                                    <th>Precio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eventos as $evento)
                                    <tr>
                                        <td>{{ $evento->nombre }}</td>
                                        <td>{{ $evento->cliente->nombre }}</td>
                                        <td>{{ $evento->fechahora_ini }}</td>
                                        <td>{{ $evento->fechahora_fin }}</td>
                                        <td>Bs. {{ number_format($evento->precio, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" style="text-align: right; font-weight: bold;">Total:</td>
                                    <td style="font-weight: bold;">Bs. {{ number_format($eventos->sum('precio'), 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="footer">
                        Generado automáticamente por el sistema - {{ now()->format('d/m/Y H:i') }}
                    </div>
                </body>
                </html>
                
