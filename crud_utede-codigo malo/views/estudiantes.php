<?php
require_once "../config/database.php";
$db = new Database();
$conn = $db->connect();
$data = $conn->query("SELECT * FROM estudiantes");
?>
<a href="crear_estudiante.php">Nuevo</a>
<table border="1">
<?php foreach($data as $row){ ?>
<tr>
<td><?= $row['nombres'] ?></td>
</tr>
<?php } ?>
</table>