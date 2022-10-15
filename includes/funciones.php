<?php

function debuguear($variable) : string {
    $variables = func_get_args();
    foreach($variables as $valor){
        echo "<pre>";
        print_r($valor);
        // var_dump($valor);
        echo "</pre>";
    }
    exit;
}
function s($html) : string {
    $s = htmlspecialchars($html);
    return $s;
}
function pagina_actual($path) : bool {
    return str_contains($_SERVER['PATH_INFO'],$path) ? true : false;
}

function is_auth(): bool {
    session_start();
    // debuguear($_SESSION);
    return isset($_SESSION['nombre']) && !empty($_SESSION);
}

function is_admin() : bool {
    session_start();
    return isset($_SESSION['admin']) && !empty($_SESSION['admin']);
}
