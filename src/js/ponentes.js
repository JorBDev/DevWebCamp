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

            if(busqueda.length > 3) {
                const expresion = new RegExp(busqueda, 'i'); // i = No importa si es mayuscula o minuscula
                ponentesFiltrados = ponentes.filter(ponente => {
                    return expresion.test(ponente.nombre);
                });
                console.log(ponentesFiltrados);
            }
        }
    }
})();
