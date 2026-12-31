# Proyectos

+ Galeria de fotos   


  > Aplicación hecha con PHP y JS en la que se puede visualizar fotografías subidas por diferentes usuarios. 
  > 
  > Dichos usuarios pueden subir fotografías y borrar las suyas despues de loguearse con su usuario y contraseña. Los administradores pueden además borrar cualquier fotografía e incluir o borrar usuarios de la base de datos.
  > 
  > Para visualizar esta aplicación necesitaremos una pila LAMP, WAMP o XAMP y así poder ejecutar la aplicación en LocalHost, en el siguiente link puede comprobar como instalar un entorno servidor en su ordenador. 
  > 
  > [https://www.digitalocean.com/community/tutorials/how-to-install-linux-apache-mysql-php-lamp-stack-on-ubuntu-20-04-es]
  >
  > **Instalación con XAMPP** (PHP 8.2 o superior): copie la carpeta `galeria_fotos` en `htdocs`, importe `practica.sql` desde phpMyAdmin y abra `http://localhost/galeria_fotos/`. El usuario de demostración `prueba` (contraseña `1111`) es administrador: cambie o elimine los usuarios de demostración si la aplicación va a ser accesible para otras personas.
  >
  > La conexión usa por defecto `127.0.0.1:3306`, usuario `root` sin contraseña. Se puede cambiar con las variables de entorno `GALERIA_DB_HOST`, `GALERIA_DB_PORT`, `GALERIA_DB_USER`, `GALERIA_DB_PASS` y `GALERIA_DB_NAME`.
  >
  > **Si ya tenía la base de datos de una versión anterior**, no vuelva a importar `practica.sql`. Haga una copia de seguridad y ejecute desde `galeria_fotos`: `php migracion/migrar.php "nombre del administrador"`
  
+ Temporizador JS

  >Página web de un contador básico con JS
  
+ Pueblos de Murcia

  >Página web hecha para la práctica de css e integración de JS para la simulación de una página del estilo de Pinterest
  
