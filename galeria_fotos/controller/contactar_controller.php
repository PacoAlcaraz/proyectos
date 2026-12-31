<?php 
function home(){
    $mensaje="";
    if(isset($_POST["enviar"])){
        verificar_csrf();
        $mensaje= enviar_consulta();
    }
    require_once("view/contactar_view.php");
}

//Envía el mensaje y devuelve el resultado para el visitante
function enviar_consulta(){
$to_email = "alcarazsanchezfrancisco@gmail.com";
    //Los saltos de línea permitirían añadir cabeceras al correo
    $nombre = trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', campo_post("nombre")));
    $correo = trim(campo_post("correo"));
    $body = trim(campo_post("contenido"));

    if($nombre === "" || mb_strlen($nombre) > 100) return "Escribe tu nombre (100 caracteres como máximo)";
    if(!filter_var($correo, FILTER_VALIDATE_EMAIL)) return "El correo no es válido";
    if($body === "" || mb_strlen($body) > 5000) return "Escribe un mensaje (5000 caracteres como máximo)";

    $subject = mb_encode_mimeheader("consulta de " . $nombre, "UTF-8");
    //El remitente es fijo; el visitante solo aparece como dirección de respuesta
    $headers = [
        "From" => "galeria@localhost",
        "Reply-To" => $correo,
        "MIME-Version" => "1.0",
        "Content-Type" => "text/plain; charset=UTF-8"
    ];

    return @mail($to_email, $subject, $body, $headers) ? "Email enviado correctamente" : "Envio de email insatisfactorio";
}
