<?php

namespace Model;



class usuario extends ActiveRecord{
    //base de datos
    protected static $tabla = 'usuario';
    protected static $columnasDB = ['id', 'nombre','apellido', 'email','telefono','password', 'token', 'confirmado','admin'];

    //atributos
    public $id;
    public $nombre;
    public $apellido;
    public $email;
    public $telefono;
    public $password;
    public $token;
    public $confirmado;
    public $admin;

    public function __construct($args = []){
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->token = $args['token'] ?? null;
        $this->confirmado = $args['confirmado'] ?? '0';
        $this->admin = $args['admin'] ?? '0';

    }

    //Mensajes de validacion para la creacion de una cuenta
    public function validarnuevacuenta(){
        if(!$this->nombre){
            self::$alertas['error'][] = 'El nombre es obligatorio';
        }
        if(!$this->apellido){
            self::$alertas['error'][] = 'El apellido es obligatorio';
        }
        if(!$this->telefono){
            self::$alertas['error'][] = 'El telefono es obligatorio';
        }
        if(!$this->email){
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        if(!$this->password){
            self::$alertas['error'][] = 'El password es obligatorio';
        }
        if(strlen($this->password) < 6 ){
            self::$alertas['error'][] = 'El password debe tener al menos 6 caracteres';
        }
        
        return self::$alertas;
    }

    //Mensajes de validacion para el login
    public function validarLogin(){
        if(!$this->email){
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        if(!$this->password){
            self::$alertas['error'][] = 'El password es obligatorio';
        }
        
        return self::$alertas;
    }

    public function validarEmail(){
        if(!$this->email){
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        
        return self::$alertas;
    }

    public function validarPassword(){
        if(!$this->password){
            self::$alertas['error'][] = 'El password es obligatorio';
        }
        if(strlen($this->password) < 6 ){
            self::$alertas['error'][] = 'El password debe tener al menos 6 caracteres';
        }
        
        return self::$alertas;
    }

    //Revisar su el usuario ya existe
    public function existeUsuario(){
        $query = "SELECT * FROM " . self::$tabla . " WHERE email = '" . $this->email . "' LIMIT 1";
        $resultado = self::$db->query($query);
        
        
        if($resultado){
            self::$alertas['error'][] = 'El usuario ya existe';
        }
        return $resultado;
    }

    public function hashPassword(){
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }

    public function crearToquen(){
        $this->token = uniqid();
    }

    public function validarpasswordAndVerificado($password){
        $resultado = password_verify($password, $this->password);
    

        if(!$resultado||!$this->confirmado){
            self::$alertas['error'][] = 'El usuario no esta confirmado o el password es incorrecto';
        }else{
            
           return $resultado;
    }

   }
}