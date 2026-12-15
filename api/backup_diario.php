<?php
require_once __DIR__ . '/backup_util.php';

$resultado = generarDumpDieta();
if (!$resultado['ok']) {
    responderBackup($resultado, 500);
}

$_GET['archivo'] = $resultado['archivo'];
require __DIR__ . '/enviar_backup.php';
