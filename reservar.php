<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = trim($_POST['nombre']);
  $email = trim($_POST['email']);
  $telefono = $_POST['telefono'];
  $cantidad = intval($_POST['cantidad']);

  // Validar cantidad de entradas
  if ($cantidad < 1 || $cantidad > 10) {
    die("Cantidad inválida.");
  }

  // Validar archivo subido
  if (!isset($_FILES['comprobante']) || $_FILES['comprobante']['error'] !== UPLOAD_ERR_OK) {
    die("Error al subir el comprobante.");
  }

  $archivo = $_FILES['comprobante'];
  $nombreOriginal = basename($archivo['name']);
  $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
  $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'pdf'];

  if (!in_array($extension, $extensionesPermitidas)) {
    die("Formato de archivo no permitido. Solo JPG, PNG o PDF.");
  }

  // Crear carpeta si no existe
  $carpeta = "assets/comprobante/";
  if (!file_exists($carpeta)) {
    mkdir($carpeta, 0755, true);
  }

  // Nombre único para el archivo
  $nombreUnico = uniqid("comprobante_") . "." . $extension;
  $rutaDestino = $carpeta . $nombreUnico;

  if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
    die("Error al guardar el archivo en el servidor.");
  }

  // Verificar disponibilidad de entradas
  $consulta = $conn->query("SELECT SUM(cantidad) AS total FROM bingo_reservas");
  $fila = $consulta->fetch_assoc();
  $total_reservadas = intval($fila['total']);

  if (($total_reservadas + $cantidad) > 253) {
    die("No hay suficientes asientos disponibles.");
  }

  // Insertar la reserva en la base de datos
  $stmt = $conn->prepare("INSERT INTO bingo_reservas (nombre, email,telefono, cantidad, comprobante) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssis", $nombre, $email, $telefono, $cantidad, $nombreUnico);

  if (!$stmt->execute()) {
    die("Error al guardar la reserva: " . $stmt->error);
  }

  $stmt->close();

  // Enviar correo de confirmación (opcional)
  $to = $email;
  $subject = "Confirmación de Reserva";
  $message = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Confirmación de Reserva</title>
</head>
<body style="margin:15px; padding:0; font-family:Arial, sans-serif;">
  <table align="center" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px; margin:40px auto; background-color:#ffffff; border-radius:12px; box-shadow:0 4px 16px rgba(0,0,0,0.08); overflow:hidden; border: 1px solid black;">
    <tr>
      <td style="background-color:#1a73e8; padding:20px 30px;">
        <h2 style="color:#ffffff; margin:0;">🎉 Confirmación de Reserva 🎉</h2>
      </td>
    </tr>
    <tr>
      <td style="padding:30px;">
        <p style="font-size:16px; color:#333333;">Hola <strong>' . htmlspecialchars($nombre) . '</strong>,</p>
        <p style="font-size:16px; color:#333333;">Tu reserva para el <strong>Bingo Escolar</strong> ha sido registrada exitosamente. Aquí están los detalles:</p>

        <table cellpadding="10" cellspacing="0" width="100%" style="background-color:#f9f9f9; border-radius:8px; margin-top:20px; font-size:15px;">
          <tr>
            <td><strong>👪 Nombre:</strong></td>
            <td>' . htmlspecialchars($nombre) . '</td>
          </tr>
          <tr>
            <td><strong>📧 Email:</strong></td>
            <td>' . htmlspecialchars($email) . '</td>
          </tr>
          <tr>
            <td><strong>📱 Teléfono:</strong></td>
            <td>' . htmlspecialchars($telefono) . '</td>
          </tr>
          <tr>
            <td><strong>🪑 Cantidad de Asientos:</strong></td>
            <td>' . intval($cantidad) . '</td>
          </tr>
          <tr>
            <td><strong>🕡 Hora del evento:</strong></td>
            <td>18:30</td>
          </tr>
          <tr>
            <td><strong>📌 Lugar del evento:</strong></td>
            <td>Saint Gabriel´s School</td>
          </tr>
        </table>

        <p style="font-size:16px; color:#333333; margin-top:30px;">Gracias por tu participación. ¡Nos vemos en el evento!</p>

        <div style="margin-top:40px; text-align:center;">
          <p style="color:#888888; font-size:13px;">Organiza: Asociación de Padres y Apoderados<br>Saint Gabriel’s School</p>
        </div>
      </td>
    </tr>
  </table>
</body>
</html>
';


  $headers = 'MIME-Version: 1.0' . "\r\n";
  $headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
  $headers .= 'From: Asociación de padres y apoderados del Saint Gabriel\'s School <contacto@facundogonzalezvivo.cl>' . "\r\n";


  mail($to, $subject, $message, $headers);

  // Redirigir a página de confirmación
  header("Location: confirmacion.php");
  exit();
}