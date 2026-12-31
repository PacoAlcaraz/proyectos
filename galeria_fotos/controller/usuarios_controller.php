<?php
require_once("model/usuarios_model.php");
require_once("model/galeria_model.php");


//Sin sesión muestra el login; con sesión, la gestión de usuarios (solo administradores)
function home(){
    $usuarios= new Usuarios_model();

    if(usuario_actual() === null){
        if(isset($_POST["identificar"])){
            verificar_csrf();
            identificar($usuarios);
        }
    }else{
        exigir_admin();
        if($_SERVER["REQUEST_METHOD"] === "POST"){
            verificar_csrf();
            if(isset($_POST["enviar"])) alerta(crear_usuario($usuarios));
            if(isset($_POST["eliminar"])) alerta(borrar_usuario($usuarios));
        }
        $array_usuarios= $usuarios->get_usuarios();
    }
    require_once("view/usuarios_view.php");
}

function identificar($usuarios){
    $registro= $usuarios->login(campo_post("nombre"), campo_post("passwd"));
    if($registro === null){
        alerta("Usuario o contraseña incorrecto");
        return;
    }
    //Un identificador de sesión nuevo impide reutilizar uno conocido antes del login
    session_regenerate_id(true);
    unset($_SESSION["csrf"]);
    $_SESSION["usuario_id"]= $registro["id"];
    redirigir($registro["rol"] === "admin" ? "index.php?controlador=usuarios" : "index.php?controlador=galeria&action=imagenes");
}

//Las mismas reglas que js/logica.js: la validación del navegador se puede saltar
function crear_usuario($usuarios){
    $nombre= trim(campo_post("nombre"));
    $passw= campo_post("passwd");
    $telefono= trim(campo_post("telefono"));
    $nacionalidad= trim(campo_post("nacionalidad"));
    $rol= campo_post("rol") === "admin" ? "admin" : "usuario";

    if($nombre === "" || mb_strlen($nombre) > 20) return "El nombre es obligatorio y admite 20 caracteres como máximo";
    if(mb_strlen($nacionalidad) > 20) return "La nacionalidad admite 20 caracteres como máximo";
    if(!preg_match('/^[67]\d{8}$/D', $telefono)) return "El formato del telefono no es correcto";
    if(!preg_match('/^(?=\w*\d)(?=\w*[A-Z])(?=\w*[a-z])[^\s\0]{6,}$/D', $passw)) return "La contraseña debe contener minusculas, mayusculas y numeros, con un mínimo de 6 carácteres";
    if(strlen($passw) > 72) return "La contraseña es demasiado larga"; //límite de bcrypt

    if(!$usuarios->insertar_usuario($nombre, $passw, $telefono, $nacionalidad, $rol)) return "Ya existe un usuario con ese nombre";
    return "Usuario " . $nombre . " ha sido creado";
}

function borrar_usuario($usuarios){
    $usuario= $usuarios->get_usuario((int)campo_post("borrar_usuario"));
    if($usuario === null) return "El usuario no existe";
    //Así siempre queda al menos un administrador
    if($usuario["id"] === usuario_actual()["id"]) return "No puedes eliminar tu propio usuario";

    $galeria= new Galeria_model();
    $archivos= $galeria->get_archivos_usuario($usuario["nombre"]);
    $usuarios->eliminar_usuario($usuario["id"]);
    foreach($archivos as $archivo) $galeria->borrar_archivo($archivo);
    return "Usuario " . $usuario["nombre"] . " ha sido eliminado";
}
