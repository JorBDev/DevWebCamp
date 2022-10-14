<?php

namespace Controllers;

use MVC\Router;
use Model\Ponente;
use Intervention\Image\ImageManagerStatic as Image;
use LengthException;

class PonentesController{

    public static function index(Router $router){
        $ponentes = Ponente::all();

        $router->render('admin/ponentes/index', [
            'titulo' => 'Ponentes / Conferencistas',
            'ponentes' => $ponentes
        ]);
    }

    public static function crear(Router $router){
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

            // Eliminar propiedades vacias de un array asociativo
            foreach($_POST['redes'] as $key => $value){
                if($value === ''){
                    unset($_POST['redes'][$key]);
                }
            }
            // Converir array de redes a string
            $_POST['redes'] = json_encode($_POST['redes'], JSON_UNESCAPED_SLASHES);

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
            'ponente'=> $ponente
        ]);
    }
}
