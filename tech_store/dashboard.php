<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard - Tienda Tecnología</title>
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #121212;
            color: #e0e0e0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: #1f1f1f;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.7);
        }

        header h1 {
            font-weight: 700;
            font-size: 1.8rem;
            color: #00bcd4; /* color cyan tecnológico */
            letter-spacing: 2px;
        }

        header .logout-btn {
            background: #e91e63;
            border: none;
            color: white;
            padding: 10px 18px;
            font-size: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            font-weight: 600;
        }

        header .logout-btn:hover {
            background: #ad1457;
        }

        main {
            flex: 1;
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #00bcd4;
        }

        .role-info {
            font-size: 1.1rem;
            margin-bottom: 30px;
            color: #b0bec5;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: #1e1e1e;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            color: inherit;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 188, 212, 0.6);
        }

        .card img {
            width: 60px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #00bcd4;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .card p {
            color: #cfd8dc;
            font-size: 1rem;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .card ul {
            margin-left: 20px;
            list-style: disc;
            color: #b0bec5;
        }

        /* Responsive para móviles */
        @media (max-width: 480px) {
            header, main {
                padding: 20px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Tienda Tecnología</h1>
        <a href="logout.php" class="logout-btn">Cerrar sesión</a>
    </header>

    <main>
        <h2>Bienvenido <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
        <p class="role-info">Tu rol: <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong></p>

        <div class="cards-container">
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="productos.php" class="card">
                    <img src="https://cdn-icons-png.flaticon.com/512/263/263115.png" alt="Gestión de Productos" />
                    <h3>Gestión de Productos</h3>
                    <p>Añade, edita o elimina productos en la tienda para mantener el catálogo actualizado.</p>
                    <p><strong>Funciones:</strong></p>
                    <ul>
                        <li>Agregar nuevos dispositivos tecnológicos.</li>
                        <li>Actualizar precios y descripciones.</li>
                        <li>Gestionar stock y disponibilidad.</li>
                        <li>Subir imágenes y videos de productos.</li>
                    </ul>
                </a>

                <a href="pedidos.php" class="card">
                    <img src="https://cdn-icons-png.flaticon.com/512/833/833314.png" alt="Pedidos" />
                    <h3>Pedidos</h3>
                    <p>Revisa, procesa y administra los pedidos realizados por los clientes.</p>
                    <p><strong>Funciones:</strong></p>
                    <ul>
                        <li>Ver detalles de cada pedido.</li>
                        <li>Actualizar estado (pendiente, enviado, entregado).</li>
                        <li>Gestionar devoluciones y reclamaciones.</li>
                        <li>Generar reportes de ventas.</li>
                    </ul>
                </a>

                <a href="usuarios.php" class="card">
                    <img src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png" alt="Usuarios" />
                    <h3>Usuarios</h3>
                    <p>Administra las cuentas de clientes y otros administradores.</p>
                    <p><strong>Funciones:</strong></p>
                    <ul>
                        <li>Crear, editar o eliminar usuarios.</li>
                        <li>Asignar roles y permisos.</li>
                        <li>Restablecer contraseñas.</li>
                        <li>Monitorear actividad y accesos.</li>
                    </ul>
                </a>
            <?php else: ?>
    <a href="catalogo.php" class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/2917/2917992.png" alt="Catálogo de Productos" />
        <h3>Catálogo de Productos</h3>
        <p>Explora los últimos gadgets y dispositivos tecnológicos disponibles.</p>
    </a>
    <a href="mis_pedidos.php" class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/1077/1077035.png" alt="Mis Pedidos" />
        <h3>Mis Pedidos</h3>
        <p>Consulta el estado y detalles de tus compras realizadas.</p>
    </a>
    <a href="soporte.php" class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/5977/5977590.png" alt="Soporte" />
        <h3>Soporte</h3>
        <p>Contacta con nuestro equipo para resolver cualquier duda o problema.</p>
    </a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
