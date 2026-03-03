<main class="devwebcamp">
    <h2 class="devwebcamp__heading"><?php echo $titulo; ?></h2>
    <p class="devwebcamp__descripcion">Conoce la conferencia más importante de Latinoamérica</p>

    <div class="devwebcamp__grid">
        <div <?php aos_animacion(); ?> class="devwebcamp__imagen">
            <picture>
                <source srcset="build/img/sobre_devwebcamp.avif" type="image/avif">
                <source srcset="build/img/sobre_devwebcamp.webp" type="image/webp">
                <img loading="lazy" width="200" height="300" src="build/img/sobre_devwebcamp.jpg" alt="Imagen Devwebcamp">
            </picture>
        </div>

        <div class="devwebcamp__contenido">
            <p <?php aos_animacion(); ?> class="devwebcamp__texto">Lorem ipsum dolor sit amet consectetur adipisicing elit. Reiciendis, quod? Et, quaerat? Velit iusto omnis itaque, dicta incidunt eligendi voluptatem odit facilis, quos non ea vero beatae optio eos aut.</p>

            <p <?php aos_animacion(); ?> class="devwebcamp__texto">Recusandae perspiciatis repellat rerum voluptatem consequuntur dolor sed officia reprehenderit obcaecati cum molestiae ullam quisquam, provident commodi. Ad veniam odio ut rem totam adipisci ducimus voluptates quae maiores? Eos, perspiciatis?</p>
        </div>
    </div>
</main>
