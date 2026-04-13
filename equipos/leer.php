<?php
include("../configuracion/db.php");
include("../includes/header2.php");
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM equipos_laboratorio WHERE id = $id";
    $resultado = $conn->query($sql);
    if ($fila = $resultado->fetch_assoc()) {
?>
<div class="container mt-4">
    <h2>Detalle del Equipo</h2>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td><?php echo $fila["id"]; ?></td>
        </tr>
        <tr>
            <th>Número de Serie</th>
            <td><?php echo $fila["numero_serie"]; ?></td>
        </tr>
        <tr>
            <th>Nombre del Equipo</th>
            <td><?php echo $fila["nombre_equipo"]; ?></td>
        </tr>
        <tr>
            <th>Tipo</th>
            <td><?php echo $fila["tipo"]; ?></td>
        </tr>
        <tr>
            <th>Fecha de Adquisición</th>
            <td><?php echo $fila["fecha_adquisicion"]; ?></td>
        </tr>
        <tr>
            <th>Estado Operativo</th>
            <td>
                <?php
                if ($fila["estado_operativo"] == 1) {
                    echo "Activo";
                } else {
                    echo "En Reparación";
                }
                ?>
            </td>
        </tr>
    </table>
    <a href="index.php" class="btn btn-secondary">Volver a la lista</a>
</div>
<?php
    }
}
include("../includes/footer.php");
?>