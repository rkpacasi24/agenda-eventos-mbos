<div class="container-fluid">
    <div class="row">
        <link rel="stylesheet" href="{{ asset('css/table-styles.css') }}"> 
        <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css"> 
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css"> 
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="card mt-4">
                <div class="card-body">
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table id="datatable" class="table table-bordered table-striped table-hover nowrap" width="100%">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center">ACCIONES</th>
                                    <th class="text-center">CLIENTE</th>
                                    <th class="text-center">INICIO</th>
                                    <th class="text-center">FIN</th>
                                    <th class="text-center">DEVOLUCIÓN</th>
                                    <th class="text-center">PRECIO</th>
                                    <th class="text-center">ESTADO</th>
                                    <th class="text-center">ATENDIDO POR</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($requerimientos as $requerimiento)
                                    <tr>
                                        <td class="text-center">
                                            <!-- Botón Editar -->
                                            <a href="{{ route('requerimientos.edit', $requerimiento->id) }}" 
                                               class="btn btn-success btn-sm" 
                                               title="Editar">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <!-- Botón Ver PDF -->
                                            <a href="{{ route('requerimientos.pdf', $requerimiento->id) }}" 
                                               target="_blank" 
                                               class="btn btn-warning btn-sm" 
                                               title="Ver PDF">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <!-- Botón Devolución -->
                                            <a href="#"
                                               class="btn btn-primary btn-sm" 
                                               title="Devolver">
                                                <i class="fa fa-undo"></i>
                                            </a>
                                        </td>
                                        <td class="text-center">{{ $requerimiento->cliente->nombre ?? 'Sin cliente' }}</td>
                                        <td class="text-center">{{ date('Y-m-d H:i', strtotime($requerimiento->fechahora_ini)) }}</td>
                                        <td class="text-center">{{ date('Y-m-d H:i', strtotime($requerimiento->fechahora_fin)) }}</td>
                                        <td class="text-center">
                                            @if (!is_null($requerimiento->fechahora_devolucion))
                                                {{ date('Y-m-d H:i', strtotime($requerimiento->fechahora_devolucion)) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-right">{{ number_format($requerimiento->precio, 2, ',', ' ') }}</td>
                                        <td class="text-left">
                                            @switch($requerimiento->estado)
                                                @case('CONFIRMADO')
                                                    <span class="badge badge-info">{{ $requerimiento->estado }}</span>
                                                    @break
                                                @case('POR CONFIRMAR')
                                                    <span class="badge badge-dark">{{ $requerimiento->estado }}</span>
                                                    @break
                                                @case('REALIZADO')
                                                    <span class="badge badge-success">{{ $requerimiento->estado }}</span>
                                                    @break
                                                @case('REALIZADO CON OBS')
                                                    <span class="badge badge-warning">{{ $requerimiento->estado }}</span>
                                                    @break
                                                @case('ANULADO')
                                                    <span class="badge badge-secondary">{{ $requerimiento->estado }}</span>
                                                    @break
                                                @default
                                                    <span class="">{{ $requerimiento->estado }}</span>
                                            @endswitch
                                        </td>
                                        <td class="text-center">{{ $requerimiento->user->name ?? 'Sin responsable' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> 
                        <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script> 
                        <script src="{{ asset('js/datatable.js') }}"></script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
