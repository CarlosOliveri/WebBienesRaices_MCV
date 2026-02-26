<fieldset>
    <legend>Información Personal</legend>
    <div class="input">
        <label for="nombre">Nombre:</label>
        <input type="text" name="vendedor[nombre]" id="nombre" placeholder="Nombre del Vendedor/a" value="<?php echo sanitizar($vendedor->nombre); ?>">
    </div>

    <div class="input">
        <label for="apellido">Apellido:</label>
        <input type="text" name="vendedor[apellido]" id="apellido" placeholder="Apellido del vendedor" value="<?php echo sanitizar($vendedor->apellido); ?>">
    </div>

    <div class="input">
        <label for="Telefono">Telefono:</label>
        <input type="text" name="vendedor[telefono]" id="telefono" placeholder="Telefono del vendedor" value="<?php echo sanitizar($vendedor->telefono); ?>">
    </div>
</fieldset>