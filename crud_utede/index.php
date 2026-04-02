<?php
session_start();
require "config/database.php";
require "models/Usuario.php";

$db=(new Database())->conectar();
$user=new Usuario($db);

if($_POST){
    $login=$user->login($_POST['usuario'],$_POST['clave']);
    if($login){
        $_SESSION['user']=$login;
        header("Location: views/dashboard.php");
    }else{
        echo "Error login";
    }
}
?>
<form method="POST">
Usuario:<input name="usuario"><br>
Clave:<input type="password" name="clave"><br>
<button>Entrar</button>
</form>
<a href="views/register.php">Registrar</a>
