<?php
    namespace Controllers;
    use MVC\Router;
    use Model\Propiedad;
    use Model\Vendedor;
    use Intervention\Image\ImageManagerStatic as Image;

    class PropiedadController{
        public static function index(Router $router){

            $propiedades = Propiedad::all();
            $resultado = null;

            $router->render("propiedades/admin",[
                'propiedades' => $propiedades,
                'resultado' => $resultado,
            ]);
        }
        
        public static function crear(Router $router){
            
            $propiedad = new Propiedad();
            $vendedores = Vendedor::all();
            $errores = Propiedad::getErrores();

            if($_SERVER['REQUEST_METHOD'] === "POST"){
                $propiedad = new Propiedad($_POST['propiedad']);

                //generar nombre único
                $nombreImagen = md5( uniqid(rand(),true)) . ".jpg";
                if($_FILES['propiedad']['tmp_name']['imagen']){
                    //$manager = new Image(Driver::class);
                    //$imagen = $manager->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(800,600);
                    //$propiedad->setImagen($nombreImagen);
                    $imagen = Image::make($_FILES['propiedad']['tmp_name']['imagen'])->fit(800,600);
                    $propiedad->setImagen($nombreImagen);
                }

                $errores = $propiedad->validar();

                if(empty($errores)){

                    if(!is_dir(CARPETA_IMAGENES)){
                        mkdir(CARPETA_IMAGENES);
                    }

                    //guarda la imagen en el servidor
                    $imagen->save(CARPETA_IMAGENES . $nombreImagen);

                    //guardar en la base de datos
                    $propiedad->guardar();

                }

            }  

            $router->render("propiedades/crear",[
                "propiedad" => $propiedad,
                "vendedores" => $vendedores,
                "errores" => $errores,
            ]);
        }

        public static function actualizar(){
            echo "actualizar";
        }
    }

?>
