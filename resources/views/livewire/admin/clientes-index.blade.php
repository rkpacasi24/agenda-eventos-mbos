<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>@yield('title', 'Clientes')</title> 
    <!-- Estilos CSS -->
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
                                        <th class="text-center">NOMBRE CLIENTE</th>
                                        <th class="text-center">CI</th>
                                        <th class="text-center">CELULAR</th>
                                        <th class="text-center">ACCIÓN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($clientes as $cliente)
                                        <tr>
                                            <td class="text-center">{{ $cliente->id }}</td>
                                            <td class="text-center">{{ $cliente->nombre }}</td>
                                            <td class="text-center">{{ $cliente->ci }}</td>
                                            <td class="text-center">{{ $cliente->celular }}</td>
                                            <td class="text-center">
                                                <a class="btn btn-success" href="{{ route('cliente.edit', $cliente) }}" title="Editar">
                                                    <i class="fa fa-pen" aria-hidden="true"></i>&nbsp;Editar
                                                </a>  
                                                <form action="{{ route('cliente.destroy', $cliente) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-secondary" title="Infor." onclick="return confirm('¿Estás seguro de que deseas eliminar este cliente?');">
                                                        <i class="fa fa-info" aria-hidden="true"></i>&nbsp;Información
                                                    </button>
                                                </form>  
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- Scripts -->
                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> 
                        <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script> 
                        <script>
                            $(document).ready(function() {
                                $('#datatable').DataTable({
                                    responsive: true,
                                    language: {
                                        url: "//cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json"
                                    }
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
