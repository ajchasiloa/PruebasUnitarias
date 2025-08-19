<?php
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli('localhost', 'root', '', 'tech_store');

    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validar campos vacíos
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Por favor, completa todos los campos.";
    } elseif ($password !== $confirm_password) {
        $error = "Las contraseñas no coinciden.";
    } else {
        // Verificar si el usuario ya existe
        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $error = "El nombre de usuario ya está en uso.";
        } else {
            // Insertar usuario nuevo (sin hashing para ejemplo simple)
            $sql_insert = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'customer')";
            if ($conn->query($sql_insert) === TRUE) {
                $success = "Cuenta creada exitosamente. <a href='login.php'>Inicia sesión aquí</a>.";
            } else {
                $error = "Error al crear la cuenta: " . $conn->error;
            }
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Crear Cuenta - Tienda Tecnología</title>
    <style>
        /* Mismo estilo base que login.php */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body, html {
            height: 100%;
            background: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-container {
            background: #fff;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }

        .register-container img {
            width: 100px;
            margin-bottom: 20px;
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input[type="text"],
        input[type="password"] {
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1.8px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #3f51b5;
            outline: none;
        }

        button {
            padding: 12px;
            background-color: #3f51b5;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #2c3a99;
        }

        .message {
            margin-bottom: 15px;
            font-weight: 600;
        }

        .error {
            color: #e74c3c;
        }

        .success {
            color: #27ae60;
        }

        .footer-links {
            margin-top: 15px;
            font-size: 14px;
        }

        .footer-links a {
            color: #3f51b5;
            text-decoration: none;
            margin: 0 5px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #2c3a99;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Misma imagen o logo -->
        <img src="https://cdn-icons-png.flaticon.com/512/906/906175.png" alt="Logo Tienda Tecnología" />
        <h2>Crear una cuenta</h2>

        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php else: ?>
            <form method="POST" action="">
                <input type="text" name="username" placeholder="Usuario" required autofocus />
                <input type="password" name="password" placeholder="Contraseña" required />
                <input type="password" name="confirm_password" placeholder="Confirmar contraseña" required />
                <button type="submit">Registrar</button>
            </form>
        <?php endif; ?>

        <div class="footer-links">
            <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
        </div>
    </div>
</body>
</html>
