<?php
session_start();

if ($_POST) {
    if ($_POST['usuario'] === 'admin' && $_POST['clave'] === 'bingo2025') {
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit();
    }
    $error = "Credenciales inválidas";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso Administrador - Bingo Night</title>
    <link rel="icon" type="image/x-icon" href="../assets/logo.ico">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f3f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #333;
        }

        input[type="text"],
        input[type="password"] {

            width: 93%;
            padding: 0.8rem;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }

        button {
            width: 100%;
            background: #1a73e8;
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #1558b0;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        @media (max-width: 500px) {
            .login-container {
                margin: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Acceso Administrador</h2>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="clave" placeholder="Contraseña" required><br><br>
            <button type="submit" style="background-color: #43a047;">Ingresar</button><br><br>
            <a href="../index.php"
                style="width: 100%; background-color: #e53935; color: white; padding: 0.8rem 1.4rem; text-decoration: none; border-radius: 8px; font-weight:bold; font-size: 1.1rem; transition: background-color 0.2s ease; text-align: center; box-sizing: border-box;">Volver</a>
        </form>
    </div>
</body>

</html>