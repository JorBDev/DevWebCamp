(function () {
    const ponentesInput = document.querySelector('#ponentes');

    if (ponentesInput) {
        let ponentes = [];
        let ponentesFiltrados = [];

        const inputHiddenPonente = document.querySelector('[name="ponente_id"]');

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
            inputHiddenPonente.value = '';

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
                    ponenteHTML.onclick = seleccionarPonente;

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

        function seleccionarPonente(e) {
            const ponente = e.target;

            // Remover la clase previamente seleccionada
            const seleccionado = document.querySelector('.listado-ponentes__ponente--seleccionado');
            if (seleccionado) {
                seleccionado.classList.remove('listado-ponentes__ponente--seleccionado');
            }

            ponente.classList.add('listado-ponentes__ponente--seleccionado');

            // Añadir el ID del ponente al input oculto
            inputHiddenPonente.value = ponente.dataset.id;
        }

        function limpiarHTML(etiqueta) {
            while (etiqueta.firstChild) {
                console.log('Limpieza');
                etiqueta.firstChild.remove();
            }
        }
    }
})();
