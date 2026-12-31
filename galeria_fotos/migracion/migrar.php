<?php
//Actualiza una base de datos creada antes de añadir roles y contraseñas cifradas.
//Conserva todos los datos y se puede ejecutar varias veces.
//Uso, desde la carpeta galeria_fotos:  php migracion/migrar.php "nombre del administrador"

if(PHP_SAPI !== "cli"){
    http_response_code(403);
    exit;
}
if(empty($argv[1])){
    fwrite(STDERR, "Uso: php migracion/migrar.php \"nombre del administrador\"\n");
    exit(1);
}

require_once(__DIR__ . "/../model/conectar.php");

try{
    $db = Conectar::conexion();

    //Se comprueba antes de cambiar nada: sin administrador nadie podría gestionar usuarios
    $admin = $db->execute_query("SELECT id, nombre FROM usuarios WHERE nombre=?", [$argv[1]])->fetch_assoc();
    if($admin === null) throw new Exception("No existe el usuario " . $argv[1]);

    $db->query("ALTER TABLE usuarios MODIFY passwd varchar(255) NOT NULL");
    $db->query("ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS rol enum('usuario','admin') NOT NULL DEFAULT 'usuario'");

    $db->begin_transaction();
    $cifradas = 0;
    foreach($db->query("SELECT id, passwd FROM usuarios")->fetch_all(MYSQLI_ASSOC) as $usuario){
        if(password_get_info($usuario["passwd"])["algo"] !== null) continue; //ya está cifrada
        $hash = password_hash($usuario["passwd"], PASSWORD_DEFAULT);
        $db->execute_query("UPDATE usuarios SET passwd=? WHERE id=?", [$hash, $usuario["id"]]);
        $cifradas++;
    }
    $db->execute_query("UPDATE usuarios SET rol='admin' WHERE id=?", [$admin["id"]]);
    $db->commit();

    echo "Contraseñas cifradas: $cifradas. Administrador: {$admin["nombre"]}\n";
}catch(Throwable $e){
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(1);
}
