@section('css')
<style>
    .table-responsive {
        overflow-x: auto;
        overflow-y: hidden;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.5em 1em;
        margin-left: 2px;
        background-color: #007bff;
        color: white !important;
        border-radius: 4px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #0056b3;
        color: white !important;
    }

    .dataTables_wrapper .dataTables_length select {
        margin-right: 10px;
    }

    .thead-dark th {
        color: #fff;
        background-color: #343a40;
        border-color: #454d55;
    }
    .table-scrollable {
    max-height: 400px; /* Controla el tamaño de la tabla */
    overflow-y: auto;
    overflow-x: auto;
    border: 1px solid #ddd;
    margin: 0; /* Asegúrate de que no haya margen */
    padding: 0; /* Elimina relleno innecesario */
    }

</style>
@stop
