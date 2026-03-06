<?php
    require_once __DIR__ . '/interfaces/ItoJson.php';
    require_once __DIR__ . '/models/User.php';


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
        $nombre = $_POST['nombre'] ?? '';
        $apellidos = $_POST['apellidos'] ?? '';
        $pass = $_POST['password'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $email = $_POST['email'] ?? '';
        $sexo = $_POST['sexo'] ?? '';

        $user = new User($nombre,$apellidos,$pass,$telefono,$email,$sexo);

        $datos = "$nombre | $apellidos | $pass | $telefono | $email | $sexo" . PHP_EOL;

        file_put_contents(__DIR__.'datos.txt', $datos, FILE_APPEND | LOCK_EX);
}
