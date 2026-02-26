document.addEventListener('DOMContentLoaded',function(){

    eventListeners();
    darkMode();
})

function darkMode(){
    const prefiereDarkMode = window.matchMedia('(prefers-color-scheme:dark)');
    prefiereDarkMode.matches ? document.body.classList.add('dark-mode') : document.body.classList.remove('dark-mode');

    prefiereDarkMode.addEventListener('change', function(){
        prefiereDarkMode.matches ? document.body.classList.add('dark-mode') : document.body.classList.remove('dark-mode');
    });

    const botonDarkMode = document.querySelector('.dark-mode-boton');

    botonDarkMode.addEventListener('click', function(){
        document.body.classList.toggle('dark-mode');
    })
}

function eventListeners() {
    try{
        const menuHamburg = document.querySelector(".mobile-menu");

        menuHamburg.addEventListener('click', menuResponsive);
    }catch{
        console.log("no se encontro la hamburguesa");
    }

    const tipoContacto = document.querySelectorAll('input[name="contacto[contacto]"]');
    tipoContacto.forEach(element => {
        element.addEventListener("click",(e)=>{
            const divConstacto = document.querySelector("#contacto");

            if(e.target.value == "telefono"){
                divConstacto.innerHTML = `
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
                `;   
            }else{
                divConstacto.innerHTML = `
                    <div class="input">
                        <label for="email">E-mail:</label>
                        <input id="email" type="email" placeholder="Tu correo electrónico" name="contacto[email]" require>
                    </div>
                `;       
            }
        });    
    });

}

function menuResponsive(){
    const navegacion = document.querySelector(".navegacion");
    console.log("menu responsive");
    navegacion.classList.toggle("mostrar");
}


