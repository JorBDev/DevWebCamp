<main class="auth">
    <h2 class="auth__heading"><?php echo $titulo; ?></h2>
    <p class="auth__texto">Ingresa tu Nuevo Password</p>

    <?php
        require_once __DIR__ . '/../templates/alertas.php';

    if($token_valido) {
    ?>
        <form class="formulario" method="POST">
            <div class="formulario__campo">
                <label class="formulario__label" for="password">Password</label>
                <input
                    type="password"
                    class="formulario__input"
                    placeholder="Tu Password nuevo"
                    id="password"
                    name="password"
                />
            </div>
            <input type="submit" class="formulario__submit" value="Guardar Password">
        </form>
    <?php } ?>

    <div class="acciones">
        <a href="/login" class="acciones__enlace">¿Ya tienes cuenta? Inicia Sesión</a>
        <a href="/registro" class="acciones__enlace">¿Aún no tienes una cuenta? Obtener una</a>
    </div>
</main>
