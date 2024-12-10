<script>
    var ctx = document.getElementById('salesChart').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio'],
            datasets: [{
                label: 'Ventas',
                data: [12, 19, 3, 5, 2, 3, 9],
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
        }
    });
</script>
<canvas id="myChart" width="400" height="200"></canvas>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Gráfico de Ingresos
        fetch('/estadisticas/grafico/ingresos')
            .then(response => response.json())
            .then(data => {
                const labels = data.map(d => `Mes ${d.mes}`);
                const values = data.map(d => d.total);
                new Chart(document.getElementById('graficoIngresos'), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Ingresos por Mes',
                            data: values,
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true },
                        }
                    }
                });
            });

        // Gráfico de Items Más Usados
        fetch('/estadisticas/grafico/items')
            .then(response => response.json())
            .then(data => {
                const labels = data.map(d => d.nombre);
                const values = data.map(d => d.total);
                new Chart(document.getElementById('graficoItems'), {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Items Más Usados',
                            data: values,
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(255, 206, 86, 0.2)',
                                'rgba(75, 192, 192, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                    }
                });
            });

        // Gráfico de Ambientes Más Usados
        fetch('/estadisticas/grafico/ambientes')
            .then(response => response.json())
            .then(data => {
                const labels = data.map(d => d.nombre);
                const values = data.map(d => d.total);
                new Chart(document.getElementById('graficoAmbientes'), {
                    type: 'horizontalBar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Ambientes Más Usados',
                            data: values,
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                    }
                });
            });

        // Gráfico de Ministerios Más Usados
        fetch('/estadisticas/grafico/ministerios')
            .then(response => response.json())
            .then(data => {
                const labels = data.map(d => d.nombre);
                const values = data.map(d => d.total);
                new Chart(document.getElementById('graficoMinisterios'), {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Ministerios Más Usados',
                            data: values,
                            backgroundColor: [
                                'rgba(75, 192, 192, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(255, 206, 86, 0.2)'
                            ],
                            borderColor: [
                                'rgba(75, 192, 192, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                    }
                });
            });
    });
</script>
