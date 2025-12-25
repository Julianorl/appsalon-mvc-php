<?php

namespace Model;

use Model\ActiveRecord;

class Servicios extends ActiveRecord
{

    protected static $tabla = 'servicios';
    protected static $columnasDB = ['id', 'nombre', 'precio'];

    public $id;
    public $nombre;
    public $precio;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->precio = $args['precio'] ?? '';
    }

    public function validar(){
        if(!$this->nombre){
            self::$alertas['error'][]='El nombre es necesario';
        }
        if(!$this->precio){
            self::$alertas['error'][]='El precio es necesario';
        }
        if($this->precio<10000){
            self::$alertas['error'][]='El precio debe ser mayor a $10.000';
        }
        if(!is_numeric($this->precio)){
            self::$alertas['error'][]='El formato de precio es incorrecto';
        }

        return self::$alertas;
    }
}
