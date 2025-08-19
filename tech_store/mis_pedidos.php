<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'customer') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'tech_store');
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$username = $conn->real_escape_string($_SESSION['username']);

$stmt = $conn->prepare("SELECT * FROM orders WHERE customer_name = ? ORDER BY order_date DESC");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mis Pedidos - Tienda Tecnología</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #00bcd4;
            color: white;
        }
        tr:hover {
            background: #f0f8ff;
        }
        /* Responsive */
        @media(max-width:600px) {
            body {padding: 15px;}
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                display: none;
            }
            td {
                position: relative;
                padding-left: 50%;
                border-bottom: 1px solid #ddd;
                text-align: right;
            }
            td::before {
                position: absolute;
                top: 15px;
                left: 15px;
                width: 45%;
                white-space: nowrap;
                font-weight: 700;
                color: #00bcd4;
                text-align: left;
                content: attr(data-label);
            }
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back">&larr; Volver al Dashboard</a>
    <h1>Mis Pedidos</h1>

    <?php if ($result->num_rows == 0): ?>
        <p>No has realizado pedidos aún.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID Pedido</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Total</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td data-label="ID Pedido"><?php echo $row['id']; ?></td>
                        <td data-label="Producto"><?php echo htmlspecialchars($row['product_name']); ?></td>
                        <td data-label="Cantidad"><?php echo $row['quantity']; ?></td>
                        <td data-label="Precio Total">$<?php echo number_format($row['total_price'], 2); ?></td>
                        <td data-label="Estado"><?php echo htmlspecialchars($row['status']); ?></td>
                        <td data-label="Fecha"><?php echo date("d/m/Y H:i", strtotime($row['order_date'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>
