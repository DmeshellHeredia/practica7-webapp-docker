<?php
// Aplicación "Hola Mundo" que se conecta a MySQL y registra cada visita.
// Las credenciales se reciben como variables de entorno definidas en docker-compose.yml.
$host     = getenv("DB_HOST");
$dbname   = getenv("DB_NAME");
$user     = getenv("DB_USER");
$password = getenv("DB_PASSWORD");

$conectado = false;
$total     = 0;
$error     = "";

try {
    // Conexión a MySQL mediante PDO.
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    // Lanzar excepciones ante cualquier error para poder capturarlas.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Crear la tabla de visitas si aún no existe.
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS visitas (
            id    INT AUTO_INCREMENT PRIMARY KEY,
            fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Registrar la visita actual.
    $pdo->exec("INSERT INTO visitas () VALUES ()");

    // Contar el total de visitas registradas.
    $stmt  = $pdo->query("SELECT COUNT(*) AS total FROM visitas");
    $total = (int) $stmt->fetch(PDO::FETCH_ASSOC)["total"];

    $conectado = true;
} catch (PDOException $e) {
    // Si falla la conexión, guardamos el mensaje para mostrarlo en pantalla.
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica 7 - Web App con Docker</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #f4f6f8;
            color: #1f2933;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 2.5rem 3rem;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            text-align: center;
            max-width: 480px;
        }
        h1 { margin-top: 0; }
        .ok    { color: #1a7f37; font-weight: 600; }
        .error { color: #b42318; font-weight: 600; }
        .total {
            font-size: 1.4rem;
            margin-top: 1rem;
            padding: 0.6rem 1rem;
            background: #eef2ff;
            border-radius: 8px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Hola Mundo desde Docker</h1>

        <?php if ($conectado): ?>
            <p class="ok">✅ La aplicación PHP se conectó correctamente a MySQL.</p>
            <p>Cada vez que recargas la página se registra una nueva visita en la base de datos.</p>
            <p class="total">Total de visitas registradas: <strong><?= $total ?></strong></p>
        <?php else: ?>
            <p class="error">❌ No se pudo conectar a MySQL.</p>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
