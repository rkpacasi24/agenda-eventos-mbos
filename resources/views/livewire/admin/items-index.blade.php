<head> 
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>@yield('title', 'items')</title> 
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
                                    <th class="text-center">NOMBRE</th>
                                    <th class="text-center">CANTIDAD</th>
                                    <th class="text-center">CATEGORIA</th>
                                    <th class="text-center">DESCRIPCION</th>
                                    <th class="text-center">ESTADO</th>
                                    <th class="text-center">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    @php
                                        $categoria = $item->categoria;
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $item->nombre }}</td>
                                        <td class="text-center">{{ $item->cantidad }}</td>
                                        <td class="text-center">{{ $categoria->nombre}}</td>
                                        <td class="text-center">{{ $item->descripcion}}</td>
                                        <td class="text-center">
                                            {{ $item->cantidad > 0 ? 'Disponible' : 'No disponible' }}
                                        </td>
                                        <td class="text-center">
                                            <a class="btn btn-success" href="{{ route('productos.item.edit', $item) }}" title="Editar">
                                                <i class="fa fa-pen" aria-hidden="true">&nbsp;Editar</i>
                                            </a>  
                                            <form action="{{ route('productos.item.destroy', $item) }}" method="POST" style="display:inline;">
                                                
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> 
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script> 
<script src="{{ asset('js/datatable.js') }}"></script> 
