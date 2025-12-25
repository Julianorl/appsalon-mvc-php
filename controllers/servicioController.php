<?php

namespace Controllers;


use MVC\Router;
use Model\Servicios;


class servicioController
{
    public static function index(Router $router)
    {
        session_start();
        isAdmin();  //verifica que sea admin la sesion activa con la funcion
       

        $servicios=Servicios::all();

        $router->render('servicios/index', [
            'nombre' => $_SESSION['nombre'],
            'servicios'=> $servicios
        ]);
    }

    public static function crear(Router $router)
    {
        session_start();
        isAdmin();  //verifica que sea admin la sesion activa con la funcion

        $servicio = new Servicios;
        $alertas=[];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $servicio->sincronizar($_POST);
            $alertas = $servicio->validar();

            if(empty($alertas)){
                $servicio->guardar();
                header('Location: /servicios');
            }
           
        }
        $router->render('servicios/crear', [
            'nombre' => $_SESSION['nombre'],
            'servicio'=> $servicio,
            'alertas'=> $alertas
        ]);
    }
    public static function actualizar(Router $router)
    {
        session_start();
        isAdmin();  //verifica que sea admin la sesion activa con la funcion
        
       
        if(!is_numeric ($_GET['id'])) return;     
        $servicio = Servicios::find($_GET['id']);
        $alertas=[];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $servicio->sincronizar($_POST);
            $alertas = $servicio->validar();
            if(empty($alertas)){
                $servicio->guardar();
                header('Location: /servicios');
            }
        }
        $router->render('servicios/actualizar', [
            'nombre' => $_SESSION['nombre'],
            'servicio'=> $servicio,
            'alertas'=> $alertas
        ]);
    }

    public static function eliminar()
    {   
        session_start();
        isAdmin();  //verifica que sea admin la sesion activa con la funcion
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $servicio = Servicios::find($id);
            $servicio->eliminar();
            header('Location: /servicios');            
        }

        
    }
}
