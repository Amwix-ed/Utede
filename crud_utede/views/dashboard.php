<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: ../index.php");
?>
<h2>Dashboard</h2>
<a href="estudiantes.php">Estudiantes</a><br>
<a href="../logout.php">Salir</a>
