<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'customer') {
    header("Location: login.php");
    exit();
}

$message_sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($subject == '' || $message == '') {
        $error = "Por favor completa todos los campos.";
    } else {
        // Aquí puedes agregar código para enviar email o guardar en BD
        $message_sent = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Soporte - Tienda Tecnología</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
            margin: 0; padding: 20px 40px;
        }
        h1 {
            color: #00bcd4;
            margin-bottom: 20px;
        }
        a.back {
            color: #00bcd4;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 30px;
            display: inline-block;
        }
        a.back:hover {
            text-decoration: underline;
        }
        form {
            background: white;
            padding: 25px;
            border-radius: 12px;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #007acc;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
            resize: vertical;
        }
        button {
            background: #00bcd4;
            border: none;
            color: white;
            padding: 12px 25px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
        }
        button:hover {
            background: #0097a7;
        }
        .error {
            color: #e74c3c;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .success {
            color: #27ae60;
            margin-bottom: 15px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back">&larr; Volver al Dashboard</a>
    <h1>Soporte</h1>

    <?php if ($message_sent): ?>
        <p class="success">Gracias por contactarnos, responderemos a la brevedad.</p>
    <?php else: ?>
        <?php if ($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="subject">Asunto:</label>
            <input type="text" id="subject" name="subject" required />

            <label for="message">Mensaje:</label>
            <textarea id="message" name="message" rows="6" required></textarea>

            <button type="submit">Enviar</button>
        </form>
    <?php endif; ?>
</body>
</html>
