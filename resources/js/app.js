import './bootstrap';
import $ from 'jquery';
import Chart from 'chart.js/auto';

window.Chart = Chart;
window.$ = $;
window.jQuery = $;

$(document).ready(function () {
    $('#inputitem').change(function () {
        const itemId = $(this).val();

        $.ajax({
            url: '/get-inventarios', 
            type: 'GET',
            data: { item_id: itemId },
            success: function (response) {
                $('#inventariosList').empty();
                if (response.data && response.data.length > 0) {
                    response.data.forEach(function (inventario) {
                        $('#inventariosList').append(`
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="inventario-${inventario.id}" value="${inventario.id}">
                                <label class="form-check-label" for="inventario-${inventario.id}">
                                    ${inventario.codigo} - ${inventario.descripcion}
                                </label>
                            </div>
                        `);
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
});


