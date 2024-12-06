<head> 
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>@yield('title', 'Prestamos')</title> 
    <link rel="stylesheet" href="{{ asset('css/table-styles.css') }}"> 
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css"> 
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css"> 
</head>
<div class="container-fluid">
    
        
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="card mt-4">
                <h5>Lista de Prestamos</h5>
                <div class="card-body">
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table id="datatable" class="table table-bordered table-striped table-hover nowrap" width="100%">
                            <thead class="thead-dark">
                                <tr>

                                    <th>Tipo</th>
                                    <th>Nombre</th>
                                    <th>Item</th>
                                    <th>Cantidad</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        <tbody>
                            @foreach($prestamos as $prestamo)
                            <tr>
                                <td>
                                    @if($prestamo->evento)
                                        Evento
                                    @elseif($prestamo->requerimiento)
                                        Requerimiento
                                    @endif
                                </td>
                                <td>
                                    @if($prestamo->evento)
                                        {{ $prestamo->evento->nombre }}
                                    @elseif($prestamo->requerimiento)
                                        {{ $prestamo->requerimiento->nombre }}
                                    @endif
                                </td>
                                <td>{{ $prestamo->item->nombre }}</td>
                                <td>{{ $prestamo->cantidad }}</td>
                                <td>{{ $prestamo->estado }}</td>
                                <td class="text-center">
                                    @if($prestamo->evento)
                                            <a class="btn btn-success"
                                            href="{{ route('evento.edit-prestamo', ['evento' => $prestamo->evento->id, 'prestamo' => $prestamo->id]) }}"
                                            title="Editar">
                                                <i class="fa fa-pen" aria-hidden="true">&nbsp;Editar</i>
                                            </a>
                                        @elseif($prestamo->requerimiento)
                                        <a class="btn btn-success"
                                        href="{{ route('requerimiento.edit-prestamo', ['requerimiento_id' => $prestamo->requerimiento->id, 'prestamo_id' => $prestamo->id]) }}"
                                        title="Editar">
                                         <i class="fa fa-pen" aria-hidden="true">&nbsp;Editar</i>
                                     </a>
                                     
                                        @else
                                            <span class="text-danger">No relacionado</span>
                                        @endif
                                    <form action="{{ $prestamo->evento ? route('evento.destroy', $prestamo->evento->id) : route('requerimiento.destroy', $prestamo->requerimiento->id) }}" 
                                        method="POST" 
                                        style="display:inline;">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" class="btn btn-danger" title="Eliminar" onclick="return confirm('¿Estás seguro de que deseas eliminar este elemento?');">
                                          <i class="fa fa-trash" aria-hidden="true">&nbsp;Eliminar</i>
                                      </button>
                                  </form>
                                  
                                </td>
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

