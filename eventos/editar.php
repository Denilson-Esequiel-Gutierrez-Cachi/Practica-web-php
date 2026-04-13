<?php
include "../configuracion/db.php";
include "../includes/header2.php";
if (isset($_GET["idEditar"])) {
    $id = $_GET["idEditar"];
    $sql = "SELECT * FROM eventos_academicos WHERE id = '$id'";
    $resultado = $conn->query($sql);
    $fila = $resultado->fetch_assoc();
}

if (isset($_POST["actualizar"])) {
    $id = $_POST["id"];
    $titulo_evento = $_POST["titulo_evento"];
    $descripcion = $_POST["descripcion"];
    $fecha_evento = $_POST["fecha_evento"];
    $modalidad = $_POST["modalidad"];
    $cupo_maximo = $_POST["cupo_maximo"];

    $sql = "UPDATE eventos_academicos SET titulo_evento='$titulo_evento', descripcion='$descripcion', fecha_evento='$fecha_evento', modalidad='$modalidad', cupo_maximo='$cupo_maximo' WHERE id='$id'";
    $conn->query($sql);
    header("Location: index.php");
}
?>

<div class="container mt-4">
    <h2>Editar evento</h2>
    <form action="" method="POST">
        <label>ID:</label>
        <input type="number" name="id" value="<?php echo $fila["id"]; ?>" class="form-control"><br>
        <label>Título del Evento:</label>
        <input type="text" name="titulo_evento" value="<?php echo $fila["titulo_evento"]; ?>" class="form-control"><br>
        <label>Descripción:</label>
        <input type="text" name="descripcion" value="<?php echo $fila["descripcion"]; ?>" class="form-control"><br>
        <label>Fecha del Evento:</label>
        <input type="datetime-local" name="fecha_evento" value="<?php echo $fila["fecha_evento"]; ?>" class="form-control"><br>
        <label>Modalidad:</label>
        <select name="modalidad" class="form-select">
            <option value="Presencial" <?php if ($fila["modalidad"]=="Presencial") echo "selected"; ?>>Presencial</option>
            <option value="Virtual" <?php if ($fila["modalidad"]=="Virtual") echo "selected"; ?>>Virtual</option>
            <option value="Híbrido" <?php if ($fila["modalidad"]=="Híbrido") echo "selected"; ?>>Híbrido</option>
        </select><br>
        <label>Cupo Máximo:</label>
        <input type="number" name="cupo_maximo" value="<?php echo $fila["cupo_maximo"]; ?>" class="form-control"><br>
        <button type="submit" name="actualizar" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php
include "../includes/footer.php";
?>