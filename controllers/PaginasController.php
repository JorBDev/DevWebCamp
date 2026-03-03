<?php

namespace Controllers;
use MVC\Router;
use Model\Evento;
use Model\Ponente;

class PaginasController {
    public static function index(Router $router) {
        $eventos = Evento::ordenar('hora_id', 'ASC');
        $eventos_formateados = PaginasController::formatearEventos($eventos);

        // Obtener el total de cada bloque
        $ponentesTotal = Ponente::total();
        $conferenciasTotal = Evento::total('categoria_id', 1);
        $workshopsTotal = Evento::total('categoria_id', 2);

        // Obtener todos los ponentes
        $ponentes = Ponente::all();

        $router->render('paginas/index', [
            'titulo' => 'Inicio',
            'eventos' => $eventos_formateados,
            'ponentesTotal' => $ponentesTotal,
            'conferenciasTotal' => $conferenciasTotal,
            'workshopsTotal' => $workshopsTotal,
            'ponentes' => $ponentes
        ]);
    }
    public static function evento(Router $router) {


        $router->render('paginas/devwebcamp', [
            'titulo' => 'Sobre WebDevCamp'
        ]);
    }
    public static function paquetes(Router $router) {


        $router->render('paginas/paquetes', [
            'titulo' => 'Paquetes WebDevCamp'
        ]);
    }
    public static function conferencias(Router $router) {

        $eventos = Evento::ordenar('hora_id','ASC');
        $eventos_formateados = PaginasController::formatearEventos($eventos);

        $router->render('paginas/conferencias', [
            'titulo' => 'Conferencias y Workshops',
            'eventos' => $eventos_formateados
        ]);
    }

    public static function error(Router $router) {

        $router->render('paginas/error', [
            'titulo' => 'Página no encontrada',
        ]);
    }

    // Funcion para formatear los eventos
    public static function formatearEventos($eventos) {

        $eventos_formateados = [];
        $evento_formateado = [
            'id' => '',
            'titulo' => '',
            'dia' => '',
            'hora' => '',
            'categoria' => '',
            'descripcion' => '',
            'disponibles' => '',
            'ponente' => [
                'nombre' => '',
                'apellido' => '',
                'imagen' => ''
            ]
        ];
        // Diccionario horas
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

        // Objeto para formatear los eventos
        $ifCategoriaDia = [
            '1' => [
                '1' => function ($evento_formateado) {
                    $evento_formateado['categoria'] = "Conferencia";
                    $evento_formateado['dia'] = "Viernes";
                    $nombreArray = "conferencias_v";
                    return [$nombreArray, $evento_formateado];
                },
                '2' => function ($evento_formateado) {
                    $evento_formateado['categoria'] = "Conferencia";
                    $evento_formateado['dia'] = "Sábado";
                    $nombreArray = "conferencias_s";
                    return [$nombreArray, $evento_formateado];
                },
            ],
            '2' => [
                '1' => function ($evento_formateado) {
                    $evento_formateado['categoria'] = "Workshop";
                    $evento_formateado['dia'] = "Viernes";
                    $nombreArray = "workshops_v";
                    return [$nombreArray, $evento_formateado];
                },
                '2' => function ($evento_formateado) {
                    $evento_formateado['categoria'] = "Workshop";
                    $evento_formateado['dia'] = "Sábado";
                    $nombreArray = "workshops_s";
                    return [$nombreArray, $evento_formateado];
                },
            ],
        ];
        foreach ($eventos as $evento) {

            $evento->ponente = Ponente::find($evento->ponente_id);

            // Informacion Ponente
            $evento_formateado['ponente']['nombre'] = $evento->ponente->nombre;
            $evento_formateado['ponente']['apellido'] = $evento->ponente->apellido;
            $evento_formateado['ponente']['imagen'] = $evento->ponente->imagen;

            // Informacion Evento
            $evento_formateado['id'] = $evento->id;
            $evento_formateado['titulo'] = $evento->nombre;
            $evento_formateado['descripcion'] = $evento->descripcion;
            $evento_formateado['disponibles'] = $evento->disponibles;
            $evento_formateado['hora'] = $hora[$evento->hora_id];

            //Retornar el nombre del array y el dia y categoria del evento formateado
            $resultado = $ifCategoriaDia[$evento->categoria_id][$evento->dia_id]($evento_formateado);
            $eventos_formateados[$resultado[0]][] = $resultado[1];
        }
        return $eventos_formateados;
    }
}
