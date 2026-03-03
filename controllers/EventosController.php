<?php

namespace Controllers;

use Model\Dia;
use Model\Hora;
use MVC\Router;
use Model\Evento;
use Model\Categoria;
use Classes\Paginacion;
use Model\Ponente;

class EventosController
{

    public static function index(Router $router){
        if (!is_admin()) header('Location: /login');
        $pagina_actual = $_GET['page'];
        $pagina_actual = filter_var($pagina_actual, FILTER_VALIDATE_INT);
        if(!$pagina_actual || $pagina_actual < 1){
            header('Location: /admin/eventos?page=1');
        }

        $por_pagina = 10;
        $total_eventos = Evento::total();
        $eventos = null;
        $paginacion = null;

        // Si no hay eventos omitimos el siguiente código
        if($total_eventos != 0) {
            $paginacion = new Paginacion($pagina_actual, $por_pagina, $total_eventos);
            $eventos = Evento::paginar($por_pagina, $paginacion->offset());

            $idPonentes = []; // Array para guardar los id de los ponentes de cada evento

            // Diccionario de datos
            $categoria = array(
                "1" => "Conferencia",
                "2" => "Workshop",
            );
            $dia = array(
                "1" => "Viernes",
                "2" => "Sabado",
            );
            $hora = [
                "1" => "10:00 - 10:55",
                "2" => "11:00 - 11:55",
                "3" => "12:00 - 12:55",
                "4" => "13:00 - 13:55",
                "5" => "16:00 - 16:55",
                "6" => "17:00 - 17:55",
                "7" => "18:00 - 18:55",
                "8" => "19:00 - 19:55",
            ];

            // Remplazamos los id's por los valores del diccionario y almacenamos los id's de los ponentes
            foreach($eventos as $evento){
                $evento->categoria_id = $categoria[$evento->categoria_id];
                $evento->dia_id = $dia[$evento->dia_id];
                $evento->hora_id = $hora[$evento->hora_id];
                $idPonentes[] = $evento->ponente_id;
            }

            // Diccionario de ponentes
            $ponentes = Ponente::whereArrayColumnas(['id,nombre'], $idPonentes);
            $ponentes = array_column($ponentes, 'nombre', 'id'); // Array con los id de los ponentes como llaves y el nombre como valor

            // Remplazamos los id's de los ponentes por los nombres
            foreach($eventos as $evento){
                $evento->ponente_id = $ponentes[$evento->ponente_id];
            }
        }

        $router->render('admin/eventos/index', [
            'titulo' => 'Conferencias y Workshops',
            'eventos' => $eventos,
            'paginacion' => $paginacion != null ? $paginacion->paginacion() : null,
        ]);
    }

    public static function crear(Router $router){
        if (!is_admin()) header('Location: /login');

        $alertas = [];

        $categorias = Categoria::all('ASC');
        $dias = Dia::all('ASC');
        $horas = Hora::all('ASC');

        $evento = new Evento;

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $evento->sincronizar($_POST);

            $alertas = $evento->validar();

            if(empty($alertas)){
                $resultado = $evento->guardar();

                if($resultado){
                    header('Location: /admin/eventos');
                }
            }
        }

        $router->render('admin/eventos/crear', [
            'titulo' => 'Registrar Evento',
            'alertas' => $alertas,
            'categorias' => $categorias,
            'dias' => $dias,
            'horas' => $horas,
            'evento' => $evento
        ]);
    }

    public static function editar($router) {
        if (!is_admin()) header('Location: /login');

        $id = $_GET['id'];
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) header('Location: /admin/eventos');

        $evento = Evento::find($id);
        if(!$evento) header('Location: /admin/eventos');

        $nombrePonente = Ponente::find($evento->ponente_id);
        $evento->nombrePonente = trim($nombrePonente->nombre) . ' ' . trim($nombrePonente->apellido);


        $alertas = [];

        $categorias = Categoria::all('ASC');
        $dias = Dia::all('ASC');
        $horas = Hora::all('ASC');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $evento->sincronizar($_POST);

            $alertas = $evento->validar();

            if (empty($alertas)) {
                $resultado = $evento->guardar();

                if ($resultado) {
                    header('Location: /admin/eventos');
                }
            }
        }

        $router->render('admin/eventos/editar', [
            'titulo' => 'Editar Evento',
            'alertas' => $alertas,
            'evento' => $evento,
            'categorias' => $categorias,
            'dias' => $dias,
            'horas' => $horas,
        ]);
    }

    public static function eliminar() {
        if (!is_admin()) header('Location: /login');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $id = filter_var($id, FILTER_VALIDATE_INT);
            if ($id) {
                $evento = Evento::find($id);
                $resultado = $evento->eliminar();
                if ($resultado) {
                    header('Location: /admin/eventos');
                }
            }
        }
    }
}
