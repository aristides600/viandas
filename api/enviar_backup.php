<?php

<<<<<<< HEAD
// Importar las clases de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Incluir archivos de PHPMailer (asegúrate de que esta ruta sea correcta)
require 'C:/xampp/htdocs/vianda/PHPMailer-master/src/Exception.php';
require 'C:/xampp/htdocs/vianda/PHPMailer-master/src/PHPMailer.php';
require 'C:/xampp/htdocs/vianda/PHPMailer-master/src/SMTP.php';

// Directorio donde se almacenan los backups
$backupDirectory = 'C:/xampp/htdocs/vianda/backup';

// Obtener el archivo más reciente de la carpeta de backups
$files = glob($backupDirectory . '/*.sql'); // Asumiendo que los backups son archivos .sql
usort($files, function($a, $b) {
    return filemtime($b) - filemtime($a);
});
$backupFilePath = $files[0] ?? ''; // Tomar el más reciente o asignar vacío si no hay archivos

if (!$backupFilePath) {
    die('No se encontraron archivos de respaldo en la carpeta especificada.');
=======
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/backup_util.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer-master/src/SMTP.php';

$backupDirectory = backupDir();
$requested = basename($_GET['archivo'] ?? $_POST['archivo'] ?? '');

if ($requested !== '') {
    if (!backupNombreValido($requested)) {
        responderBackup(['ok' => false, 'error' => 'Nombre de archivo invalido.'], 400);
    }
    $backupFilePath = $backupDirectory . DIRECTORY_SEPARATOR . $requested;
    if (!is_file($backupFilePath)) {
        responderBackup(['ok' => false, 'error' => 'El backup indicado no existe.'], 404);
    }
} else {
    $files = glob($backupDirectory . '/backup_dieta_*.sql') ?: [];
    usort($files, static function ($a, $b) {
        return filemtime($b) <=> filemtime($a);
    });
    $backupFilePath = $files[0] ?? '';
}

if ($backupFilePath === '' || !is_file($backupFilePath)) {
    responderBackup(['ok' => false, 'error' => 'No se encontraron archivos de respaldo.'], 404);
>>>>>>> d62bb61 (SISTEMA EN PRODUCCION SIN BANDEJAS)
}

$backupFileName = basename($backupFilePath);

<<<<<<< HEAD
// Configuración del correo
$mail = new PHPMailer(true);
try {
    // Configuración del servidor SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Servidor SMTP de Gmail
    $mail->SMTPAuth = true;
    $mail->Username = 'infointegralsistemas@gmail.com'; // Tu correo de Gmail
    $mail->Password = 'uvmuwpldtihytwol'; // Contraseña de aplicación (considera almacenarla de forma segura)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Encriptación STARTTLS
    $mail->Port = 587; // Puerto SMTP para STARTTLS

    // Destinatarios
    $mail->setFrom('infointegralsistemas@gmail.com', 'InfoSys');
    $mail->addAddress('infointegralsistemas@gmail.com'); // Correo destinatario

    // Archivos adjuntos
    if (file_exists($backupFilePath)) {
        $mail->addAttachment($backupFilePath, $backupFileName);
    } else {
        throw new Exception('El archivo de respaldo no existe.');
    }

    // Contenido del correo
    $mail->isHTML(true);
    $mail->Subject = 'Backup de la base de datos - ' . date('d/m/Y');
    $mail->Body    = 'Adjunto el backup realizado el ' . date('d/m/Y H:i:s') . '.';

    // Enviar el correo
    $mail->send();
    echo 'Correo enviado con éxito';
} catch (Exception $e) {
    echo "No se pudo enviar el correo. Error: {$mail->ErrorInfo}";
}

?>
=======
$mail = new PHPMailer(true);
try {
    $conn->exec("
        CREATE TABLE IF NOT EXISTS backup_estado (
            id TINYINT PRIMARY KEY,
            ultimo_envio DATETIME NOT NULL,
            archivo_ultimo_envio VARCHAR(255) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $stmtBackup = $conn->prepare("
        INSERT INTO backup_estado (id, ultimo_envio, archivo_ultimo_envio)
        VALUES (1, NOW(), :archivo)
        ON DUPLICATE KEY UPDATE
            ultimo_envio = VALUES(ultimo_envio),
            archivo_ultimo_envio = VALUES(archivo_ultimo_envio)
    ");
    $stmtBackup->execute([':archivo' => $backupFileName]);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'infointegralsistemas@gmail.com';
    $mail->Password = 'uvmuwpldtihytwol';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('infointegralsistemas@gmail.com', 'InfoSys');
    $mail->addAddress('infointegralsistemas@gmail.com');
    $mail->addAddress('cibalo@tierradelfuego.gob.ar');

    $mail->addAttachment($backupFilePath, $backupFileName);
    $mail->isHTML(true);
    $mail->Subject = 'Backup de la base de datos - ' . date('d/m/Y');
    $mail->Body = 'Adjunto el backup realizado el ' . date('d/m/Y H:i:s') . '.';

    $mail->send();
    responderBackup([
        'ok' => true,
        'archivo' => $backupFileName,
        'mensaje' => 'Correo enviado con exito: ' . $backupFileName,
    ]);
} catch (Exception $e) {
    responderBackup([
        'ok' => false,
        'error' => 'No se pudo enviar el correo. ' . $mail->ErrorInfo,
    ], 500);
}
>>>>>>> d62bb61 (SISTEMA EN PRODUCCION SIN BANDEJAS)
