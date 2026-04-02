<?php
class Estudiante {
    private $conn;
    public function __construct($db){ $this->conn=$db; }

    public function crear($data){
        $stmt=$this->conn->prepare("INSERT INTO estudiantes(identificacion,apellidos,nombres,email)
        VALUES(:identificacion,:apellidos,:nombres,:email)");
        return $stmt->execute($data);
    }

    public function listar(){
        return $this->conn->query("SELECT * FROM estudiantes")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtener($id){
        $stmt=$this->conn->prepare("SELECT * FROM estudiantes WHERE id_estudiantes=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($data){
        $stmt=$this->conn->prepare("UPDATE estudiantes SET identificacion=:identificacion,apellidos=:apellidos,nombres=:nombres,email=:email WHERE id_estudiantes=:id");
        return $stmt->execute($data);
    }
}
