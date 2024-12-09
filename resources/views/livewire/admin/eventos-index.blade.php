<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Eventos')</title>
    <link rel="stylesheet" href="{{ asset('css/table-styles.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">
</head>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="card mt-4">
                <div class="card-body">
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table id="datatable" class="table table-bordered table-striped table-hover nowrap"
                               width="100%">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-center">ACCIONES</th>
                                <th class="text-center">NOMBRE</th>
                                <th class="text-center">CLIENTE</th>
                                <th class="text-center">INICIO</th>
                                <th class="text-center">FIN</th>
                                <th class="text-center">CONCLUSION</th>
                                <th class="text-center">PRECIO Bs</th>
                                <th class="text-center">ESTADO</th>
                                <th class="text-center">ATENDIDO POR</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($eventos as $evento)
                                @php
                                    $user = $evento->user_id;
                                @endphp
                                <tr>
                                    <!--BOTONES-->
                                    <td class="text-center">
                                        <!-- Botón Editar -->
                                        <a href="{{ route('evento.edit', $evento) }}"
                                           class="btn btn-success btn-sm"
                                           title="Editar">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <!-- Botón Ver-->
                                        <a href="{{ route('eventos.pdf', $evento->id) }}" target="_blank"
                                           class="btn btn-warning btn-sm"
                                           class="btn btn-danger btn-sm"
                                           title="Ver">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                    <td class="text-center">{{ $evento->nombre }}</td>
                                    <td class="text-center">{{ $evento->cliente->nombre }}</td>
                                    <td class="text-center">{{ date('Y-m-d H:i', strtotime($evento->fechahora_ini)) }}</td>
                                    <td class="text-center">{{ date('Y-m-d H:i', strtotime($evento->fechahora_fin)) }}</td>
                                    @if (!is_null($evento->fechahora_devolucion))
                                        <td class="text-center">{{ date('Y-m-d H:i', strtotime($evento->fechahora_devolucion)) }}</td>
                                    @else
                                        <td class="text-center">-</td>
                                    @endif

                                    <td class="text-right">{{ number_format($evento->precio, 2, ',', ' ') }}</td>
                                    <td class="text-left">
                                        @switch($evento->estado)
                                            @case('CONFIRMADO')
                                                <span class="badge badge-info">{{ $evento->estado }}</span>
                                                @break
                                            @case('POR CONFIRMAR')
                                                <span class="badge badge-dark">{{ $evento->estado }}</span>
                                                @break
                                            @case('REALIZADO')
                                                <span class="badge badge-success">{{ $evento->estado }}</span>
                                                @break
                                            @case('REALIZADO CON OBS')
                                                <span class="badge badge-warning">{{ $evento->estado }}</span>
                                                @break
                                            @case('ANULADO')
                                                <span class="badge badge-secondary">{{ $evento->estado }}</span>
                                                @break
                                            @default
                                                <span class="">{{ $evento->estado }}</span>
                                        @endswitch
                                    </td>
                                    <td class="text-center">{{ $evento->user->name }}</td>

                                    {{-- <td class="text-center">
                                        <a class="btn btn-success" href="{{ route('admin.eventos.edit', $evento) }}" title="Editar">
                                            <i class="fa fa-pen" aria-hidden="true">&nbsp;Editar</i>
                                        </a>
                                        <a class="btn btn-primary" href="{{ route('admin.videos.index', $evento) }}" title="Asignar Video">
                                            <i class="fas fa-sign-in-alt" aria-hidden="true">&nbsp;Videos</i>
                                        </a>

                                    </td> --}}
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
                    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
                    <script src="{{ asset('js/datatable.js') }}">

                        </div>
                        </div>
                        </div>
                        </div>
                        </div>

