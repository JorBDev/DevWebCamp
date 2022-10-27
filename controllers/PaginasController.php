<?php

namespace Controllers;
use MVC\Router;
use Model\Evento;
use Model\Ponente;

class PaginasController {
    public static function index(Router $router) {


        $router->render('paginas/index', [
            'titulo' => 'Inicio'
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

        $eventos_formateados = [];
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
                '1' => function ($evento) {
                    $evento->categoria = "Conferencia";
                    $evento->dia = "Viernes";
                    $nombreArray = "conferencias_v";
                    return [$nombreArray, $evento];
                },
                '2' => function ($evento) {
                    $evento->categoria = "Conferencia";
                    $evento->dia = "Sábado";
                    $nombreArray = "conferencias_s";
                    return [$nombreArray, $evento];
                },
            ],
            '2' => [
                '1' => function ($evento) {
                    $evento->categoria = "Workshop";
                    $evento->dia = "Viernes";
                    $nombreArray = "workshops_v";
                    return [$nombreArray, $evento];
                },
                '2' => function ($evento) {
                    $evento->categoria = "Workshop";
                    $evento->dia = "Sábado";
                    $nombreArray = "workshops_s";
                    return [$nombreArray, $evento];
                },
            ],
        ];
        foreach($eventos as $evento) {
            $evento->hora = $hora[$evento->hora_id];
            $evento->ponente = Ponente::find($evento->ponente_id);
            // $evento->ponente_id = Ponente::whereArrayColumnas(['nombre','imagen'],[$evento->ponente_id]);
            $resultado = $ifCategoriaDia[$evento->categoria_id][$evento->dia_id]($evento);
            $eventos_formateados[$resultado[0]][] = $resultado[1];
        }
        // debuguear($eventos_formateados);
        $router->render('paginas/conferencias', [
            'titulo' => 'Conferencias y Workshops',
            'eventos' => $eventos_formateados
        ]);
    }

}
