<?php
class Usuario {
    private $conn;
    private $table = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function registrar($data) {
        $sql = "INSERT INTO usuarios (identificacion, apellidos, nombres, usuario, clavehash)
                VALUES (:identificacion, :apellidos, :nombres, :usuario, :clavehash)";
        $stmt = $this->conn->prepare($sql);
        $hash = password_hash($data['clave'], PASSWORD_DEFAULT);

        return $stmt->execute([
            ':identificacion'=>$data['identificacion'],
            ':apellidos'=>$data['apellidos'],
            ':nombres'=>$data['nombres'],
            ':usuario'=>$data['usuario'],
            ':clavehash'=>$hash
        ]);
    }

    public function login($usuario, $clave) {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE usuario=:usuario");
        $stmt->execute([':usuario'=>$usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($clave,$user['clavehash'])){
            return $user;
        }
        return false;
    }
}
