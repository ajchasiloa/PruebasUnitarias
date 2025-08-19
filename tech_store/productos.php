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

// Agregar producto nuevo
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);

    if ($name == '' || $price <= 0 || $stock < 0) {
        $message = "Por favor ingresa datos válidos.";
    } else {
        $sql_insert = "INSERT INTO products (name, description, price, stock) VALUES ('$name', '$description', $price, $stock)";
        if ($conn->query($sql_insert)) {
            $message = "Producto agregado correctamente.";
        } else {
            $message = "Error al agregar producto: " . $conn->error;
        }
    }
}

// Eliminar producto
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: productos.php");
    exit();
}

// Obtener lista de productos
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Productos - Tienda Tecnología</title>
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
        form input[type="number"],
        form textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: none;
            font-size: 1rem;
        }

        form textarea {
            resize: vertical;
            height: 80px;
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
            td:nth-of-type(2)::before { content: "Nombre"; }
            td:nth-of-type(3)::before { content: "Descripción"; }
            td:nth-of-type(4)::before { content: "Precio"; }
            td:nth-of-type(5)::before { content: "Stock"; }
            td:nth-of-type(6)::before { content: "Acciones"; }
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back">&larr; Volver al Dashboard</a>
    <h1>Gestión de Productos</h1>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <h3>Agregar nuevo producto</h3>
        <input type="text" name="name" placeholder="Nombre del producto" required />
        <textarea name="description" placeholder="Descripción del producto"></textarea>
        <input type="number" name="price" step="0.01" placeholder="Precio" min="0" required />
        <input type="number" name="stock" placeholder="Stock" min="0" required />
        <button type="submit" name="add_product">Agregar producto</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio ($)</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
                <td><?php echo number_format($row['price'], 2); ?></td>
                <td><?php echo $row['stock']; ?></td>
                <td><a class="delete-btn" href="productos.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('¿Eliminar este producto?');">Eliminar</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
