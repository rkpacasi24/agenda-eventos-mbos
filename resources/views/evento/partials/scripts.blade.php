@section('js')
    <script>
        function buscar_en_la_lista_prestamos(inventario_id) {
            for (let i = 0; i < lista_prestamos.length; i++) {
                if (inventario_id === lista_prestamos[i].id) {
                    return i;
                }
            }

            return -1;
        }

        function agregar_a_lista_prestamos(inventario_id, codigo, descripcion) {
            if (buscar_en_la_lista_prestamos(inventario_id) === -1) {
                let prestamo = {
                    id: inventario_id,
                    codigo: codigo,
                    descripcion: descripcion
                };

                lista_prestamos.push(prestamo)
            }
        }

        function eliminar_de_la_lista_prestamos(inventario_id) {
            let index = buscar_en_la_lista_prestamos(inventario_id)

            if (index > -1) {
                lista_prestamos.splice(index, 1);
            }

            dibujar_lista_prestamos();
        }

        function vaciar_la_lista_prestamos() {
            lista_prestamos = [];
        }

        function dibujar_lista_prestamos() {
            let html = '';
            html += '<ul>';

            for (let i = 0; i < lista_prestamos.length; i++) {
                html += '<li>';
                html += lista_prestamos[i].codigo + ' - ' + lista_prestamos[i].descripcion;
                html += ' <a href="#" onclick="eliminar_de_la_lista_prestamos(' + lista_prestamos[i].id + ')">Quitar</a>';
                html += '<input type="hidden" name="pinventario[]" value="' + lista_prestamos[i].id + '" />';
                html += '</li>';
            }

            html += '</ul>';
            $('#lista-prestamos').html(html)
        }

        function agregar_lote() {
        }

        let lista_prestamos = JSON.parse('{!! $lista_prestamos_str !!}');

        $(document).ready(function () {
            dibujar_lista_prestamos();

            $('#inputitem').change(function () {
                const itemId = $(this).val();

                $.ajax({
                    url: '/get-inventarios-by-item/' + itemId,
                    type: 'GET',
                    data: {},
                    success: function (response) {
                        console.log(response);
                        $('#inventariosList').empty();
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function (inventario) {
                                console.log(inventario);
                                html = '<div class="form-check">';
                                html += '<input type="checkbox" class="form-check-input pinventario" id="pinventario' + inventario.id + '" data-id="' + inventario.id + '" data-codigo="' + inventario.codigo + '" data-descripcion="' + inventario.descripcion + '" value="' + inventario.id + '">';
                                html += '<label class="form-check-label" for="pinventario' + inventario.id + '">';
                                html += inventario.codigo + ' - ' + inventario.descripcion;
                                html += '</label>';
                                html += '</div>';
                                $('#inventariosList').append(html);
                            });
                        } else {
                            $('#inventariosList').append('<p>No hay inventarios disponibles para este item.</p>');
                        }
                    },
                    error: function (error) {
                        console.error('Error al obtener los inventarios:', error);
                    }
                });
            });

            $('#adicionar-a-la-lista').bind('click', function () {
                $('.pinventario:checked').each(function (i, v) {
                    agregar_a_lista_prestamos($(this).data('id'), $(this).data('codigo'), $(this).data('descripcion'));
                });
                
                 dibujar_lista_prestamos();

                dibujar_lista_prestamos();
            });

            $('#form-evento').bind('submit', function(){
                if(lista_prestamos.length === 0){
                    Swal.fire({
                        title: "Revisa!",
                        text: "Agrega algunos elementos para el préstamo!",
                        icon: "warning"
                    });

                    return false;
                }
                return true;
            });
        });
    </script>

    <script>
        const clientes = @json($clientes);
        const cuentas = @json($cuentas);

        function updateClientDetails() {
            const clienteId = document.getElementById('Cliente').value;
            const cliente = clientes.find(c => c.id == clienteId);
            if (cliente) {
                document.getElementById('ci').value = cliente.ci || 'N/A';
                document.getElementById('celular').value = cliente.celular || 'N/A';
            } else {
                document.getElementById('ci').value = '';
                document.getElementById('celular').value = '';
            }
        }

        function updateAccountDetails() {
            const cuentaId = document.getElementById('Cuenta').value;
            const cuenta = cuentas.find(c => c.id == cuentaId);
            if (cuenta) {
                document.getElementById('nrocuenta').value = cuenta.nrocuenta || 'N/A';
            } else {
                document.getElementById('nrocuenta').value = '';
            }
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputFechaInicio = document.getElementById('fechahora_ini');
            const inputFechaFin = document.getElementById('fechahora_fin');

            if (inputFechaInicio) {
                inputFechaInicio.addEventListener('change', function () {
                    const fechaInicio = new Date(this.value);
                    const fechaActual = new Date();
                    fechaActual.setHours(0, 0, 0, 0); // Ignorar la hora, comparar solo fecha

                    if (fechaInicio < fechaActual) {
                        alert('La fecha de inicio no puede ser una fecha pasada.');
                        this.value = ''; // Limpiar el campo para forzar al usuario a corregir
                    }
                });
            }

            if (inputFechaFin) {
                inputFechaFin.addEventListener('change', function () {
                    const fechaInicio = new Date(inputFechaInicio.value);
                    const fechaFin = new Date(this.value);

                    if (fechaFin < fechaInicio) {
                        alert('La fecha de finalización no puede ser anterior a la fecha de inicio.');
                        this.value = ''; // Limpiar el campo
                    }
                });
            }
        });
    </script>
@stop
