const clientes = JSON.parse(document.getElementById('clientesData').value); // Pasar datos desde blade
const cuentas = JSON.parse(document.getElementById('cuentasData').value);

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
