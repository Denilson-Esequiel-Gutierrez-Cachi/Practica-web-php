<?php
include("../configuracion/db.php");
include("../includes/header.php");
?>
<div class="container mt-4">
   <h2>Lista de Equipos</h2>
    <a href="crear.php" class="btn btn-primary mb-3">Añadir Nuevo Equipo</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Número Serie</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $resultado = $conn->query("SELECT * FROM equipos_laboratorio");
            while ($fila = $resultado->fetch_assoc()) {?>
                <tr>
                    <td><?php echo $fila["id"]; ?></td>
                    <td><?php echo $fila["numero_serie"]; ?></td>
                    <td><?php echo $fila["nombre_equipo"]; ?></td>
                    <td><?php echo $fila["tipo"]; ?></td>
                    <td><?php echo $fila["fecha_adquisicion"]; ?></td>
                    <td>
                        <?php
                        if ($fila["estado_operativo"] == 1) {
                            echo "activo";
                        } else {
                            echo "En Reparación";
                        }
                        ?>
                    </td>
                    <td>
                        <a href="leer.php?id=<?php echo $fila["id"]; ?>" class="btn btn-info btn-sm">Ver</a>
                        <a href="editar.php?idEditar=<?php echo $fila["id"]; ?>" class="btn btn-secondary btn-sm">Editar</a>
                        <a href="eliminar.php?idEliminar=<?php echo $fila["id"]; ?>"class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php
include("../includes/footer.php");
?>