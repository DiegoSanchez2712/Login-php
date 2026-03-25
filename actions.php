<?php
    session_start();
    require_once 'db.php';

// Funciones de validación

    function verify_name($nombre) {
        $nombre_errors = [];
        $nombre = trim($nombre);

        if ($nombre === "") {
            $nombre_errors[] = "El nombre es obligatorio";
        }

        elseif (!preg_match("/^[a-zA-Z]+$/", $nombre)) {
            $nombre_errors[] = "El nombre solo puede contener letras";
        }
        return $nombre_errors;
    }

    function verify_email($email) {
        $email_errors = [];
        $email = trim($email);

        if ($email === "") {
            $email_errors[] = "El correo electrónico es obligatorio";
        }

        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email_errors[] = "El correo electrónico no es válido";
        }
        return $email_errors;
    }

    function verify_password($contraseña) {
        $contraseña_errors = [];
        $contraseña = trim($contraseña);

        if ($contraseña === "") {
            $contraseña_errors[] = "La contraseña es obligatoria";
        }

        elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $contraseña)) {
            $contraseña_errors[] = "La contraseña debe tener al menos 8 caracteres, una letra mayúscula, una letra minúscula, un número y un carácter especial";
        }
        return $contraseña_errors;
    }

    function verify_confirm_password($contraseña, $confirm_contraseña) {
        $confirm_contraseña_errors = [];
        $confirm_contraseña = trim($confirm_contraseña);

        if ($confirm_contraseña === "") {
            $confirm_contraseña_errors[] = "La confirmación de contraseña es obligatoria";
        }

        elseif ($contraseña !== $confirm_contraseña) {
            $confirm_contraseña_errors[] = "Las contraseñas no coinciden";
        }
        return $confirm_contraseña_errors;
    }

    function verify_resultado($resultado) {
        foreach ($resultado as $resultados => $datos) {
            if (!empty($datos['errores'])) {
                return true;
            }
            
        }
        return false;
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = $_POST['nombre'];
        $email = $_POST['email'];
        $contraseña = $_POST['contraseña'];
        $confirm_contraseña = $_POST['confirm_contraseña'];


        $resultado = [
            "nombre" => [
                "valor" => $nombre,
                "errores" => verify_name($nombre)
            ],
            "email" => [
                "valor" => $email,
                "errores" => verify_email($email)
            ],
            "contraseña" => [
                "valor" => $contraseña,
                "errores" => verify_password($contraseña)
            ],
            "confirm_contraseña" => [
                "valor" => $confirm_contraseña,
                "errores" =>  verify_confirm_password($contraseña, $confirm_contraseña)
            ]
        ];
    
    $convertir_contraseña = password_hash($contraseña, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, contraseña) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $convertir_contraseña);

        if (verify_resultado($resultado) === false && $stmt->execute()) {
            $_SESSION['success'] = "Registro exitoso";
        }
        else {
            $_SESSION['resultado'] = $resultado;
        }
        header("Location: index.php");
        exit();
    }

?>