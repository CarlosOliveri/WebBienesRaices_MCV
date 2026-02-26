<main class="contenedor seccion contenido-centrado">
    <h1>Contacto</h1>
    <div class="img">
        <picture>
            <source srcset="build/img/destacada3.webp" type="image/webp">
            <source srcset="build/img/destacada3.jpg" type="image/jpeg">
            <img src="build/img/destacada3.jpg" alt="Imagen de contacto">
        </picture>
    </div>
    <h2>Llena el formulario de Contacto</h2>

    <?php
        if($mensaje){?>
            <p class="alerta exito"><?php echo $mensaje; ?></p>
    <?php
        }
    ?>
    
    <form action="/contacto" method="POST" class="formulario">
        <fieldset class="">
            <legend>Información Personal</legend>
            <div class="input">
                <label for="nombre">Nombre:</label>
                <input id="nombre" type="text" placeholder="Tu Nombre" name="contacto[nombre]" require>
            </div>

            <div class="input">
                <label for="mensaje">Mensaje:</label>
                <textarea id="mensaje" name="contacto[mensaje]" require></textarea>
            </div>
        </fieldset>

        <fieldset class="">
            <legend>información Propiedad</legend>
            <div class="input">
                <label for="select">Vende o Compra:</label>
                <select id="select" name="contacto[tipo]" require>
                    <option value="" disabled selected>--seleccione--</option>
                    <option value="Vender">Vender</option>
                    <option value="comprar">Comprar</option>
                </select>
            </div>

            <div class="input">
                <label for="presupuesto">Precio o Presupuesto:</label>
                <input id="presupuesto" type="number" placeholder="Tu Precio o Presupuesto" name="contacto[precio]" require>
            </div>
        </fieldset>

        <fieldset class="">
            <legend>Contacto</legend>
            <p>Como desea ser contactado</p>
            <div class="options">
                <div class="opcion">
                    <label for="cell">Teléfono</label>
                    <input class="radio" id="contactar-telefono" type="radio" value="telefono" name="contacto[contacto]" checked require>
                </div>
                <div class="opcion">
                    <label for="mail">E-mail</label>
                    <input class="radio" id="contactar-email" type="radio" value="email" name="contacto[contacto]" require>
                </div>
            </div>

            <div id="contacto">
                <div class="input">
                    <label for="telefono">Numero de eléfono:</label>
                    <input id="telefono" type="tel" placeholder="Tu numero de teléfono" name="contacto[telefono]">
                </div>

                <p>Si eligió Teléfono, elija la fecha y la hora</p>
                <div class="input">
                    <label for="fecha">Fecha:</label>
                    <input type="date" id="fecha" name="contacto[fecha]">
                </div>
                <div class="input">
                    <label for="hora">Hora:</label>
                    <input type="time" id="hora" min="09:00" max="18:00" name="contacto[hora]">
                </div>
            </div>

        </fieldset>

        <button class="boton-verde" type="submit">Enviar</button>
    </form>
</main>