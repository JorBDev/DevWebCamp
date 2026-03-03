import Swal from 'sweetalert2';

(function () {
    const resumenEventos = document.querySelector('#registro-resumen');
    if (!resumenEventos) return;

    let eventos = [];
    const eventoBoton = document.querySelectorAll('.evento__agregar');
    const formularioRegistro = document.querySelector('#registro')
    formularioRegistro.addEventListener('submit', submitFormulario);

    eventoBoton.forEach(boton => boton.addEventListener('click', seleccionarEvento));

    mostrarEventos();

    function seleccionarEvento(e) {

        if (eventos.length >= 5) {
            Swal.fire({
                title: 'Error',
                text: 'No puedes agregar más de 5 eventos',
                icon: 'error',
                confirmButtonText: 'Ok'
            });
            return;
        }
        const boton = e.target;

        // Deshabilitar el boton
        boton.removeEventListener('click', seleccionarEvento);
        boton.disabled = true;

        eventos = [...eventos, {
            id: boton.dataset.id,
            titulo: boton.parentElement.querySelector('.evento__nombre').textContent.trim(),
        }];

        // Mostrar los eventos seleccionados
        mostrarEventos();
    }

    function mostrarEventos() {
        // Limpiar el HTML de los eventos anteriores
        limpiarHTML(resumenEventos);

        if (eventos.length === 0) {
            const noRegistro = document.createElement('P');
            noRegistro.textContent = 'No hay eventos seleccionados, añade hasta 5 eventos de tu interés';
            noRegistro.classList.add('registro__texto');
            resumenEventos.appendChild(noRegistro);
            return;
        }

        eventos.forEach(evento => {
            const eventoDOM = document.createElement('DIV');
            eventoDOM.classList.add('registro__evento');

            const titulo = document.createElement('H3');
            titulo.classList.add('registro__nombre');
            titulo.textContent = evento.titulo;

            const botonEliminar = document.createElement('BUTTON');
            botonEliminar.classList.add('registro__eliminar');
            botonEliminar.innerHTML = `<i class="fa-solid fa-trash"></i> Eliminar`;
            botonEliminar.onclick = function () {
                eliminarEvento(evento.id);
            }

            // Renderezar en el HTMl
            eventoDOM.appendChild(titulo);
            eventoDOM.appendChild(botonEliminar);
            resumenEventos.appendChild(eventoDOM);
        });
    }

    function eliminarEvento(id) {
        // Eliminar del arreglo de eventos
        eventos = eventos.filter(evento => evento.id !== id);
        // Habilitar el boton
        const botonAgregar = document.querySelector(`[data-id="${id}"]`);
        botonAgregar.disabled = false;
        botonAgregar.addEventListener('click', seleccionarEvento);
        // Eliminar del HTML
        mostrarEventos();
    }

    function limpiarHTML(etiqueta) {
        // const etiqueta = document.querySelector(identificador);
        while (etiqueta.firstChild) {
            etiqueta.firstChild.remove();
        }
    }

    async function submitFormulario(e) {
        e.preventDefault();

        // Obtener el regalo seleccionado y los eventos seleccionados
        const regaloId = document.querySelector('#regalo').value;
        const eventosId = eventos.map(evento => evento.id);

        if (eventosId.length === 0 || regaloId === '') {
            Swal.fire({
                title: 'Error',
                text: 'Elige al menos un evento y un regalo',
                icon: 'error',
                confirmButtonText: 'Ok'
            });
            return;
        }

        // Objeto de formdata
        const datos = new FormData();
        datos.append('eventos', eventosId);
        datos.append('regalo_id', regaloId);

        const url = '/finalizar-registro/conferencias';
        const respuesta = await fetch(url, {
            method: 'POST',
            body: datos
        });
        const resultado = await respuesta.json();

        if (resultado.resultado) {
            Swal.fire(
                'Registro Completado',
                'Tus conferencias se han almacenado, te esperamos el día del evento',
                'success',
            ).then(() => {
                location.href = `/boleto?id=${resultado.token}`;
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: ( resultado.mensaje) ? resultado.mensaje : 'Hubo un error, intenta de nuevo',
                icon: 'error',
                confirmButtonText: 'Ok'
            }).then(() => location.reload());
        }
    }

})();
