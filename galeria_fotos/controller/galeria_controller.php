<?php
require_once("model/galeria_model.php");

const TAMANO_MAXIMO = 5 * 1024 * 1024; //5 MB


function home(){
    $galeria= new Galeria_model();
    $array_imagenes= $galeria->get_imagenes();
    require_once("view/galeria_view.php");
}

function imagenes(){
    exigir_login();
    $galeria= new Galeria_model();

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        verificar_csrf();
        if(isset($_POST["subir"])) alerta(subir_imagen($galeria));
        if(isset($_POST["eliminar"])) alerta(borrar_imagen($galeria));
    }

    $array_imagenes= $galeria->get_imagenes();
    require_once("view/imagenes_view.php");
}

//Un usuario puede borrar sus imágenes; el administrador, todas
function puede_borrar_imagen($imagen){
    return es_admin() || $imagen["usuario"] === usuario_actual()["nombre"];
}

//Guarda la imagen enviada y devuelve el mensaje para el usuario
function subir_imagen($galeria){
    $titulo= trim(campo_post("titulo"));
    $lugar= trim(campo_post("lugar"));
    if(mb_strlen($titulo) > 50 || mb_strlen($lugar) > 50) return "El título y el lugar admiten 50 caracteres como máximo";

    $archivo= $_FILES["archivo"] ?? null;
    if($archivo === null || $archivo["error"] === UPLOAD_ERR_NO_FILE) return "Selecciona una imagen";
    if($archivo["error"] === UPLOAD_ERR_INI_SIZE || $archivo["size"] > TAMANO_MAXIMO) return "La imagen no puede superar los 5 MB";
    if($archivo["error"] !== UPLOAD_ERR_OK) return "Error al subir el archivo";

    //Se comprueba el contenido real: el nombre y el tipo que envía el navegador se pueden falsificar
    $tipo= (new finfo(FILEINFO_MIME_TYPE))->file($archivo["tmp_name"]);
    $datos= @getimagesize($archivo["tmp_name"]);
    if($tipo !== "image/jpeg" || $datos === false || $datos[2] !== IMAGETYPE_JPEG) return "El archivo tiene que ser una imagen jpg o jpeg";

    //Un nombre aleatorio evita sobrescribir otras fotos y nombres peligrosos
    $nombre= bin2hex(random_bytes(16)) . ".jpg";
    $destino= Galeria_model::CARPETA . $nombre;
    if(!move_uploaded_file($archivo["tmp_name"], $destino)) return "Error al subir el archivo";

    try{
        $galeria->insertar_imagen($nombre, usuario_actual()["nombre"], date("Y-m-d"), $titulo, $lugar);
    }catch(Throwable $e){
        unlink($destino);
        throw $e;
    }
    return "La imagen " . $titulo . " ha sido guardada";
}

function borrar_imagen($galeria){
    $imagen= $galeria->get_imagen((int)campo_post("borrar_imagen"));
    if($imagen === null) return "La imagen no existe";
    if(!puede_borrar_imagen($imagen)) throw new ErrorHttp("Solo puedes borrar tus propias imágenes", 403);

    $galeria->eliminar_imagen($imagen);
    return "La imagen " . $imagen["titulo"] . " ha sido eliminada";
}

//Solo por POST y con token, para que otra web no pueda cerrar la sesión
function desconexion(){
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        verificar_csrf();
        $_SESSION = [];
        session_regenerate_id(true);
    }
    redirigir("index.php");
}
