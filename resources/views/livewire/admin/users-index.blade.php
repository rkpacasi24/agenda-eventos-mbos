<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>@yield('title', 'Usuarios')</title> 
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
                                        <th class="text-center">NOMBRE USUARIO</th>
                                        <th class="text-center">EMAIL</th>
                                        <th class="text-center">ESTADO</th>
                                        <th class="text-center">ROL</th>
                                        <th class="text-center">ACCIÓN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            <td class="text-center">{{ $user->name }}</td>
                                            <td class="text-center">{{ $user->email }}</td>
                                            <td class="text-center">
                                                @if ($user->estado)
                                                    <span class="badge badge-success">Habilitado</span>
                                                @else
                                                    <span class="badge badge-warning">Deshabilitado</span>
                                                @endif
                                            </td>
                                            
                                            <td class="text-center">{{ $user->rol->nombre ?? 'Sin Rol' }}</td>
                                            <td class="text-center">
                                                <a class="btn btn-success" href="{{ route('user.edit', $user) }}" title="Editar">
                                                    <i class="fa fa-pen" aria-hidden="true"></i>&nbsp;Editar
                                                </a>  
                                                <form action="{{ route('user.toggle-status', $user) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    @if ($user->estado)
                                                        <button type="submit" class="btn btn-warning">Deshabilitar</button>
                                                    @else
                                                        <button type="submit" class="btn btn-success">Habilitar</button>
                                                    @endif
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
                        <script src="{{ asset('js/datatable.js') }}"></script> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
