<?php

    namespace Controllers;
    use MVC\Router;
    use Model\Propiedad;
    use PHPMailer\PHPMailer\PHPMailer;

    class PaginasController{

        public static function index(Router $router){

            $propiedades = Propiedad::get(3);
            $inicio = "true";

            $router->render("paginas/index",[
                "propiedades" => $propiedades,
                "inicio" => $inicio,
            ]);
        }

        public static function nosotros(Router $router){

            $router->render("paginas/nosotros",[

            ]);
        }

        public static function propiedades(Router $router){

            $propiedades = Propiedad::all();

            $router->render("paginas/propiedades",[
                "propiedades" => $propiedades,
            ]);
        }

        public static function propiedad(Router $router){
            
            $id = $_GET["id"];
            $propiedad = Propiedad::find($id);
        
            $router->render("paginas/propiedad",[
                "propiedad" => $propiedad,
            ]);
        }

        public static function contacto(Router $router){
            $mensaje = null;

            if($_SERVER["REQUEST_METHOD"] === "POST"){
                $respuesta = $_POST["contacto"];

                $mail = new PHPMailer(true);

                try{
                    $mail->isSMTP();
                    $mail->SMTPAuth   = true;
                    $mail->Host       = 'sandbox.smtp.mailtrap.io';                     //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
                    $mail->Username   = '36925a3db34775';                     //SMTP username
                    $mail->Password   = 'd0a2b9e45403d3';                               //SMTP password
                    $mail->SMTPSecure = "tls";            //Enable implicit TLS encryption
                    $mail->Port       = 2525; 

                    //Recipients
                    $mail->setFrom('admin@bienesraices.com');
                    $mail->addAddress('admin@bienesraices.com', 'bienesraices.com'); 

                    $mail->isHTML(true);                                  //Set email format to HTML
                    $mail->CharSet = "UTF-8";
                    $mail->Subject = 'Tienes un nuevo mensaje';

                    $contenido = "<html>";
                    $contenido .= "<p>Nombre: " . $respuesta['nombre'] . "</p>";

                    if($respuesta['contacto'] == "telefono"){
                        $contenido .= "<p>Prefiere ser contactado por: " . $respuesta['contacto'] . "</p>";
                        $contenido .= "<p>Telefono: " . $respuesta['telefono'] . "</p>";
                        $contenido .= "<p>Fecha de constacto: " . $respuesta['fecha'] . "</p>";
                    $contenido .= "<p>Hora de contacto: " . $respuesta['hora'] . "</p>";

                    }else{
                        $contenido .= "<p>Prefiere ser contactado por: " . $respuesta['contacto'] . "</p>";
                        $contenido .= "<p>Email: " . $respuesta['email'] . "</p>";
                    }

                    $contenido .= "<p>Comprar o vender: " . $respuesta['tipo'] . "</p>";
                    $contenido .= "<p>Precio o Presupuesto: " . $respuesta['precio'] . "</p>";
                    $contenido .= "<p>Mensaje: " . $respuesta['mensaje'] . "</p>";
                    $contenido .= "<html>";

                    $mail->Body = $contenido;

                    if($mail->send()){
                        $mensaje = "mensaje enviado correctamente";
                    }else{
                        $mensaje = "No se pudo enviar el mensaje";
                    }
                }catch(e){
                    debuguear(e);
                }
            }

            $router->render("paginas/contacto",[
                "mensaje" => $mensaje,
            ]);
        }
    
    }
?>