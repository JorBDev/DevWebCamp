<main class="agenda">
    <h2 class="agenda__heading"><?php echo $titulo; ?></h2>
    <p class="agenda__descripcion">Talleres y Conferencias dictados por expertos en desarrollo web</p>

    <div class="eventos">
        <h3 class="eventos__heading">&lt;Conferencias /></h3>

        <p class="eventos__fecha">Viernes 28 de Octubre</p>
        <div class="eventos__listado">
            <?php foreach ($eventos['conferencias_v'] as $evento) { ?>
                <div class="evento">
                    <p class="evento__hora"><?php echo $evento->hora; ?></p>

                    <div class="evento__informacion">
                        <h4 class="evento__nombre"><?php echo $evento->nombre; ?></h4>

                        <div class="">
                            <p class="evento__informacion"><?php echo $evento->descripcion; ?></p>
                        </div>

                        <div class="evento__auto-info">
                            <picture>
                                <source srcset="img/speakers/<?php echo $evento->ponente->imagen; ?>.webp" type="image/webp">
                                <source srcset="img/speakers/<?php echo $evento->ponente->imagen; ?>.png" type="image/png">
                                <img src="img/speakers/<?php echo $evento->ponente->imagen; ?>.png" alt="Imagen Ponente">
                            </picture>
                        </div>

                        <p class="evento__autor-nombre">
                            <?php echo $evento->ponente->nombre . " " . $evento->ponente->apellido; ?>
                        </p>
                    </div>
                </div>
            <?php } ?>
        </div>

        <p class="eventos__fecha">Sábado 29 de Octubre</p>
        <div class="eventos__listado">
            <?php foreach ($eventos['conferencias_s'] as $evento) { ?>
                <div class="evento">
                    <p class="evento__hora"><?php echo $evento->hora; ?></p>

                    <div class="evento__informacion">
                        <h4 class="evento__nombre"><?php echo $evento->nombre; ?></h4>

                        <div class="">
                            <p class="evento__informacion"><?php echo $evento->descripcion; ?></p>
                        </div>

                        <div class="evento__auto-info">
                            <picture>
                                <source srcset="img/speakers/<?php echo $evento->ponente->imagen; ?>.webp" type="image/webp">
                                <source srcset="img/speakers/<?php echo $evento->ponente->imagen; ?>.png" type="image/png">
                                <img src="img/speakers/<?php echo $evento->ponente->imagen; ?>.png" alt="Imagen Ponente">
                            </picture>
                        </div>

                        <p class="evento__autor-nombre">
                            <?php echo $evento->ponente->nombre . " " . $evento->ponente->apellido; ?>
                        </p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="eventos eventos--workshops">
        <h3 class="eventos__heading">&lt;Workshops /></h3>

        <p class="eventos__fecha">Viernes 28 de Octubre</p>
        <div class="eventos__listado">
            <?php foreach ($eventos['workshops_v'] as $evento) { ?>
                <div class="evento">
                    <p class="evento__hora"><?php echo $evento->hora; ?></p>

                    <div class="evento__informacion">
                        <h4 class="evento__nombre"><?php echo $evento->nombre; ?></h4>

                        <div class="">
                            <p class="evento__informacion"><?php echo $evento->descripcion; ?></p>
                        </div>

                        <div class="evento__auto-info">
                            <picture>
                                <source srcset="img/speakers/<?php echo $evento->ponente->imagen; ?>.webp" type="image/webp">
                                <source srcset="img/speakers/<?php echo $evento->ponente->imagen; ?>.png" type="image/png">
                                <img src="img/speakers/<?php echo $evento->ponente->imagen; ?>.png" alt="Imagen Ponente">
                            </picture>
                        </div>

                        <p class="evento__autor-nombre">
                            <?php echo $evento->ponente->nombre . " " . $evento->ponente->apellido; ?>
                        </p>
                    </div>
                </div>
            <?php } ?>
        </div>

        <p class="eventos__fecha">Sábado 29 de Octubre</p>
        <div class="eventos__listado">
            <?php foreach ($eventos['workshops_s'] as $evento) { ?>
                <div class="evento">
                    <p class="evento__hora"><?php echo $evento->hora; ?></p>

                    <div class="evento__informacion">
                        <h4 class="evento__nombre"><?php echo $evento->nombre; ?></h4>

                        <div class="">
                            <p class="evento__informacion"><?php echo $evento->descripcion; ?></p>
                        </div>

                        <div class="evento__auto-info">
                            <picture>
                                <source srcset="img/speakers/<?php echo $evento->ponente->imagen; ?>.webp" type="image/webp">
                                <source srcset="img/speakers/<?php echo $evento->ponente->imagen; ?>.png" type="image/png">
                                <img src="img/speakers/<?php echo $evento->ponente->imagen; ?>.png" alt="Imagen Ponente">
                            </picture>
                        </div>

                        <p class="evento__autor-nombre">
                            <?php echo $evento->ponente->nombre . " " . $evento->ponente->apellido; ?>
                        </p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</main>
