<?php

namespace Controllers;

use Model\AdminCita;
use MVC\Router;

class adminControllers
{

    public static function index(Router $router)
    {
        session_start();

        //Validar que sea admin
        isAdmin();

       

        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $fechas = explode('-', $fecha);

        if (!checkdate($fechas[1], $fechas[2], $fechas[0])) {
            header('Location: /404');
        }       

        //Consultar la base de datos
        $consulta = "SELECT citas.id, citas.hora, CONCAT( usuario.nombre, ' ', usuario.apellido) AS cliente, ";
        $consulta .= " usuario.telefono, servicios.nombre AS servicio, servicios.precio ";
        $consulta .= " FROM citas ";
        $consulta .= " LEFT OUTER JOIN usuario ";
        $consulta .= " ON citas.usuarioId = usuario.id ";
        $consulta .= " LEFT OUTER JOIN citasservicios ";
        $consulta .= " ON citasservicios.citaId = citas.id ";
        $consulta .= " LEFT OUTER JOIN servicios ";
        $consulta .= " ON citasservicios.servicioId = servicios.id ";
        $consulta .= " where fecha = '{$fecha}' ";

        $citas = AdminCita::SQL($consulta);



        $router->render('admin/index', [
            'nombre' => $_SESSION['nombre'],
            'citas' => $citas,
            'fecha' => $fecha
        ]);
    }
}
