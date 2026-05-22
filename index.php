<?php
// Simple PHP test page for Cloud / VPS project
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto Cloud - VPS AWS</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<header class="hero">
    <div class="overlay">
        <h1>Proyecto Cloud - 3er Trimestre</h1>
        <p>Servidor VPS desplegado en AWS Academy</p>
    </div>
</header>

<main class="container">

    <section class="card">
        <h2>Información del servidor</h2>
        <ul>
            <li><strong>IP del servidor:</strong> <?php echo $_SERVER['SERVER_ADDR']; ?></li>
            <li><strong>Cliente:</strong> <?php echo $_SERVER['REMOTE_ADDR']; ?></li>
            <li><strong>Servidor web:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></li>
        </ul>
    </section>

    <section class="card">
        <h2>Estado del sistema</h2>
        <p>Servidor activo y funcionando correctamente.</p>
    </section>

    <section class="card">
        <h2>Imagen Cloud</h2>
        <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa" alt="Cloud Image">
    </section>

</main>

<footer>
    <p>Proyecto ASIR - Cloud Computing</p>
</footer>

</body>
</html>