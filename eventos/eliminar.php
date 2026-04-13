<?php
include("../configuracion/db.php");
if (isset($_GET["idEliminar"])) {
    $id = $_GET["idEliminar"];
    $sql = "DELETE FROM eventos_academicos WHERE id = $id";
    $conn->query($sql);
    header("Location: index.php");
}