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

$result = $conn->query("SELECT * FROM products WHERE stock > 0 ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Catálogo de Productos - Tienda Tecnología</title>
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
        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
            gap: 25px;
        }
        .product {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }
        .product h3 {
            color: #007acc;
            margin-bottom: 10px;
        }
        .product p.description {
            flex-grow: 1;
            font-size: 0.9rem;
            margin-bottom: 15px;
            color: #555;
        }
        .product .price {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: #00bcd4;
        }
        .product .stock {
            font-size: 0.85rem;
            color: #777;
            margin-bottom: 15px;
        }
        /* Responsive */
        @media(max-width:480px) {
            body {padding: 15px;}
            .product-list {grid-template-columns: 1fr;}
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back">&larr; Volver al Dashboard</a>
    <h1>Catálogo de Productos</h1>

    <div class="product-list">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="product">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="description"><?php echo htmlspecialchars($row['description']); ?></p>
                <div class="price">$<?php echo number_format($row['price'], 2); ?></div>
                <div class="stock">Stock disponible: <?php echo $row['stock']; ?></div>
            </div>
        <?php endwhile; ?>
    </div>

</body>
</html>
