<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="card mt-4">
                <div class="card-body">
                    <table id="datatable" class="table table-bordered display nowrap" width="100%">
                        <thead class="thead-dark">
                            <tr>
                                <th class="text-center">ID</th>
                                <th class="text-center">NOMBRE</th>
                                <th class="text-center">FECHA</th>
                                <th class="text-center">HORA</th>
                                <th class="text-center">ENCARGADO</th>
                                <th class="text-center">TIPO EVENTO</th>
                                <th class="text-center">ESTADO</th>
                                <th class="text-center">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($eventos as $evento)
                                @php
                                    $tipoEvento = $evento->tipoEvento;
                                    $user = $evento->user;
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $evento->id }}</td>
                                    <td class="text-center">{{ $evento->nombre }}</td>
                                    <td class="text-center">{{ $evento->fecha_evento }}</td>
                                    <td class="text-center">{{ $evento->hora_evento }}</td>
                                    <td class="text-center">{{ $evento->encargado }}</td>
                                    <td class="text-center">{{ $tipoEvento->tipo}}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $evento->estado == 'activo' ? 'badge-success' : 'badge-danger' }}">
                                            {{ ucfirst($evento->estado) }}
                                        </span>
                                    </td>
                                    <!--BOTONES-->
                                    <td class="text-center">
                                            <!-- pdf-->
                                            <a href="{{ route('reporte.solicitudEvento', $evento->id) }}"
                                                class="btn btn-danger btn-sm"
                                                title="Generar PDF">
                                                 <i class="fa fa-file-pdf"></i>
                                             </a>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                    <script src="{{ asset('js/datatable.js') }}"></script>
                </div>
            </div>
        </div>
    </div>
</div>

