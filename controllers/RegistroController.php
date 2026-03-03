<?php

namespace Controllers;

use MVC\Router;
use Model\Evento;
use Model\EventosRegistros;
use Model\Regalo;
use Model\Usuario;
use Model\Registro;

class RegistroController {

    public static function crear(Router $router) {
        if(!is_auth()) {
            header('Location: /');
            die();
        }

        // Verificar si el usuario ya esta registrado
        $registro = Registro::where('usuario_id', $_SESSION['id']);

        if(isset($registro) && ($registro->paquete_id === "3" || $registro->paquete_id === "2")){
            header('Location: /boleto?id=' . urlencode($registro->token));
            die();
        }

        if(isset($registro) && $registro->paquete_id === "1") {
            header('Location: /finalizar-registro/conferencias');
            die();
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
                die();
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
                die();
            }
        }
    }

    public static function boleto(Router $router) {

        // Validar que el token sea valido
        $token = $_GET['id'];
        if(!$token || !strlen($token) === 8) {
            header('Location: /');
            die();
        }

        // buscarlo en la base de datos
        $registro = Registro::where('token',$token);
        if(!$registro) {
            header('Location: /');
            die();
        }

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
                die();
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
        if(!is_auth()) {
            header('Location: /login');
            die();
        }

        // Validar que el usuario tenga el plan presencial
        $usuario_id = $_SESSION['id'];
        $registro = Registro::where('usuario_id', $usuario_id);

        // Validamos que si exista el registro
        if(!$registro) {
            header('Location: /finalizar-registro');
            die();
        }

        // Validamos que el registro sea presencial y que no haya registrado eventos
        if($registro->paquete_id === '1' && (isset($registro->regalo_id) || !empty($registro->regalo_id))) {
            header('Location: /boleto?id=' . urlencode($registro->token));
            die();
        }

        $eventos = Evento::ordenar('hora_id','ASC');
        $eventosFormateados = PaginasController::formatearEventos($eventos);
        $regalos = new Regalo();
        $regalos = $regalos->getRegalos();

        // Manejando el registro mediante $POST
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventos = explode(',', $_POST['eventos']);
            // Validamos que los eventos no esten vacios
            if(empty($eventos)) {
                echo json_encode(['resultado' => false]);
                die();
            }

            // Obtener registro del usuario
            $registro = Registro::where('usuario_id', $_SESSION['id']);
            if(!isset($registro) || $registro->paquete_id !== '1') {
                echo json_encode(['resultado' => false]);
                die();
            }

            $eventos_array = [];
            // Validar la disponibilidad de los eventos seleccionados
            foreach($eventos as $evento_id) {
                $evento = Evento::find($evento_id);

                // Comprobar que el evento exista y que tenga cupo
                if(!isset($evento) || $evento->disponibles === "0") {
                    echo json_encode([
                        'resultado' => false,
                        'mensaje' => 'Hay uno o varios eventos que no existen o ya no tienen cupo'
                    ]);
                    die();
                }

                $eventos_array[] = $evento;
            }

            foreach ($eventos_array as $evento) {
                $evento->disponibles --;
                $evento->guardar();

                // Almacenar el registro
                $datos = [
                    'evento_id' => (int) $evento->id,
                    'registro_id' => (int) $registro->id
                ];

                $registro_usuario = new EventosRegistros($datos);
                $registro_usuario->guardar();
            }

            // Almacenar el Regalo
            $registro->sincronizar([
                'regalo_id' => (int) $_POST['regalo_id']
            ]);
            $resultado = $registro->guardar();

            if($resultado) {
                echo json_encode([
                    'resultado' => $resultado,
                    'token' => $registro->token
                ]);
            }else{
                echo json_encode([
                    'resultado' => false,
                    'mensaje' => 'Hubo un error al guardar el registro'
                ]);
            }
            die();
        }

        $router->render('registro/conferencias', [
            'titulo' => 'Elige Worshops y Conferencias',
            'eventos' => $eventosFormateados,
            'regalos' => $regalos,
        ]);
    }
}
