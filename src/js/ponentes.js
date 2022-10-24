(function () {
    const ponentesInput = document.querySelector('#ponentes');

    if (ponentesInput) {
        let ponentes = [];
        let ponentesFiltrados = [];

        obtenerPonentes();

        ponentesInput.addEventListener('input', buscarPonentes);

        async function obtenerPonentes() {
            const url = `/api/ponentes`;
            const resultado = await fetch(url);
            const ponentes = await resultado.json();

            formatearPonentes(ponentes);
        }

        function formatearPonentes(arrayPonentes) {
            ponentes = arrayPonentes.map(ponente => {
                const { nombre, apellido, id } = ponente;
                return {
                    nombre: `${nombre.trim()} ${apellido.trim()}`,
                    id: id
                }
            });
        }

        function buscarPonentes(e) {
            const busqueda = e.target.value;

            if(busqueda.length >= 3) {
                const expresion = new RegExp(busqueda, 'i'); // i = No importa si es mayuscula o minuscula
                ponentesFiltrados = ponentes.filter(ponente => {
                    return expresion.test(ponente.nombre);
                });
            } else {
                ponentesFiltrados = [];
            }

            mostrarPonentes();
        }

        function mostrarPonentes() {
            const listadoPonentes = document.querySelector('#listado-ponentes');

            // Limpiar HTML
            limpiarHTML(listadoPonentes);

            if (ponentesFiltrados.length > 0) {
                ponentesFiltrados.forEach(ponente => {
                    const ponenteHTML = document.createElement('li');
                    ponenteHTML.classList.add('listado-ponentes__ponente');
                    ponenteHTML.textContent = ponente.nombre;
                    ponenteHTML.dataset.id = ponente.id;

                    // Añadir al DOM
                    listadoPonentes.appendChild(ponenteHTML);

                });
            } else {
                const noResultados = document.createElement('P');
                noResultados.classList.add('listado-ponentes__no-resultados');
                noResultados.textContent = 'No hay resultados';
                listadoPonentes.appendChild(noResultados);
            }
        }

        function limpiarHTML(etiqueta) {
            while (etiqueta.firstChild) {
                console.log('Limpieza');
                etiqueta.firstChild.remove();
            }
        }
    }
})();
