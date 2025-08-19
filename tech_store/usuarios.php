<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'tech_store');
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$message = '';

// Agregar nuevo usuario
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = trim($_POST['password']);
    $role = $conn->real_escape_string($_POST['role']);

    if ($username == '' || $password == '' || !in_array($role, ['admin', 'customer'])) {
        $message = "Por favor completa todos los campos correctamente.";
    } else {
        // Verificar si usuario existe
        $res = $conn->query("SELECT * FROM users WHERE username='$username'");
        if ($res->num_rows > 0) {
            $message = "El usuario ya existe.";
        } else {
            // Insertar usuario (sin hashing para ejemplo simple)
            $sql_insert = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
            if ($conn->query($sql_insert)) {
                $message = "Usuario agregado correctamente.";
            } else {
                $message = "Error al agregar usuario: " . $conn->error;
            }
        }
    }
}

// Eliminar usuario
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Prevenir que el admin borre su propia cuenta (opcional)
    if ($id == $_SESSION['id']) {
        $message = "No puedes eliminar tu propia cuenta.";
    } else {
        $conn->query("DELETE FROM users WHERE id=$id");
        header("Location: usuarios.php");
        exit();
    }
}

// Obtener usuarios (excluyendo al actual para mostrar en la tabla)
$result = $conn->query("SELECT id, username, role FROM users ORDER BY username ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Usuarios - Tienda Tecnología</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #121212;
            color: #e0e0e0;
            margin: 0;
            padding: 20px 40px;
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

        .message {
            margin-bottom: 15px;
            font-weight: 600;
            color: #27ae60;
        }

        form {
            background: #1e1e1e;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 40px;
            max-width: 500px;
        }

        form input[type="text"],
        form input[type="password"],
        form select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: none;
            font-size: 1rem;
        }

        form button {
            background: #00bcd4;
            border: none;
            color: #121212;
            font-weight: 700;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
        }

        form button:hover {
            background: #0097a7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e1e1e;
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #333;
        }

        th {
            background: #263238;
            font-weight: 600;
        }

        tr:hover {
            background: #263238;
        }

        a.delete-btn {
            color: #e91e63;
            text-decoration: none;
            font-weight: 600;
        }

        a.delete-btn:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            th {
                display: none;
            }

            td {
                padding-left: 50%;
                position: relative;
                border-bottom: 1px solid #333;
            }

            td::before {
                position: absolute;
                top: 15px;
                left: 20px;
                width: 45%;
                white-space: nowrap;
                font-weight: 600;
                color: #00bcd4;
            }

            td:nth-of-type(1)::before { content: "ID"; }
            td:nth-of-type(2)::before { content: "Usuario"; }
            td:nth-of-type(3)::before { content: "Rol"; }
            td:nth-of-type(4)::before { content: "Acciones"; }
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back">&larr; Volver al Dashboard</a>
    <h1>Gestión de Usuarios</h1>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <h3>Agregar nuevo usuario</h3>
        <input type="text" name="username" placeholder="Usuario" required />
        <input type="password" name="password" placeholder="Contraseña" required />
        <select name="role" required>
            <option value="" disabled selected>Selecciona un rol</option>
            <option value="admin">Administrador</option>
            <option value="customer">Cliente</option>
        </select>
        <button type="submit" name="add_user">Agregar usuario</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['role']); ?></td>
                <td>
                    <a class="delete-btn" href="usuarios.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('¿Eliminar este usuario?');">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
