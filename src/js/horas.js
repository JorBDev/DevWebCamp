(function () {
    const horas = document.querySelector('#horas');

    if (horas) {

        const categoria = document.querySelector('[name="categoria_id"]');
        const dias = document.querySelectorAll('[name="dia"]');
        const inputHiddenDia = document.querySelector('[name="dia_id"]');
        const inputHiddenHora = document.querySelector('[name="hora_id"]');
        const inputHiddenEventoId = document.querySelector('[name="evento_id"]');

        let busqueda = {
            categoria_id: +categoria.value ?? '',
            dia: +inputHiddenDia.value ?? ''
        };
        // Objeto para almacenar el registro del evento que se va a editar
        const eventoEditar = {
            id: +inputHiddenEventoId.value ?? '',
        };

        // Si el las propiedades de busqueda tiene un valor, significa que se está editando un evento.
        if (eventoEditar.id !== '') {
            eventoEditar.hora = +inputHiddenHora.value;
            eventoEditar.categoria = +categoria.value;
            eventoEditar.dia = +inputHiddenDia.value;

            buscarEventos();
        }

        categoria.addEventListener('change', terminoBusqueda);
        dias.forEach(dia => dia.addEventListener('change', terminoBusqueda));

        function terminoBusqueda(e) {
            busqueda[e.target.name] = e.target.value;

            // Reiniciar los campos ocultos y el select de horas
            if (e.target.name === 'categoria_id') {
                reiniciarDiayHora();
                inputHiddenDia.value = '';
            }
            inputHiddenHora.value = '';

            const horaPrevia = document.querySelector('.horas__hora--seleccionada');
            if (horaPrevia) horaPrevia.classList.remove('horas__hora--seleccionada');


            if (Object.values(busqueda).includes('')) return;

            buscarEventos();
        }

        async function buscarEventos() {
            const { dia, categoria_id } = busqueda;
            console.log(dia, categoria_id);
            const url = `/api/eventos-horario?dia_id=${dia}&categoria_id=${categoria_id}`;

            const resultado = await fetch(url);
            let eventos = await resultado.json();

            // Habilitar la hora del evento que se está editando y seleccionarla
            if (eventoEditar.id != null && eventoEditar.dia == dia && eventoEditar.categoria == categoria_id) {
                eventos = eventos.filter(evento => evento.id != eventoEditar.id);
                const hora = document.querySelector(`[data-hora-id="${eventoEditar.hora}"]`);
                if(hora) hora.classList.add('horas__hora--seleccionada');
                inputHiddenHora.value = eventoEditar.hora;
                inputHiddenDia.value = eventoEditar.dia;
            }

            obtenerHorasDisponibles(eventos);
        }

        function obtenerHorasDisponibles(eventos) {
            // Reiniciar las horas
            const listadoHoras = document.querySelectorAll('.horas__hora');
            listadoHoras.forEach(li => li.classList.add('horas__hora--deshabilitada'));

            // Comprobar eventos ya tomados, y quitar la variable de deshabilitado
            const horasTomadas = eventos.map(evento => evento.hora_id);

            const listadoHorasArray = Array.from(listadoHoras); // Convertir a array

            const resultado = listadoHorasArray.filter(li => !horasTomadas.includes(li.dataset.horaId));
            resultado.forEach(li => li.classList.remove('horas__hora--deshabilitada'));

            const horasDisponibles = document.querySelectorAll('.horas__hora:not(.horas__hora--deshabilitada)');
            horasDisponibles.forEach(hora => hora.addEventListener('click', seleccionarHora));
            // Remover el addEventListener de las horas deshabilitadas
            const horasDeshabilitadas = document.querySelectorAll('.horas__hora--deshabilitada');
            horasDeshabilitadas.forEach(hora => hora.removeEventListener('click', seleccionarHora));
        }

        function seleccionarHora(e) {
            // Seshabilitar la hora previa, si hay nueva hora seleccionada
            const horaPrevia = document.querySelector('.horas__hora--seleccionada');
            if (horaPrevia) horaPrevia.classList.remove('horas__hora--seleccionada');

            // Agregar clase de seleccionado
            e.target.classList.add('horas__hora--seleccionada');

            inputHiddenHora.value = e.target.dataset.horaId;

            // Llenar el campo oculto de día
            inputHiddenDia.value = busqueda.dia;
        }

        function reiniciarDiayHora() {
            // Reiniciar Dia
            busqueda.dia = '';
            const dia = document.querySelector('[name="dia"]:checked');
            if (dia) dia.checked = false;

            // Reinciar hora
            const listadoHoras = document.querySelectorAll('.horas__hora');
            listadoHoras.forEach(li => {
                li.classList.add('horas__hora--deshabilitada');
                li.removeEventListener('click', seleccionarHora);
            });
        }
    }

})();
