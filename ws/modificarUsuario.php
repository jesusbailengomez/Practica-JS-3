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
        throw new Exception("ID no válido");
    }

    $id = intval($input["id"]);

    $alumno = new accesoPDO();

    
    $usuarioExistente = $alumno->getUsuario($id);

    if (!$usuarioExistente) {
        throw new Exception("El alumno no existe");
    }

    $datosActualizar = [];

    $camposPermitidos = [
        "nombre",
        "apellidos",
        "telefono",
        "email",
        "sexo"
    ];

    foreach ($camposPermitidos as $campo) {
        if (isset($input[$campo]) && trim($input[$campo]) !== "") {
            $datosActualizar[$campo] = trim($input[$campo]);
        }
    }

    if (empty($datosActualizar)) {
        throw new Exception("No se enviaron datos para modificar");
    }

    $filas = $alumno->modificarUsuario($id, $datosActualizar);

    $usuarioActualizado = $alumno->getUsuario($id);

    $response["success"] = true;
    $response["message"] = "Alumno modificado correctamente";
    $response["data"] = $usuarioActualizado;

} catch (Exception $e) {

    $response["success"] = false;
    $response["message"] = $e->getMessage();
}

echo json_encode($response);
?>