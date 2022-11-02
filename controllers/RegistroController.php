<?php

namespace Controllers;

use MVC\Router;
use Model\Evento;
use Model\Regalo;
use Model\Usuario;
use Model\Registro;

class RegistroController {

    public static function crear(Router $router) {

        if(!is_auth()) header('Location: /');

        // Verificar si el usuario ya eligio un plan
        $registro = Registro::where('usuario_id', $_SESSION['id']);
        if(isset($registro) && $registro->paquete_id === "3") {
            header('Location: /boleto?id=' . urlencode($registro->token));
        }

        $router->render('registro/crear', [
            'titulo' => 'Finalizar Registro'
        ]);
    }

    public static function gratis() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!is_auth()) header('Location: /login');

            // Verificar si el usuario ya eligio un plan
            $registro = Registro::where('usuario_id', $_SESSION['id']);
            if (isset($registro) && $registro->paquete_id === "3") {
                header('Location: /boleto?id=' . urlencode($registro->token));
            }

            $token = substr( md5(uniqid(rand(), true)), 0, 8);

            // Crear registro
            $datos = array(
                'paquete_id' => 3,
                'pago_id' => '',
                'token' => $token,
                'usuario_id' => $_SESSION['id']
            );

            $registro = new Registro($datos);
            $resultado = $registro->guardar();

            if($resultado){
                header('Location: /boleto?id=' . urlencode($registro->token));
            }
        }
    }

    public static function boleto(Router $router) {

        // Validar que el token sea valido
        $token = $_GET['id'];
        if(!$token || !strlen($token) === 8) header('Location: /');

        // buscarlo en la base de datos
        $registro = Registro::where('token',$token);
        if(!$registro) header('Location: /');

        // Diccionario de paquetes
        $paquete = [
            1 => 'Presencial',
            2 => 'Virtual',
            3 => 'Gratis',
        ];
        // Usuario que realizo el registro
        $usuario = Usuario::find($registro->usuario_id);

        // Arreglo con los datos del boleto
        $boleto = [
            'id' => $registro->id,
            'token' => $registro->token,
            'paquete' => $paquete[$registro->paquete_id],
            'usuario' => $usuario->nombre . ' ' . $usuario->apellido,
        ];

        $router->render('registro/boleto', [
            'titulo' => 'Asistencia a DevWebCamp',
            'boleto' => $boleto
        ]);
    }

    public static function presencial(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!is_auth()) header('Location: /login');

            // Validar que post no este vacio
            if(empty($_POST)){
                echo json_encode([]);
                return;
            }
            // Crear el registro
            $datos = $_POST;
            $datos['token'] = substr(md5(uniqid(rand(), true)), 0, 8);
            $datos['usuario_id'] = $_SESSION['id'];

            try {
                $registro = new Registro($datos);
                $resultado = $registro->guardar();
                echo json_encode($resultado);

            } catch (\Throwable $th) {
                echo json_encode([
                    'error' => $th->getMessage()
                ]);
            }
        }
    }

    public static function conferencias(Router $router){
        if(!is_auth()) header('Location: /login');

        // Valudar que el usuario tenga el plan presencial
        $usuario_id = $_SESSION['id'];
        $registro = Registro::where('usuario_id', $usuario_id);

        if($registro->paquete_id !== '1') header('Location: /');

        $eventos = Evento::ordenar('hora_id','ASC');
        $eventosFormateados = PaginasController::formatearEventos($eventos);
        $regalos = new Regalo();
        $regalos = $regalos->getRegalos();

        $router->render('registro/conferencias', [
            'titulo' => 'Elige Worshops y Conferencias',
            'eventos' => $eventosFormateados,
            'regalos' => $regalos,
        ]);
    }
}
