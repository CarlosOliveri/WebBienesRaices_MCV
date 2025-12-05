<main class="contenedor">
    <h1>Panel de Administración</h1>

    <h2>Propiedades</h2>
    <?php
        if($resultado){
        $mensaje = mostrarNotificacion(intval($resultado));  
        if($mensaje){?>
            <p class="alerta exito"> <?php echo sanitizar($mensaje) ?> </p>     
        <?php } 
        } ?>

    <a href="/propiedades/crear" class="boton boton-verde">Nueva Propiedad</a>
    <a href="/vendedores/crear" class="boton boton-amarillo">Nuevo Vendedor</a>

    <table class="propiedades">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Imagen</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    //Mostrar los resultados
                    foreach($propiedades as $propiedad ){?>
                        <tr>
                        <td><p><?php echo $propiedad->id ?></p></td>
                        <td><p><?php echo $propiedad->titulo ?></p></td>
                        <td><img src="/imagenes/<?php echo $propiedad->imagen ?>" class="imagen-tabla" alt="Casa en la playa"></td>
                        <td><p>$ <?php echo $propiedad->precio ?></p></td>
                        <td>
                            <form method="POST" class="w-100">
                                <input name="id" type="hidden" value="<?php echo $propiedad->id ?>">
                                <input name="tipo" type="hidden" value="propiedad">
                                <input type="submit"  class="boton-rojo-block" value="Eliminar">
                            </form>
                            <a href="/admin/propiedades/actualizar.php?id=<?php echo $propiedad->id ?>" class="boton-amarillo-block">Editar</a>
                        </td>
                        </tr>
                <?php } ?>    
            </tbody>
    </table>
</main>