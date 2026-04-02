<?php
require_once "../config/database.php";
require_once "../utils/sanitizar.php";

session_start();

$db = new Database();
$conn = $db->connect();

if(isset($_POST['registro'])) {
    $usuario = limpiar($_POST['usuario']);
    $clave = password_hash($_POST['clave'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO usuarios (usuario, clavehash) VALUES (:usuario, :clave)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':usuario'=>$usuario, ':clave'=>$clave]);
}

if(isset($_POST['login'])) {
    $usuario = limpiar($_POST['usuario']);
    $clave = $_POST['clave'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario=:usuario");
    $stmt->execute([':usuario'=>$usuario]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($clave, $user['clavehash'])) {
        $_SESSION['usuario'] = $user['usuario'];
        header("Location: ../views/dashboard.php");
    } else {
        echo "Error";
    }
}
?>