<?php

namespace Controllers;

use Model\Ponente;

class APIPonentes {

    public static function index(){

        $ponentes = Ponente::allColumnas(['id', 'nombre','apellido']) ?? [];
        echo json_encode($ponentes);
    }
}
