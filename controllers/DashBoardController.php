<?php

namespace Controllers;

use MVC\Router;
use Model\Evento;
use Model\Usuario;
use Model\Registro;

class DashBoardController{

    public static function index(Router $router){

        // Obtener ultimos registros
        $registros = Registro::get(5);
        foreach ($registros as $registro) {
            $registro->usuario = Usuario::find($registro->usuario_id);
        }

        // Calcular los ingresos
        $presenciales = Registro::total('paquete_id', 1);
        $virtuales = Registro::total('paquete_id', 2);

        $ingresos = (($virtuales * 46.05) + ($presenciales * 187.95));

        // Obtener eventos con más y menos lugares disponibles
        $menosDisponibles = Evento::ordenarLimite('disponibles', 'ASC', 5);
        $masDisponibles = Evento::ordenarLimite('disponibles', 'DESC', 5);

        $router->render('admin/dashboard/index',[
            'titulo' => 'Panel de Administración',
            'registros' => $registros,
            'ingresos' => $ingresos,
            'menosDisponibles' => $menosDisponibles,
            'masDisponibles' => $masDisponibles
        ]);
    }
}
