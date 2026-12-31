<div class="tabla">
    <h1>Datos Imágenes</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Fecha</th>
            <th>Título</th>
            <th>Lugar</th>
        </tr>
        <?php
        foreach ($array_imagenes as $value) {
            echo "<tr>";
            foreach ($value as $value2) {
                echo "<td>" . e($value2) . "</td>";
            }
            if (puede_borrar_imagen($value)) {
                echo '<td><form action="" method="POST">' . campo_csrf() . '
                    <input type="hidden" name="borrar_imagen" value="' . e($value["id"]) . '" />
                    <input type="submit" name="eliminar" value="eliminar" />
                    </form></td>';
            }
            echo "</tr>";
        }
        ?>
    </table>
</div>
</main>
