<fieldset>
    <legend>Entrada</legend>
    <div class="input">
        <label for="titulo">Titulo:</label>
        <input type="text" name="entrada[titulo]" id="titulo" placeholder="Titulo de la Entrada" value="<?php echo sanitizar($entrada->titulo); ?>">
    </div>

    <div class="input">
        <label for="autor">Autor:</label>
        <input type="text" name="entrada[autor]" id="autor" placeholder="Autor de la entrada" value="<?php echo sanitizar($entrada->autor); ?>">
    </div>

    <div class="input">
        <label for="imagen">Imagen de la entrada:</label>
        <input accept="image/jpeg image/png" type="file" name="entrada[imagen]" id="imagen" >

        <?php if($entrada->imagen){ ?>
                <img src=" /imagenes/<?php echo $entrada->imagen ?>" class="imagen-small" alt="Imagen  Propiedad">
        <?php } ?>

    </div>

    <div class="input">
        <label for="descripcion">Descripción:</label>
        <textarea name="entrada[descripcion]" id="descripcion"><?php echo sanitizar($entrada->descripcion); ?></textarea>
    </div>

    <div class="input">
        <label for="detalles">Detalles:</label>
        <textarea name="entrada[texto]" id="detalles"><?php echo sanitizar($entrada->texto); ?></textarea>
    </div>
</fieldset>