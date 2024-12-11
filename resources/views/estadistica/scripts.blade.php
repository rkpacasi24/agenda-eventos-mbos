<script>
    // Datos dinámicos pasados desde Blade a JavaScript
    const ubicacionsData = @json(array_values($ubicacions));
    const ubicacionsLabels = @json(array_keys($ubicacions));

    const ministeriosData = @json(array_values($ministerios));
    const ministeriosLabels = @json(array_keys($ministerios));

    // Gráfico de Ubicacions más Usados
    const ctxUbicacions = document.getElementById('ubicacionsMasUsadosChart').getContext('2d');
    new Chart(ctxUbicacion, {
        type: 'doughnut',
        data: {
            labels: ubicacionsLabels,
            datasets: [{
                label: 'Usos',
                data: ubicacionsData,
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
            }
        }
    });

    // Gráfico de Ministerios más Usados
    const ctxMinisterios = document.getElementById('ministeriosMasUsadosChart').getContext('2d');
    new Chart(ctxMinisterios, {
        type: 'doughnut',
        data: {
            labels: ministeriosLabels,
            datasets: [{
                label: 'Usos',
                data: ministeriosData,
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
            }
        }
    });
</script>
