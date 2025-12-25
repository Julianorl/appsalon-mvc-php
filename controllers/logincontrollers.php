<?php

namespace Controllers;

use MVC\Router;
use Model\usuario;
use Classes\Email;

class logincontrollers{
    public static function login(Router $router){
       $alertas = []; 

       $auth = new usuario();

       if($_SERVER['REQUEST_METHOD']=== 'POST'){
           $auth = new usuario($_POST);
           
              $alertas = $auth->validarLogin();
            
               if(empty($alertas)){
                //Consultar si el usuario existe
                $usuario = usuario::where('email', $auth->email);
                
                if($usuario){
                    //Verificar el password
                    if($usuario->validarpasswordAndVerificado($auth->password )){
                        //Autenticar Usuario
                        session_start();
                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre . " " . $usuario->apellido;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;

                        //redireccionar al usuario
                        if($usuario->admin === "1"){
                            $_SESSION['admin'] = $usuario->admin ?? null;
                            
                            header('Location: /admin');
                        }else{
                            header('Location: /cita');
                        }              
                        debuguear($_SESSION);                         
                    }
                    
                }
                else{
                    usuario::setAlerta('error', 'El usuario no existe');       
                }  
            }      
       }
       
       $alertas = usuario::getAlertas();
       $router->render('auth/login',[
            'alertas' => $alertas,
            'auth' => $auth

           
        ]);
       
        
    }
    public static function logout(){
        session_start();

        $_SESSION = [];
        
        header('location: /');
    }
    public static function olvide(Router $router) {
        
        $alertas = [];
        
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $auth = new usuario($_POST);
            $alertas = $auth->validarEmail();
            
                if(empty($alertas)){
                    //Buscar el usuario
                    $usuario = Usuario::where('email', $auth->email);
                    
                    if($usuario && $usuario->confirmado === "1"){
                        //Generar un nuevo token
                        $usuario->crearToquen();
                        $usuario->guardar();

                        //Enviar el email
                        $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                        $email = $email->enviarInstrucciones();
                        
                       
                        //Alerta Exito
                        Usuario::setAlerta('exito', 'Hemos enviado las instrucciones a tu email');
                        $alertas = usuario::getAlertas();


                        
                    }else{
                        usuario::setAlerta('error', 'El usuario no existe o no esta confirmado');
                        $alertas = usuario::getAlertas();
                    }
                }

        }

        $router->render('auth/olvide-password',[
            'alertas' => $alertas
        ]);
        
    }

    public static function crear(Router $router){
        $usuario = new usuario($_POST);
        //Alertas vacias
        $alertas=[];
        if($_SERVER['REQUEST_METHOD'] ==='POST'){
            $usuario->sincronizar($_POST);           
            $alertas=$usuario->validarnuevacuenta();  
          
            //Revisar que alertas este vacio
            if(empty($alertas)){
            
                //Veridicar que el usuario no exista
                $resultado= $usuario->existeUsuario();
        
                if($resultado->num_rows){
                    $alertas=usuario::getAlertas();
                 }else{
                    //Hashear el password
                    $usuario->hashPassword();  
                    
                    //Generar token
                    $usuario->crearToquen();                    

                    //Enviar el email
                    $email= new Email($usuario->email,$usuario->nombre,$usuario->token);
                    $email->enviarConfirmacion();

                   
                    
                    //Crear el usuario
                    $resultado=$usuario->guardar();
                    
                    if($resultado){
                        echo "Usuario creado correctamente";
                        header('location: /mensaje');
                     
                    }
                 }
                       
        }}
        $router->render('auth/crear-cuenta',[
            'usuario' => $usuario,
            'alertas' => $alertas        
        ]);
        
    }

    public static function mensaje(Router $router){
        
        $router->render('auth/mensaje',[]);

    }

    public static function confirmar(Router $router){
        $alertas=[];
        $token = s($_GET['token']);
       
        $usuario=usuario::where('token', $token);
        
        if(empty($usuario)){
            //Mostrar mensaje de error
            usuario::setAlerta('error', 'Token no valido');
                      
        }
        else{      
            //modificar a usuario confirmado
            $usuario->confirmado = "1" ;
            $usuario->token = null;
            $usuario->guardar();
            usuario::setAlerta('exito', 'Cuenta confirmada correctamente');
            
        }
        $alertas=usuario::getAlertas();

        $router->render('auth/confirmar-cuenta',[
            'alertas' => $alertas

           
        ]);
    }

    public static function recuperar(Router $router){
        $alertas = [];
        $error = false;
        $token = s($_GET['token']);
        
        //Buscar el usuario por token
        $usuario = usuario::where('token', $token);

        if(empty($usuario)){
            //Mostrar mensaje de error
            usuario::setAlerta('error', 'Token no valido');
            $error = true;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            //Leer el nuevo password
            $password = new usuario($_POST);
            $alertas = $password->validarPassword();

            if(empty($alertas)){
                $usuario->password =  null;                

                $usuario->password = $password->password;
                $usuario->hashPassword();
                $usuario->token = null; //Eliminar el token

                $resultado = $usuario->guardar();
                if($resultado){
                    //Mostrar mensaje de exito
                    usuario::setAlerta('exito', 'Password modificado correctamente');
                    header('Location: /');
                }
                
            }
        }

        $alertas = usuario::getAlertas();
  

        $router->render('auth/recuperar-password',[

            'alertas' => $alertas,
            'error' => $error,

        ]);
    }
}
