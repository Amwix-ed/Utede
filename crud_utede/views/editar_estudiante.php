<?php
require "../config/database.php";
require "../models/Estudiante.php";
$db=(new Database())->conectar();
$est=new Estudiante($db);
$id=$_GET['id'];
$data=$est->obtener($id);

if($_POST){
    $_POST['id']=$id;
    $est->actualizar($_POST);
    header("Location: estudiantes.php");
}
?>
<form method="POST">
<input name="identificacion" value="<?= $data['identificacion'] ?>"><br>
<input name="apellidos" value="<?= $data['apellidos'] ?>"><br>
<input name="nombres" value="<?= $data['nombres'] ?>"><br>
<input name="email" value="<?= $data['email'] ?>"><br>
<button>Actualizar</button>
</form>
