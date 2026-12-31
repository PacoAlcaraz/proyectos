<main>
    <div>
        <form action="" method="POST" enctype="multipart/form-data">
            <?php echo campo_csrf(); ?>
            <fieldset class="formularioUser">
                <legend>Nueva Fotografía</legend>
                <label class="inp" for="titulo">
                    <input placeholder="" id="titulo" name="titulo" type="text">
                    <span class="lbl">Titulo</span>
                    <span class="focus-bg"></span>
                </label>
                <label class="inp" for="lugar">
                    <input placeholder="" id="lugar" name="lugar" type="text">
                    <span class="lbl">Lugar</span>
                    <span class="focus-bg"></span>
                </label>
                <input type="file" name="archivo"  id="archivo" accept="image/jpeg" required>
                <input class="boton" type="submit" value="Enviar" name="subir">
            </fieldset>
        </form>
    </div>
