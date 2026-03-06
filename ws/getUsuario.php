<?php
require "accesoPDO.php";

header('Content-Type: application/json');

$response = [
    "success" => false,
    "message" => "",
    "data" => null
];

try {

    $alumno = new accesoPDO();

    
    if (isset($_GET["id"]) && is_numeric($_GET["id"])) {

        $id = intval($_GET["id"]);
        $resultado = $alumno->getUsuario($id);

        if ($resultado) {
            $response["success"] = true;
            $response["message"] = "Usuario encontrado";
            $response["data"] = $resultado;
        } else {
            $response["success"] = false;
            $response["message"] = "Usuario no encontrado";
            $response["data"] = null;
        }

    } else {
        
        $resultado = $alumno->getAllUsuarios();

        $response["success"] = true;
        $response["message"] = "ID inválido. Mostrando lista completa de usuarios.";
        $response["data"] = $resultado;
    }

} catch (Exception $e) {

    $response["success"] = false;
    $response["message"] = "Error: " . $e->getMessage();
    $response["data"] = null;
}

echo json_encode($response);

?>