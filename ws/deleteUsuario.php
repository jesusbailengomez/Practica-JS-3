<?php
require "accesoPDO.php";

header('Content-Type: application/json');

$response = [
    "success" => false,
    "message" => "",
    "data" => null
];

try {

    
    $input = json_decode(file_get_contents("php://input"), true);

    if (!isset($input["id"]) || !is_numeric($input["id"])) {
        throw new Exception("ID inválido");
    }

    $id = intval($input["id"]);

    $alumno = new accesoPDO();

    
    $datosAlumno = $alumno->getUsuario($id);

    if (!$datosAlumno) {
        throw new Exception("Usuario no encontrado");
    }

    
    $filasAfectadas = $alumno->deleteUsuario($id);

    if ($filasAfectadas > 0) {

        $response["success"] = true;
        $response["message"] = "Usuario eliminado correctamente";
        $response["data"] = $datosAlumno;

    } else {

        throw new Exception("No se pudo eliminar el usuario");

    }

} catch (Exception $e) {

    $response["success"] = false;
    $response["message"] = $e->getMessage();
    $response["data"] = null;

}

echo json_encode($response);
?>