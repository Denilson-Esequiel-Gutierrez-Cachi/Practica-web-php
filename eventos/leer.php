<?php
include("../configuracion/db.php");
include("../includes/header2.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM eventos_academicos WHERE id = $id";
    $resultado = $conn->query($sql);
    if ($fila = $resultado->fetch_assoc()) {
?>

<div class="container mt-4">
    <h2>Detalle del Evento</h2>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td><?php echo $fila["id"]; ?></td>
        </tr>
        <tr>
            <th>Título del Evento</th>
            <td><?php echo $fila["titulo_evento"]; ?></td>
        </tr>
        <tr>
            <th>Descripción</th>
            <td><?php echo $fila["descripcion"]; ?></td>
        </tr>
        <tr>
            <th>Fecha del Evento</th>
            <td><?php echo $fila["fecha_evento"]; ?></td>
        </tr>
        <tr>
            <th>Modalidad</th>
            <td><?php echo $fila["modalidad"]; ?></td>
        </tr>
        <tr>
            <th>Cupo Máximo</th>
            <td><?php echo $fila["cupo_maximo"]; ?></td>
        </tr>
    </table>
    <a href="index.php" class="btn btn-secondary">Volver a la lista</a>
</div>
<?php
    }
}
include("../includes/footer.php");
?>