<?php
include("configuracion/db.php");
include("includes/header.php");
?>

<div class="container mt-4">
    <h1 class="text-center mb-4">Bienvenido a la Gestión de Equipos y Eventos</h1>
    <p class="text-center">Le presentamos nuestra plataforma de gestión para equipos de laboratorio y eventos académicos.</p>
    <hr>
    <div class="row text-center justify-content-center">
        <div class="col-md-5">
            <h2>Equipos de Laboratorio</h2>
            <a href="equipos/index.php" style="text-decoration: none;" class="link-info">
                <img src="img/equipos_laboratorio.jpg" alt="Equipo de Laboratorio" class="img-fluid w-75">
                <h3>Ver Equipos</h3>
            </a>
        </div>
        <div class="col-md-5">
            <h2>Eventos Académicos</h2>
            <a href="eventos/index.php" style="text-decoration: none;" class="link-warning">
                <img src="img/eventos_academicos.jpg" alt="Evento Académico" class="img-fluid w-75">
                <h3>Ver Eventos</h3>
            </a>
        </div>
    </div>
</div>

<?php
include("includes/footer.php");
?>