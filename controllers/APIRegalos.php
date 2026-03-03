<?php

namespace Controllers;

use Model\Regalo;
use Model\Registro;

class APIRegalos{

    public static function index(){
        if(!is_admin()){
            echo json_encode([]);
            return;
        }

        $regalos = new Regalo;
        $regalos = $regalos->getRegalos();
        $arrRegalos = [];
        foreach( $regalos as $key => $value) {
            $arrRegalos[] = [
                'id' => $key,
                'nombre' => $value,
                'total' => (int) Registro::totalArray(['regalo_id' => $key, 'paquete_id' => '1'])
                // 'total' => Registro::total('regalo_id', $key) alternativa a la linea de arriba
            ];
        }

        echo json_encode($arrRegalos);

    }
}
