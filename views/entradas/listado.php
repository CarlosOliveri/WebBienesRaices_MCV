<main class="contenedor seccion contenido-centrado">
    <?php

        if($entradas){
            foreach($entradas as $entrada){?>
                <article class="entrada-blog">
                    <div class="imagen">
                        <picture>
                            <source srcset="build/img/<?php echo $entrada->imagen ?>.webp" type="image/webp">
                            <source srcset="build/img/<?php echo $entrada->imagen ?>.jpg" type="image/jpeg">
                            <img loading="lazy" src="build/img/<?php echo $entrada->imagen ?>.jpg" alt="Entrada de blog">
                        </picture>
                    </div>
                    <div class="texto-entrada">
                        <a href="/entrada?id=<?php echo $entrada->id ?>">
                            <h4><?php echo $entrada->titulo ?></h4>
                            <p>Escrito el: <span><?php echo $entrada->fecha ?></span> por: <span><?php echo $entrada->autor ?></span></p>
                            <p><?php echo $entrada->descripcion ?></p>
                        </a>
                    </div>
                </article>
        <?php
            }
        ?>
    <?php
        }else{?>
            <h3>No hay entradas en este momento</h3>

    <?php
        }
    ?>
</main>