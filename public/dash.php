<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal | SecureSystem</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h1>¡Hola, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
    <p class="subtitle">Has iniciado sesión correctamente usando una arquitectura limpia.</p>
    
    <div style="text-align: center; margin-top: 2rem;">
        <a href="logout.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Cerrar Sesión</a>
    </div>
</div>

</body>
</html>
