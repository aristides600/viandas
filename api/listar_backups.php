<?php
require_once __DIR__ . '/backup_util.php';
exigirAccesoBackup();

$backupDir = backupDir();
$files = glob($backupDir . '/backup_dieta_*.sql') ?: [];
usort($files, static function ($a, $b) {
    return filemtime($b) <=> filemtime($a);
});

$lista = [];
foreach ($files as $file) {
    $nombre = basename($file);
    if (!backupNombreValido($nombre)) {
        continue;
    }
    $lista[] = [
        'archivo' => $nombre,
        'tamano' => filesize($file),
        'fecha' => date('Y-m-d H:i:s', filemtime($file)),
    ];
}

responderBackup(['ok' => true, 'backups' => $lista]);
