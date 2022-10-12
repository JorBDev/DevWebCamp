(function () {
    const tagsInput = document.querySelector('#tags_input');

    if (tagsInput) {

        let tags = [];

        // Escuchar los cambios en el input
        tagsInput.addEventListener('keypress', guardarTag);

        function guardarTag(e) {
            // Si la tecla presionada es la tecla , (coma) se añadira el tag
            if (e.keyCode === 44) {

                if (e.target.value.trim() === '' || e.target.value.length < 1) return;

                e.preventDefault(); // Evitar que se añada la coma al input ya que prevenimos que por defecto se pueda escribir en el input

                tags = [...tags, e.target.value.trim()];

                // Limpiar el input
                tagsInput.value = '';

                console.log(tags);
            }
        }
    }
})() // IIFE
