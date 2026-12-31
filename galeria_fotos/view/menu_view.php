<?php
if (usuario_actual() !== null) {
?>
    <header>
        <nav>
            <span class="izquierda"><a href="index.php">Home</a></span>
            <ul>
                <li><a href="#">Configuracion</a>
                    <ul>
                        <?php if (es_admin()) { ?>
                        <li><a href="index.php?controlador=usuarios">Usuarios</a></li>
                        <?php } ?>
                        <li><a href="index.php?controlador=galeria&amp;action=imagenes">Imagenes</a></li>
                    </ul>
                </li>
                <li>
                    <form action="index.php?controlador=galeria&amp;action=desconexion" method="POST">
                        <?php echo campo_csrf(); ?>
                        <button type="submit">Desconectar</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>
<?php
} else {
?>
    <header>
        <nav>
            <span class="izquierda"><a href="index.php">Home</a></span>
            <ul>
                <li><a href="index.php?controlador=contactar">Contacta</a></li>
                <li><a href="index.php?controlador=usuarios">Log in</a></li>
            </ul>
        </nav>
    </header>

<?php
}
?>
