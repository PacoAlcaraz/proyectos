<main>
    <div>
        <form action="" method="POST">
            <?php echo campo_csrf(); ?>
            <fieldset class="formularioUser">
                <legend>Nuevo Usuario</legend>
                <label class="inp" for="nombre">
                    <input placeholder="" id="nombre" name="nombre" type="text" maxlength="20" required>
                    <span class="lbl">Nombre</span>
                    <span class="focus-bg"></span>
                </label>
                <label class="inp" for="passwd">
                    <input placeholder="" id="passwd" name="passwd" type="password" autocomplete="new-password">
                    <span class="lbl">Contraseña</span>
                    <span class="focus-bg"></span>
                </label>
                <label class="inp" for="telefono">
                    <input placeholder="" id="telefono" name="telefono" type="text">
                    <span class="lbl">Telefono</span>
                    <span class="focus-bg"></span>
                </label>
                <label class="inp" for="nacionalidad">
                    <input placeholder="" id="nacionalidad" name="nacionalidad" type="text" maxlength="20">
                    <span class="lbl">Nacionalidad</span>
                    <span class="focus-bg"></span>
                </label>
                <label for="rol">Rol
                    <select id="rol" name="rol">
                        <option value="usuario">Usuario</option>
                        <option value="admin">Administrador</option>
                    </select>
                </label>
                <input class="boton" type="submit" value="Enviar" name="enviar" id="enviar">
            </fieldset>
        </form>
    </div>
