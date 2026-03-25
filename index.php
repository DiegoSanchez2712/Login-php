<?php
session_start();

$resultado = $_SESSION['resultado'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['resultado']);
unset($_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="styles.css?v=1.0">
</head>
<body>


<div class="login-container">
    <?php if (!empty($success)) : ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>


    <h2>Crear Cuenta</h2>
    <form action="actions.php" method="POST">
        <input type="text" name="nombre" placeholder="Nombre completo"  >
        <?php if (!empty($resultado['nombre']['errores'] ?? [])) { 
            foreach ($resultado['nombre']['errores'] as $error){ 
                echo "<p class='error'>$error</p>";
            }
        } ?>
        
        <input type="email" name="email" placeholder="Correo electrónico" >
        <?php if (!empty($resultado['email']['errores'] ?? [])) { 
            foreach ($resultado['email']['errores'] as $error){ 
                echo "<p class='error'>$error</p>";
            }
        } ?>
        <input type="password" name="contraseña" placeholder="Contraseña" >
        <?php if (!empty($resultado['contraseña']['errores'] ?? [])) { 
            foreach ($resultado['contraseña']['errores'] as $error){ 
                echo "<p class='error'>$error</p>";
            }
        } ?>
        <input type="password" name="confirm_contraseña" placeholder="Confirmar contraseña" >
        <?php if (!empty($resultado['confirm_contraseña']['errores'] ?? [])) { 
            foreach ($resultado['confirm_contraseña']['errores'] as $error){ 
                echo "<p class='error'>$error</p>";
            }
        } ?>
        <button type="submit">Registrarse</button>
    </form>

</div>



</body>
</html>