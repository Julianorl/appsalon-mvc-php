<?php

namespace Controllers;

use Model\Cita;
use Model\Servicios;
use Model\citaServicio;

class APIcontrollers
{

    public  static function index()
    {
        $servicios = Servicios::all();
        echo json_encode($servicios);
    }

    public static function guardar()
    {
        //almacenar la cita y devolver una id
        $cita = new Cita($_POST);
        $resultado = $cita->guardar();

       
        $id = $resultado['id'];

        // //almacenar los servicios con la citaid
        $idservicios = explode(",", $_POST['servicios']);

        foreach ($idservicios as $idservicio) {
            $args = [
                'citaid' => $id,
                'servicioid' => $idservicio
            ];

            $citaServicio = new CitaServicio($args);
            $citaServicio->guardar();
        }

        // $resultado = [
        //     'servicios' => $idservicios
        // ];


        echo json_encode(['resultado' => $resultado]);
    }
    public static function eliminar() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $cita = Cita::find($id);
            $cita->eliminar();
            header('Location:' . $_SERVER['HTTP_REFERER']);
        }
    }
}
