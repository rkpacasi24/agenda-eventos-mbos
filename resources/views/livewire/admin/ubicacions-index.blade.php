<head> 
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>@yield('title', 'Ambientes')</title> 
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
                        <table id="datatable" class="table table-bordered table-striped table-hover nowrap" width="100%">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center">ID</th>
                                    <th class="text-center">AMBIENTE</th>
                                    <th class="text-center">UBICACION</th>
                                    <th class="text-center">ACCIÓN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ubicacions as $ubicacion)
                                    <tr>
                                        <td class="text-center">{{ $ubicacion->id }}</td>
                                        <td class="text-center">{{ $ubicacion->nombre }}</td>
                                        <td class="text-center">{{ $ubicacion->direccion }}</td>
                                        <td class="text-center">
                                            <!-- Botón para Editar -->
                                            <a class="btn btn-success btn-sm" href="{{ route('adicionales.ubicacions.edit', $ubicacion) }}" title="Editar">
                                                <i class="fa fa-pen" aria-hidden="true"></i> Editar
                                            </a>
                                            <form action="{{ route('adicionales.ubicacions.destroy', $ubicacion) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta Ubicación?')" title="Eliminar">
                                                    <i class="fa fa-trash" aria-hidden="true"></i> Eliminar
                                                </button>
                                            </form>
                                            
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> 
                    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script> 
                    <script src="{{ asset('js/datatable.js') }}"></script> 
                </div>
            </div>
        </div>
    </div>
</div>

