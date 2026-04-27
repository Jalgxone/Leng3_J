<?php

// Cargamos todas las clases automáticamente usando Composer
require_once __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Database;
use App\Infrastructure\PDORepository;
use App\Application\AuthService;

session_start();

// Inicializamos los servicios
$db = Database::getConnection();
$userRepository = new PDORepository($db);
$authService = new AuthService($userRepository);

$message = '';
$messageType = '';
$mode = $_GET['mode'] ?? 'login'; // login o register

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'register') {
        $result = $authService->register($_POST['username'], $_POST['email'], $_POST['password']);
        if ($result->isSuccess()) {
            $message = $result->getValue();
            $messageType = 'success';
            $mode = 'login';
        } else {
            $message = $result->getError();
            $messageType = 'error';
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'login') {
        $result = $authService->login($_POST['username'], $_POST['password']);
        if ($result->isSuccess()) {
            $_SESSION['user'] = $result->getValue()->getUsername();
            header('Location: dash.php');
            exit;
        } else {
            $message = $result->getError();
            $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $mode === 'login' ? 'Iniciar Sesión' : 'Registro'; ?> | SecureSystem</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1><?php echo $mode === 'login' ? 'Bienvenido' : 'Crear Cuenta'; ?></h1>
    <p class="subtitle"><?php echo $mode === 'login' ? 'Ingresa tus credenciales para continuar' : 'Únete a nuestra plataforma segura'; ?></p>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="action" value="<?php echo $mode; ?>">
        
        <div class="form-group">
            <label for="username">Usuario</label>
            <input type="text" id="username" name="username" required placeholder="tu_usuario">
        </div>

        <?php if ($mode === 'register'): ?>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required placeholder="correo@ejemplo.com">
        </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>

        <button type="submit">
            <?php echo $mode === 'login' ? 'Entrar' : 'Registrarse'; ?>
        </button>
    </form>

    <div class="switch-mode">
        <?php if ($mode === 'login'): ?>
            ¿No tienes cuenta? <a href="?mode=register">Regístrate aquí</a>
        <?php else: ?>
            ¿Ya tienes cuenta? <a href="?mode=login">Inicia sesión</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
