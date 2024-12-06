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