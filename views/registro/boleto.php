<main class="pagina">
    <h2 class="pagina__heading"><?php echo $titulo; ?></h2>
    <p class="pagina__descripcion">Tu Boleto - Te recomendamos almacenarlo, puedes compartirlo en redes sociales.</p>

    <div class="boleto-virtual">
        <div class="boleto boleto--<?php echo strtolower($boleto['paquete']); ?> boleto--acceso">
            <div class="boleto__contenido">
                <h4 class="boleto__logo">&#60;DevWebCamp /></h4>
                <p class="boleto__plan"><?php echo $boleto['paquete']; ?></p>
                <p class="boleto__usuario"><?php echo $boleto['usuario']; ?></p>
            </div>

            <p class="boleto__codigo"><?php echo '#' . $boleto['token']; ?></p>
        </div>
    </div>
</main>
