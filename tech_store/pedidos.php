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

// Cambiar estado del pedido
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];

    $allowed_status = ['Pendiente', 'Enviado', 'Entregado'];
    if (in_array($new_status, $allowed_status)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $new_status, $order_id);
        if ($stmt->execute()) {
            $message = "Estado del pedido actualizado correctamente.";
        } else {
            $message = "Error al actualizar estado: " . $conn->error;
        }
        $stmt->close();
    } else {
        $message = "Estado no válido.";
    }
}

// Obtener lista de pedidos ordenados por fecha
$result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Pedidos - Tienda Tecnología</title>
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

        select.status-select {
            background: #121212;
            color: #e0e0e0;
            border: 1.5px solid #00bcd4;
            border-radius: 6px;
            padding: 6px 8px;
            font-weight: 600;
            cursor: pointer;
        }

        button.update-btn {
            background: #00bcd4;
            border: none;
            color: #121212;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button.update-btn:hover {
            background: #0097a7;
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
            td:nth-of-type(2)::before { content: "Cliente"; }
            td:nth-of-type(3)::before { content: "Producto"; }
            td:nth-of-type(4)::before { content: "Cantidad"; }
            td:nth-of-type(5)::before { content: "Precio total"; }
            td:nth-of-type(6)::before { content: "Estado"; }
            td:nth-of-type(7)::before { content: "Fecha"; }
            td:nth-of-type(8)::before { content: "Acción"; }
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back">&larr; Volver al Dashboard</a>
    <h1>Gestión de Pedidos</h1>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio total ($)</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo number_format($row['total_price'], 2); ?></td>
                <td>
                    <form method="POST" action="" style="margin:0;">
                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                        <select name="status" class="status-select">
                            <option value="Pendiente" <?php if ($row['status'] == 'Pendiente') echo 'selected'; ?>>Pendiente</option>
                            <option value="Enviado" <?php if ($row['status'] == 'Enviado') echo 'selected'; ?>>Enviado</option>
                            <option value="Entregado" <?php if ($row['status'] == 'Entregado') echo 'selected'; ?>>Entregado</option>
                        </select>
                </td>
                <td><?php echo date("d/m/Y H:i", strtotime($row['order_date'])); ?></td>
                <td>
                        <button type="submit" name="update_status" class="update-btn">Actualizar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
