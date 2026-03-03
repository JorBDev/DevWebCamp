<fieldset class="formulario__fieldset">
    <legend class="formulario__legend">Información Evento</legend>

    <div class="formulario__campo">
        <label for="nombre" class="formulario__label">Nombre Evento</label>
        <input
        type="text"
        class="formulario__input"
        id="nombre"
        name="nombre"
        placeholder="Nombre Evento"
        value="<?php echo $evento->nombre ?? ''; ?>"
        >
    </div>

    <div class="formulario__campo">
        <label for="descripcion" class="formulario__label">Descripción</label>
        <textarea
        class="formulario__input"
        id="descripcion"
        name="descripcion"
        placeholder="Descripción Evento"
        rows="8"><?php echo $evento->descripcion ?? ''; ?></textarea>
    </div>

    <div class="formulario__campo">
        <label for="categoria" class="formulario__label">Categoría o Tipo de Evento</label>
        <select class="formulario__select" id="categoria" name="categoria_id">
            <option value="">- Seleccionar -</option>
            <?php foreach ($categorias as $categoria) { ?>
                <option <?php echo ($evento->categoria_id === $categoria->id) ? 'selected':''; ?> value="<?php echo $categoria->id; ?>"><?php echo $categoria->nombre; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="formulario__campo">
            <label for="categoria" class="formulario__label">Selecciona el Día</label>

            <div class="formulario__radio">
                <?php foreach ($dias as $dia) { ?>
                    <div>
                        <label for="<?php echo strtolower($dia->nombre); ?>"><?php echo $dia->nombre; ?></label>

                        <input
                        type="radio"
                        class="<?php echo strtolower($dia->nombre); ?>"
                        name="dia"
                        value="<?php echo $dia->id; ?>"
                        <?php echo ($evento->dia_id === $dia->id) ? 'checked':''; ?>
                        />
                    </div>
                    <?php } ?>
                </div>

                <input type="hidden" name="dia_id" value="<?php echo $evento->dia_id ?? ''; ?>">
            </div>

            <div id="horas" class="formulario__campo">
                <label for="hora" class="formulario__label">Selecciona Hora</label>
        <ul class="horas">
            <?php foreach ($horas as $hora) { ?>
                <li data-hora-id="<?php echo $hora->id; ?>"
                class="horas__hora <?php echo $hora->id === $evento->hora_id ? 'horas__hora--seleccionada' : 'horas__hora--deshabilitada'; ?>"><?php echo $hora->hora; ?></li>
                <?php } ?>
        </ul>

        <input type="hidden" name="hora_id" value="<?php echo $evento->hora_id ?? ''; ?>">
    </div>
</fieldset>

<fieldset class="formulario__fieldset">
    <legend class="formulario__legend">Información Extra</legend>

    <div class="formulario__campo">
        <label for="ponentes" class="formilario__legend">Ponente</label>
        <input
        type="text"
        class="formulario__input"
        id="ponentes"
        placeholder="Buscar Ponente"
        value="<?php echo $evento->nombrePonente ?? ''; ?>"
        >
        <ul id="listado-ponentes" class="listado-ponentes">
            <?php if($evento->id != ''){?>
                <li class="listado-ponentes__ponente listado-ponentes__ponente--seleccionado"><?php echo $evento->nombrePonente ?? ''; ?></li>
            <?php } ?>
        </ul>

        <input type="hidden" name="ponente_id" value="<?php echo $evento->ponente_id ?? ''; ?>">
    </div>

    <div class="formulario__campo">
        <label for="disponibles" class="formilario__legend">Lugares Disponibles</label>
        <input
        type="number"
        min="1"
        class="formulario__input"
        id="disponibles"
        name="disponibles"
        placeholder="Ej. 20"
        value="<?php echo $evento->disponibles ?? ''; ?>"
        >
    </div>

    <input type="hidden" name="evento_id" value="<?php echo $evento->id ?? ''; ?>">
</fieldset>
