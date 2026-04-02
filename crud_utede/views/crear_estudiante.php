<?php
require "../config/database.php";
require "../models/Estudiante.php";
$db=(new Database())->conectar();
$est=new Estudiante($db);

if($_POST){
    $est->crear($_POST);
    header("Location: estudiantes.php");
}
?>
<form method="POST">
<input name="identificacion"><br>
<input name="apellidos"><br>
<input name="nombres"><br>
<input name="email"><br>
<button>Guardar</button>
</form>
