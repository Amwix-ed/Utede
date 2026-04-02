<?php
require_once "../config/database.php";
require_once "../utils/sanitizar.php";

$db = new Database();
$conn = $db->connect();

if(isset($_POST['crear'])) {
    $stmt = $conn->prepare("INSERT INTO estudiantes VALUES(NULL,?,?,?,?)");
    $stmt->execute([
        limpiar($_POST['identificacion']),
        limpiar($_POST['apellidos']),
        limpiar($_POST['nombres']),
        limpiar($_POST['email'])
    ]);
    header("Location: ../views/estudiantes.php");
}

if(isset($_POST['editar'])) {
    $stmt = $conn->prepare("UPDATE estudiantes SET identificacion=?, apellidos=?, nombres=?, email=? WHERE id_estudiantes=?");
    $stmt->execute([
        $_POST['identificacion'],
        $_POST['apellidos'],
        $_POST['nombres'],
        $_POST['email'],
        $_POST['id']
    ]);
    header("Location: ../views/estudiantes.php");
}
?>