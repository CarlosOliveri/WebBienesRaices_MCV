<main class="contenedor">
    <h1>Panel de Administración</h1>

    <a href="/propiedades/crear" class="boton boton-verde">Nueva Propiedad</a>
    <a href="/vendedores/crear" class="boton boton-amarillo">Nuevo Vendedor</a>
    <a href="/entradas/crear" class="boton boton-amarillo">Nueva Entrada</a>

    <h2>Propiedades</h2>
    <?php
        if($resultado){
            $mensaje = mostrarNotificacion(intval($resultado));  
            if($mensaje){?>
                <p class="alerta exito"> <?php echo sanitizar($mensaje) ?> </p>     
     <?php } 
        } ?>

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
                            <form method="POST" class="w-100" action="/propiedades/eliminar">
                                <input name="id" type="hidden" value="<?php echo $propiedad->id ?>">
                                <input name="tipo" type="hidden" value="propiedad">
                                <input type="submit"  class="boton-rojo-block" value="Eliminar">
                            </form>
                            <a href="/propiedades/actualizar?id=<?php echo $propiedad->id ?>" class="boton-amarillo-block">Editar</a>
                        </td>
                        </tr>
                <?php } ?>    
            </tbody>
    </table>

    <h3>Vendedores</h3>

    <table class="propiedades">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        //Mostrar los resultados
                        foreach($vendedores as $vendedor ){?>
                            <tr>
                            <td><p><?php echo $vendedor->id ?></p></td>
                            <td><p><?php echo $vendedor->nombre . " " .  $vendedor->apellido ?></p></td>
                            <td><p><?php echo $vendedor->telefono ?></p></td>
                            <td>
                                <form method="POST" class="w-100" action = "/vendedores/eliminar">
                                    <input name="id" type="hidden" value="<?php echo $vendedor->id ?>">
                                    <input name="tipo" type="hidden" value="vendedor">
                                    <input type="submit"  class="boton-rojo-block" value="Eliminar">
                                </form>
                                <a href="/vendedores/actualizar?id=<?php echo $vendedor->id ?>" class="boton-amarillo-block">Editar</a>
                            </td>
                            </tr>
                    <?php } ?>    
                </tbody>
        </table>
</main>