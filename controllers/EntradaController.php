<?php
namespace Controllers;
use MVC\Router;
use Model\Entrada;
use Intervention\Image\ImageManagerStatic as Image;

class EntradaController{

    public static function blog(Router $router){
        $entradas =  Entrada::all();

        foreach($entradas as $entrada){
            $entrada->imagen = pathinfo($entrada->imagen, PATHINFO_FILENAME);
        }

        $router->render("entradas/blog",[
            "entradas" => $entradas,
        ]);
    }

    public static function mostrar(Router $router){
        $id = $_GET["id"];
        $entrada = Entrada::find($id);

        $entrada->imagen = pathinfo($entrada->imagen, PATHINFO_FILENAME);

        $router->render("entradas/entrada",[
            "entrada" => $entrada,
        ]);
    }

    public static function crear(Router $router){

        $entrada = new Entrada();
        $errores = Entrada::getErrores();

        if($_SERVER["REQUEST_METHOD"] === "POST"){

            $entrada = new Entrada($_POST["entrada"]);

            //generar nombre único
            $nombreImagen = md5( uniqid(rand(),true)) . ".jpg";
            
            if($_FILES['entrada']['tmp_name']['imagen']){
                $imagen = Image::make($_FILES['entrada']['tmp_name']['imagen'])->fit(800,600);
                $entrada->setImagen($nombreImagen);
            }

            $errores = $entrada->validar();

            if(empty($errores)){

                if(!is_dir(CARPETA_IMAGENES)){
                    mkdir(CARPETA_IMAGENES);
                }

                //guarda la imagen en el servidor
                $imagen->save(CARPETA_IMAGENES . $nombreImagen);

                //guardar en la base de datos
                $entrada->guardar();

            }

        }

        $router->render("entradas/crear",[
            "entrada" => $entrada,
            "errores" => $errores,
        ]);

    }

    public static function eliminar(Router $router){

    }

    public static function editar(Router $router){

    }


}
?>