<?php
include("../configuracion/db.php");
include("../includes/header.php");
?>
<div class="container mt-4">
    <h2>Lista de Eventos</h2>
    <a href="crear.php" class="btn btn-primary mb-3">Añadir Nuevo Evento</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>titulo del Evento</th>
                <th>Descripción</th>
                <th>Fecha del Evento</th>
                <th>Modalidad</th>
                <th>cupo maximo</th>
                <th>Acciones</th>

            </tr>
        </thead>
        <tbody>
            <?php
            $resultado = $conn->query("SELECT * FROM eventos_academicos");
            while ($fila = $resultado->fetch_assoc()) {?>
            <tr>
                <td><?php echo $fila["id"]; ?></td>
                <td><?php echo $fila["titulo_evento"]; ?></td>
                <td><?php echo $fila["fecha_evento"]; ?></td>
                <td><?php echo $fila["descripcion"]; ?></td>
                <td><?php echo $fila["modalidad"]; ?></td>
                <td><?php echo $fila["cupo_maximo"]; ?></td>
                <td>
                    <a href="leer.php?id=<?php echo $fila["id"]; ?>" class="btn btn-info btn-sm">Ver</a>
                    <a href="editar.php?idEditar=<?php echo $fila["id"]; ?>" class="btn btn-secondary btn-sm">Editar</a>
                    <a href="eliminar.php?idEliminar=<?php echo $fila["id"]; ?>"class="btn btn-danger btn-sm">Eliminar</a>
                </td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>

<?php
include("../includes/footer.php");
?>