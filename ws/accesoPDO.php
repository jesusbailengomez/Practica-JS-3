<?php
require "conexion.php";

class accesoPDO extends Conexion{
	
	public function __construct(){
		
		parent::__construct();
		
		
	} 
	public function getUsuario($id){
		
		$sql="select * from alumno where id=:datos";
		$sentencia=$this->conexion_db->prepare($sql);
		$sentencia->execute(array(':datos'=>$id));
		$resultado=$sentencia->fetch(PDO::FETCH_ASSOC);
		$sentencia->closeCursor();


		return $resultado;
		
		
	}

	public function getAllUsuarios(){
		
		$sql="select * from alumno";
		$sentencia=$this->conexion_db->prepare($sql);
		$sentencia->execute();
		$resultado=$sentencia->fetchAll(PDO::FETCH_ASSOC);
		
		return $resultado;
		
		
	}

	public function deleteUsuario($id){

    $sql = "delete FROM alumno WHERE id = :id";
    $sentencia = $this->conexion_db->prepare($sql);
    $sentencia->execute(array(':id' => $id));

    return $sentencia->rowCount();
	}



	public function crearUsuario($nombre, $apellidos, $password, $telefono, $email, $sexo, $fecha_nacimiento){

        $sql = "insert INTO alumno 
                (nombre, apellidos, password, telefono, email, sexo, fecha_nacimiento)
                VALUES
                (:nombre, :apellidos, :password, :telefono, :email, :sexo, :fecha_nacimiento)";

        $stmt = $this->conexion_db->prepare($sql);

        $stmt->execute([
            ':nombre' => $nombre,
            ':apellidos' => $apellidos,
            ':password' => $password,
            ':telefono' => $telefono,
            ':email' => $email,
            ':sexo' => $sexo,
            ':fecha_nacimiento' => $fecha_nacimiento
        ]);

        return $this->conexion_db->lastInsertId();
    }

	public function modificarUsuario($id, $datos){

		$campos = [];
		$valores = [];

		foreach ($datos as $campo => $valor) {
			$campos[] = "$campo = :$campo";
			$valores[":$campo"] = $valor;
		}

		if (empty($campos)) {
			return false; 
		}

		$sql = "update alumno SET " . implode(", ", $campos) . " WHERE id = :id";

		$valores[":id"] = $id;

		$stmt = $this->conexion_db->prepare($sql);
		$stmt->execute($valores);

		return $stmt->rowCount();
	}
	
}

?>