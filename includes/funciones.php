<?php

function debuguear($variable) : string {
    $variables = func_get_args();
    foreach($variables as $valor){
        echo "<pre>";
        // print_r($valor);
        var_dump($valor);
        echo "</pre>";
    }
    exit;
}
function s($html) : string {
    $s = htmlspecialchars($html);
    return $s;
}
function pagina_actual($path) : bool {
    return str_contains($_SERVER['PATH_INFO'] ?? '/',$path) ?? '' ? true : false;
}

function is_auth(): bool {
    if(!isset($_SESSION)) session_start();
    return isset($_SESSION['nombre']) && !empty($_SESSION);
}

function is_admin() : bool {
    if (!isset($_SESSION)) session_start();
    return isset($_SESSION['admin']) && !empty($_SESSION['admin']);
}

function aos_animacion() : void {
    $animaciones = ['fade-up','fade-down','fade-right','fade-left','flip-right','flip-left','zoom-in','zoom-in-up','zoom-in-down','zoom-out'];
    $random = array_rand($animaciones);
    echo ' data-aos="' . $animaciones[$random] .'" ';
}
