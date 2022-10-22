<?php

namespace Model;

// Como requerimos pocos datos de la tabla eventos lo mejor seria crear un modelo aparte
class Categoria extends ActiveRecord {
    protected static $tabla = 'eventos';
    protected static $columnasDB = ['id','categoria_id','dia_id','hora_id'];

    public $id;
    public $categoria_id;
    public $dia_id;
    public $hora_id;

}
