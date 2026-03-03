<?php

namespace Controllers;

use Classes\Paginacion;
use MVC\Router;
use Model\Ponente;
use Intervention\Image\ImageManagerStatic as Image;

class PonentesController{

    public static function index(Router $router){
        if(!is_admin()) {
            header('Location: /login');
            die();
        }

        $pagina_actual = $_GET['page'] ?? 1;
        $pagina_actual = filter_var($pagina_actual, FILTER_VALIDATE_INT);
        if(!$pagina_actual || $pagina_actual < 1){
            header('Location: /admin/ponentes?page=1');
            die();
        }

        $registros_por_pagina = 10;
        $total_registros = Ponente::total();
        $paginacion = new Paginacion($pagina_actual, $registros_por_pagina, $total_registros);

        if($paginacion->total_paginas() < $pagina_actual){
            header('Location: /admin/ponentes?page=1');
            die();
        }

        $ponentes = Ponente::paginar($registros_por_pagina, $paginacion->offset());

        $router->render('admin/ponentes/index', [
            'titulo' => 'Ponentes / Conferencistas',
            'ponentes' => $ponentes,
            'paginacion' => $paginacion->paginacion()
        ]);
    }

    public static function crear(Router $router){
        if (!is_admin()) header('Location: /login');
        $alertas = [];
        $ponente = new Ponente;

        if( $_SERVER['REQUEST_METHOD'] === 'POST' ){
            // Leer imagen
            if(!empty($_FILES['imagen']['tmp_name'])){

                $carpeta_imagenes = '../public/img/speakers';
                // Crear carpeta si no existe
                if(!is_dir($carpeta_imagenes)){
                    mkdir($carpeta_imagenes, 0777, true);
                }

                $imagen_png = Image::make($_FILES['imagen']['tmp_name'])->fit(800, 800)->encode('png', 80);
                $imagen_webp = Image::make($_FILES['imagen']['tmp_name'])->fit(800, 800)->encode('webp', 80);
                // No soporta avif

                $nombre_imagen = md5( uniqid( rand(), true ) );

                $_POST['imagen'] = $nombre_imagen;
            }

            // Converitr arreglo de redes a string
            $_POST['redes'] = self::stringRedes($_POST['redes']);

            $ponente->sincronizar($_POST);

            // Validar
            $alertas = $ponente->validar();

            // Guardar el registro
            if( empty($alertas) ){
                // Guardar la imagen
                $imagen_png->save($carpeta_imagenes . '/' . $nombre_imagen . '.png');
                $imagen_webp->save($carpeta_imagenes . '/' . $nombre_imagen . '.webp');
                // Guardar en la BD
                $resultado = $ponente->guardar();

                if($resultado){
                    header('Location: /admin/ponentes');
                }
            }
        }

        $router->render('admin/ponentes/crear', [
            'titulo' => 'Registrar Ponente',
            'alertas' => $alertas,
            'ponente'=> $ponente,
            'redes' => json_decode($ponente->redes)
        ]);
    }

    public static function editar(Router $router){
        if (!is_admin()) header('Location: /login');

        $alertas = [];
        // Validar ID
        $id = $_GET['id'];
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if(!$id){
            header('Location: /admin/ponentes');
        }

        // Obtener ponente a Editar
        $ponente = Ponente::find($id);

        if(!$ponente){
            header('Location: /admin/ponentes');
        }

        $ponente->imagen_actual = $ponente->imagen;
        if( $_SERVER['REQUEST_METHOD'] === 'POST' ){
            // Leer imagen
            if (!empty($_FILES['imagen']['tmp_name'])) {
                $carpeta_imagenes = '../public/img/speakers';

                // Eliminar imagen anterior
                unlink($carpeta_imagenes . '/' . $ponente->imagen_actual . '.png');
                unlink($carpeta_imagenes . '/' . $ponente->imagen_actual . '.webp');

                // Crear carpeta si no existe
                if (!is_dir($carpeta_imagenes)) {
                    mkdir($carpeta_imagenes, 0777, true);
                }

                $imagen_png = Image::make($_FILES['imagen']['tmp_name'])->fit(800, 800)->encode('png', 80);
                $imagen_webp = Image::make($_FILES['imagen']['tmp_name'])->fit(800, 800)->encode('webp', 80);
                // No soporta avif

                $nombre_imagen = md5(uniqid(rand(), true));

                $_POST['imagen'] = $nombre_imagen;
            }

            // Converitr arreglo de redes a string
            $_POST['redes'] = self::stringRedes($_POST['redes']);
            $ponente->sincronizar($_POST);

            // Validar
            $alertas = $ponente->validar();

            // Guardar el registro
            if (empty($alertas)) {
                // Guardar la imagen nueva
                if(isset($nombre_imagen)){
                    // Guardar la imagen
                    $imagen_png->save($carpeta_imagenes . '/' . $nombre_imagen . '.png');
                    $imagen_webp->save($carpeta_imagenes . '/' . $nombre_imagen . '.webp');
                }
                // Guardar en la BD
                $resultado = $ponente->guardar();
                if ($resultado) {
                    header('Location: /admin/ponentes');
                }
            }

        }

        $router->render('admin/ponentes/editar', [
            'titulo' => 'Actualizar Ponente',
            'alertas' => $alertas,
            'ponente' => $ponente,
            'redes' => json_decode($ponente->redes)
        ]);
    }

    public static function eliminar(){
        if (!is_admin()) header('Location: /login');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $ponente = Ponente::find($id);
            if(!isset($ponente)){
                header('Location: /admin/ponentes');
            }
            $resultado = $ponente->eliminar();
            if($resultado) {
                $carpeta_imagenes = '../public/img/speakers';
                unlink($carpeta_imagenes . '/' . $ponente->imagen . '.png');
                unlink($carpeta_imagenes . '/' . $ponente->imagen . '.webp');

                header('Location: /admin/ponentes');
            }
        }
    }

    public static function stringRedes($redes) : string {
        // Eliminar propiedades vacias de un array asociativo
        foreach ($redes as $key => $value) {
            if ($value === '') {
                unset($redes[$key]);
            }
        }
        // Converir array de redes a string
        $redes = json_encode($redes, JSON_UNESCAPED_SLASHES);
        return $redes;
    }

}
