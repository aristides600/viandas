<?php
require_once __DIR__ . '/backup_util.php';
exigirAccesoBackup();

$nombre = basename($_GET['archivo'] ?? '');
if (!backupNombreValido($nombre)) {
    responderBackup(['ok' => false, 'error' => 'Nombre de archivo invalido.'], 400);
}

$ruta = backupDir() . DIRECTORY_SEPARATOR . $nombre;
if (!is_file($ruta)) {
    responderBackup(['ok' => false, 'error' => 'El backup no existe.'], 404);
}

header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="' . $nombre . '"');
header('Content-Length: ' . filesize($ruta));
header('X-Content-Type-Options: nosniff');
readfile($ruta);
exit;
