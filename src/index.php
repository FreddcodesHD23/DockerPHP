<?php

declare(strict_types=1);

$host = "mysql";
$database = "practica";
$user = "root";
$password = "123456";

try {
    $conexion = new mysqli($host, $user, $password, $database);

    if ($conexion->connect_errno) {
        throw new Exception($conexion->connect_error);
    }

    $fecha = date("d/m/Y H:i:s");

} catch (Exception $e) {
    die("
        <h2>Error de conexión</h2>
        <p>No fue posible establecer conexión con la base de datos.</p>
        <p><strong>Detalle:</strong> {$e->getMessage()}</p>
    ");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hola Mundo - Docker + PHP + MySQL</title>

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f4f4f4;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            margin:0;
        }

        .card{
            width:500px;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 20px rgba(0,0,0,.15);
            text-align:center;
        }

        h1{
            color:#0d6efd;
        }

        .ok{
            color:green;
            font-weight:bold;
        }

        p{
            margin:8px;
        }
    </style>
</head>

<body>

<div class="card">

<h1>Hola Mundo</h1>

<p>Aplicación Web con Docker Compose</p>

<p class="ok">✔ Conexión exitosa con MySQL</p>

<hr>

<p><strong>Servidor:</strong> PHP 8.2 + Apache</p>

<p><strong>Base de datos:</strong> MySQL 8.0</p>

<p><strong>Base utilizada:</strong> <?php echo $database; ?></p>

<p><strong>Fecha:</strong> <?php echo $fecha; ?></p>

</div>

</body>
</html>

<?php
$conexion->close();
?>