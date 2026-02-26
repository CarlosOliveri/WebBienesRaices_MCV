<main class="contenedor seccion contenido-centrado">
    <h2><?php echo $entrada->titulo ?></h2>
    <div class="img">
        <picture>
            <source srcset="build/img/<?php echo $entrada->imagen ?>.webp" type="image/webp">
            <source srcset="build/img/<?php echo $entrada->imagen ?>.jpg" type="image/jpeg">
            <img loading="lazy" src="build/img/<?php echo $entrada->imagen ?>.jpg" alt="Entrada de blog">
        </picture>
    </div>
    <p class="informacion-meta">Escrito el: <span><?php echo $entrada->fecha ?></span> por: <span><?php echo $entrada->autor ?></span></p>
    <div class="resumen-propiedad">
        <p> <?php echo $entrada->texto ?> </p>
    </div>
</main>
