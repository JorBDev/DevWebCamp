<?php

namespace Model;

class Regalo {
    public $id;
    public $nombre;

    // Registros de la tabla regalos
    public $regalos = [
        1 => 'Paquete Stickers',
        2 => 'Camisa Mujer - Chica',
        3 => 'Camisa Mujer - Mediana',
        4 => 'Camisa Mujer - Grande',
        5 => 'Camisa Mujer - XL',
        6 => 'Camisa Hombre - Chica',
        7 => 'Camisa Hombre - Mediana',
        8 => 'Camisa Hombre - Grande',
        9 => 'Camisa Hombre - XL',
    ];

    public function __construct($id = null) {
        $this->id = $id;
        if($id) {
            $this->nombre = $this->regalos[$id];
        }
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNombre() {
        return $this->nombre;
    }
    public function getId() {
        return $this->id;
    }
    public function getRegalos() {
        return $this->regalos;
    }
}
