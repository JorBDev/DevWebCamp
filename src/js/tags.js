(function () {
    const tagsInput = document.querySelector('#tags_input');

    if (tagsInput) {

        const tagsDiv = document.querySelector('#tags');
        const tagsInputHidden = document.querySelector('[name="tags"]');

        let tags = [];

        // Recupera los valores del input hidden
        if (tagsInputHidden.value !== '') {
            tags = tagsInputHidden.value.split(',');
            mostrarTags();
        }

        // Escuchar los cambios en el input
        tagsInput.addEventListener('keypress', guardarTag);

        function guardarTag(e) {
            // Si la tecla presionada es la tecla , (coma) se añadira el tag
            if (e.keyCode === 44) {

                if (e.target.value.trim() === '' || e.target.value.length < 1) return;

                e.preventDefault(); // Evitar que se añada la coma al input ya que prevenimos que por defecto se pueda escribir en el input

                tags = [...tags, e.target.value.trim()];

                tagsInput.value = ''; // Limpiar el input

                mostrarTags();
            }
        }

        function mostrarTags() {
            tagsDiv.textContent = ''; // Limpiar el div de tags
            tags.forEach(tag => {
                const etiqueta = document.createElement('LI');
                etiqueta.classList.add('formulario__tag');
                etiqueta.textContent = tag;
                etiqueta.ondblclick = eliminarTag;
                tagsDiv.appendChild(etiqueta);
            });
            actualizarInputHidden();
        }

        function eliminarTag(e) {
            e.target.remove(); // Eliminar el tag del DOM

            tags = tags.filter(tag => tag !== e.target.textContent); // Eliminar el tag del array
            actualizarInputHidden();
        }

        function actualizarInputHidden() {
            tagsInputHidden.value = tags.toString();
        }
    }
})(); // IIFE
