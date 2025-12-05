<main class="contenedor">
        <h1>Crear</h1>

        <?php
            foreach($errores as $error){?>
                <div class="alerta error">
                    <?php echo $error; ?>
                </div>
            <?php
                }
            ?>

        <form class="formulario" method="POST" action="">
        <?php
            include __DIR__ . "/formulario.php";
        ?>
        <input type="submit" value="Crear propiedad" class="boton boton-verde">   
        </form>
</main>