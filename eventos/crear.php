<?php
include "../configuracion/db.php";
include "../includes/header2.php";
if (isset($_POST["crear"])) {
    $titulo_evento = $_POST["titulo_evento"];
    $descripcion = $_POST["descripcion"];
    $fecha_evento = $_POST["fecha_evento"];
    $modalidad = $_POST["modalidad"];
    $cupo_maximo = $_POST["cupo_maximo"];
    $sql = "INSERT INTO eventos_academicos 
            (titulo_evento, descripcion, fecha_evento, modalidad, cupo_maximo) 
            VALUES 
            ('$titulo_evento', '$descripcion', '$fecha_evento', '$modalidad', '$cupo_maximo')";
    $conn->query($sql);
    header("Location: index.php");
}
?>

<div class="container mt-4">
    <h2>Crear nuevo evento</h2>
    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Título del Evento:</label>
            <input type="text" name="titulo_evento" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción:</label>
            <input type="text" name="descripcion" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha del Evento:</label>
            <input type="datetime-local" name="fecha_evento" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Modalidad:</label>
                <select name="modalidad" class="form-select" required>
                    <option value="Presencial">Presencial</option>
                    <option value="Virtual">Virtual</option>
                    <option value="Híbrido">Híbrido</option>
                </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Cupo Máximo:</label>
            <input type="number" name="cupo_maximo" class="form-control" required>
        </div>
            <button type="submit" name="crear" class="btn btn-primary">Crear Evento</button>
            <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<?php
include "../includes/footer.php";
?>