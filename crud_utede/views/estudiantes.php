<?php
require "../config/database.php";
require "../models/Estudiante.php";
$db=(new Database())->conectar();
$est=new Estudiante($db);
$data=$est->listar();
?>
<a href="crear_estudiante.php">Nuevo</a>
<table border="1">
<?php foreach($data as $e): ?>
<tr>
<td><?= $e['id_estudiantes'] ?></td>
<td><?= $e['nombres'] ?></td>
<td><a href="editar_estudiante.php?id=<?= $e['id_estudiantes'] ?>">Editar</a></td>
</tr>
<?php endforeach; ?>
</table>
