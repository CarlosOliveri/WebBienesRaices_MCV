<?php
namespace Model;

class Entrada extends ActiveRecord{

    protected static $columnDb = ['id','titulo','fecha','autor','descripcion','texto', "imagen"];
    protected static $tabla = 'entradas';

    public $id;
    public $imagen;
    public $titulo;
    public $autor;
    public $fecha;
    public $descripcion;
    public $texto;

    public function __construct($args = []){
        $this->id = $args['id'] ?? null;
        $this->titulo = $args["titulo"] ?? '';
        $this->autor = $args["autor"] ?? '';
        $this->descripcion = $args["descripcion"] ?? '';
        $this->texto = $args["texto"] ?? '';
        $this->imagen = $args["imagen"] ?? '';
        $this->fecha = $args["fecha"] ?? date('Y-m-d H:i:s');
    }

    public function validar(){
        //validación de errores
        if(!$this->titulo){
            self::$errores [] = "Debes añadir un titulo";
        }
        if(!$this->autor){
            self::$errores [] = "Debes añadir un autor";
        }
        if(!$this->descripcion){
            self::$errores [] = "Debes añadir una descripcion de al menos 40 caracteres";
        }
        if(!$this->texto){
            self::$errores [] = "Debes añadir texto en el contenido de la entrada";
        }
        if(!$this->imagen){
            self::$errores [] = "Debes añadir una imagen para la nueva entrada";
        }
        return self::$errores;
    }
}

?>