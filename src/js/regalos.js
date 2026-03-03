(function () {

    const grafica = document.querySelector('#regalos-grafica');

    if (!grafica) exit();

    obtenerDatos();
    async function obtenerDatos() {
        const url = '/api/regalos';
        const respuesta = await fetch(url);
        const datos = await respuesta.json();

        const ctx = document.getElementById('regalos-grafica').getContext('2d');// 2d es para que sea en 2 dimensiones
        const myChart = new Chart(ctx, {
            type: 'bar',// tipo de grafica
            data: {
                labels: datos.map(dato => dato.nombre),// etiquetas
                datasets: [{ // datos
                    // label: '# of Votes', // titulo
                    data: datos.map(dato => dato.total), // valores de las etiquetas
                    backgroundColor: [ // color de las barras
                        '#ea580c',
                        '#84cc16',
                        '#22d3ee',
                        '#a855f7',
                        '#ef4444',
                        '#14b8a6',
                        '#db2777',
                        '#e11d48',
                        '#7e22ce'
                    ],
                    // borderColor: [ // color del borde de las barras
                    //     'rgba(255, 99, 132, 1)',
                    //     'rgba(54, 162, 235, 1)',
                    //     'rgba(255, 206, 86, 1)',
                    //     'rgba(75, 192, 192, 1)',
                    //     'rgba(153, 102, 255, 1)',
                    //     'rgba(255, 159, 64, 1)'
                    // ],
                    // borderWidth: 1 // ancho del borde
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false // para que no se muestre el titulo
                    }
                }
            }
        });
    }



})();
