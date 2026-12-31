    <div class="tabla">
        <h1>Datos usuarios</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Telefono</th>
                <th>Nacionalidad</th>
                <th>Rol</th>
            </tr>
            <?php
            foreach ($array_usuarios as $value) {
                echo "<tr>";
                foreach ($value as $value2) {
                    echo "<td>" . e($value2) . "</td>";
                }
                if ($value["id"] !== usuario_actual()["id"]) {
                    echo '<td><form action="" method="POST">' . campo_csrf() . '
                        <input type="hidden" name="borrar_usuario" value="' . e($value["id"]) . '" />
                        <input type="submit" name="eliminar" value="eliminar" />
                        </form></td>';
                }
                echo "</tr>";
            }
            ?>
        </table>
    </div>
    </main>
