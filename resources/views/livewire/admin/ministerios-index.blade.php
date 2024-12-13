<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>@yield('title', 'Ministerios')</title> 
    <!-- Estilos -->
    <link rel="stylesheet" href="{{ asset('css/table-styles.css') }}"> 
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css"> 
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css"> 
</head>

<body>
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
                                        <th class="text-center">MINISTERIO</th>
                                        <th class="text-center">ACCIÓN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ministerios as $ministerio)
                                        <tr>
                                            <td class="text-center">{{ $ministerio->id }}</td>
                                            <td class="text-center">{{ $ministerio->nombre }}</td>
                                            <td class="text-center">
                                                <!-- Botón para Editar -->
                                                <a class="btn btn-success btn-sm" href="{{ route('adicionales.ministerios.edit', $ministerio) }}" title="Editar">
                                                    <i class="fa fa-pen" aria-hidden="true"></i> Editar
                                                </a>
                                                <!-- Botón para Eliminar -->
                                                <form action="{{ route('adicionales.ministerios.destroy', $ministerio) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este Ministerio?')" title="Eliminar">
                                                        <i class="fa fa-trash" aria-hidden="true"></i> Eliminar
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> 
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script> 
    <script src="{{ asset('js/datatable.js') }}"></script>  
</body>
