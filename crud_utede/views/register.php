<?php
require "../config/database.php";
require "../models/Usuario.php";
$db=(new Database())->conectar();
$user=new Usuario($db);

if($_POST){
    $user->registrar($_POST);
    header("Location: ../index.php");
}
?>
<form method="POST">
<input name="identificacion" placeholder="ID"><br>
<input name="apellidos" placeholder="Apellidos"><br>
<input name="nombres" placeholder="Nombres"><br>
<input name="usuario" placeholder="Usuario"><br>
<input type="password" name="clave"><br>
<button>Registrar</button>
</form>
