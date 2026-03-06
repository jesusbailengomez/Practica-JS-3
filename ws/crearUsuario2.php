<?php
require "accesoPDO.php";

header('Content-Type: application/json');

$response = [
    "success" => false,
    "message" => "",
    "data" => null
];

try {

    if (
        !isset($_POST["nombre"]) ||
        !isset($_POST["apellidos"]) ||
        !isset($_POST["password"]) ||
        !isset($_POST["telefono"]) ||
        !isset($_POST["email"]) ||
        !isset($_POST["sexo"]) ||
        !isset($_POST["fecha_nacimiento"])
    ) {
        throw new Exception("Faltan datos obligatorios");
    }

    $nombre = trim($_POST["nombre"]);
    $apellidos = trim($_POST["apellidos"]);
    $password = trim($_POST["password"]);
    $telefono = trim($_POST["telefono"]);
    $email = trim($_POST["email"]);
    $sexo = trim($_POST["sexo"]);
    $fecha_nacimiento = $_POST["fecha_nacimiento"];

    $alumno = new accesoPDO();

    $idNuevo = $alumno->crearUsuario(
        $nombre,
        $apellidos,
        $password,
        $telefono,
        $email,
        $sexo,
        $fecha_nacimiento
    );

    $datosAlumno = $alumno->getUsuario($idNuevo);

    $response["success"] = true;
    $response["message"] = "Alumno creado correctamente";
    $response["data"] = $datosAlumno;

} catch (Exception $e) {

    $response["success"] = false;
    $response["message"] = $e->getMessage();
}

echo json_encode($response);