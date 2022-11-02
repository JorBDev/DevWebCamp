import Swal from 'sweetalert2';

(function () {
    let eventos = [];
    const eventoBoton = document.querySelectorAll('.evento__agregar');

    eventoBoton.forEach(boton => {
        boton.addEventListener('click', seleccionarEvento);
    });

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
        const resumenEventos = document.querySelector('#registro-resumen');

        // Limpiar el HTML de los eventos anteriores
        limpiarHTML(resumenEventos);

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

})();
