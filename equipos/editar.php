<?php
include "../configuracion/db.php";
include "../includes/header2.php";

if (isset($_GET["idEditar"])) {
    $id = $_GET["idEditar"];
    $sql = "SELECT * FROM equipos_laboratorio WHERE id = '$id'";
    $resultado = $conn->query($sql);
    $fila = $resultado->fetch_assoc();
}
if (isset($_POST["actualizar"])) {
    $id = $_POST["id"];
    $numero_serie = $_POST["numero_serie"];
    $nombre_equipo = $_POST["nombre_equipo"];
    $tipo = $_POST["tipo"];
    $fecha_adquisicion = $_POST["fecha_adquisicion"];
    $estado_operativo = $_POST["estado_operativo"];

    $sql = "UPDATE equipos_laboratorio SET numero_serie='$numero_serie', nombre_equipo='$nombre_equipo', tipo='$tipo', fecha_adquisicion='$fecha_adquisicion', estado_operativo='$estado_operativo' WHERE id='$id'";
    $conn->query($sql);
    header("Location: index.php");
}
?>

<div class="container mt-4">
    <h2>Editar equipo</h2>
    <form action="" method="POST">
        <label class="form-label">ID:</label>
        <input type="number" name="id" value="<?php echo $fila["id"]; ?>" class="form-control">
        <br>
        <label class="form-label">Número de Serie:</label>
        <input type="text" name="numero_serie" value="<?php echo $fila["numero_serie"]; ?>" class="form-control">
        <br>
        <label class="form-label">Nombre del Equipo:</label>
        <input type="text" name="nombre_equipo" value="<?php echo $fila["nombre_equipo"]; ?>" class="form-control">
        <br>
        <label class="form-label">Tipo:</label>
        <select name="tipo" class="form-select">
            <option value="Computadora" <?php if ($fila["tipo"]=="Computadora") echo "selected"; ?>>Computadora</option>
            <option value="Proyector" <?php if ($fila["tipo"]=="Proyector") echo "selected"; ?>>Proyector</option>
            <option value="Servidor" <?php if ($fila["tipo"]=="Servidor") echo "selected"; ?>>Servidor</option>
            <option value="Redes" <?php if ($fila["tipo"]=="Redes") echo "selected"; ?>>Redes</option>
        </select>
        <br>
        <label class="form-label">Fecha de Adquisición:</label>
        <input type="date" name="fecha_adquisicion" value="<?php echo $fila["fecha_adquisicion"]; ?>" class="form-control">
        <br>
        <label class="form-label">Estado Operativo:</label>
        <select name="estado_operativo" class="form-select">
            <option value="1" <?php if ($fila["estado_operativo"]==1) echo "selected"; ?>>Activo</option>
            <option value="0" <?php if ($fila["estado_operativo"]==0) echo "selected"; ?>>En Reparación</option>
        </select>
        <br>
        <button type="submit" name="actualizar" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php
include "../includes/footer.php";
?>