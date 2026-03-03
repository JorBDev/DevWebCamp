<?php

namespace Controllers;

use MVC\Router;
use Model\Usuario;
use Model\Registro;
use Classes\Paginacion;

class RegistradosController
{

    public static function index(Router $router){
        if (!is_admin()) {
            header('Location: /login');
            die();
        }

        $pagina_actual = $_GET['page'] ?? 1;
        $pagina_actual = filter_var($pagina_actual, FILTER_VALIDATE_INT);
        if (!$pagina_actual || $pagina_actual < 1) {
            header('Location: /admin/registrados?page=1');
            die();
        }

        $registros_por_pagina = 10;
        $total_registros = Registro::total();
        $paginacion = new Paginacion($pagina_actual, $registros_por_pagina, $total_registros);

        if ($paginacion->total_paginas() < $pagina_actual) {
            header('Location: /admin/registrados?page=1');
            die();
        }

        //Diccionario paquete
        $paquete = [
            '1' => 'Presencial',
            '2' => 'Virtual',
            '3' => 'Gratis'
        ];
        $registros = Registro::paginar($registros_por_pagina, $paginacion->offset());

        foreach ($registros as $registro) {
            $registro->usuario = Usuario::find($registro->usuario_id);
            $registro->paquete = $paquete[$registro->paquete_id];
        }

        // debuguear($registros);
        $router->render('admin/registrados/index', [
            'titulo' => 'Usuarios Registrados',
            'registros' => $registros,
            'paginacion' => $paginacion->paginacion()
        ]);
    }
}
