<?php
require_once __DIR__ . '/backup_util.php';

$resultado = generarDumpDieta();
responderBackup($resultado, $resultado['ok'] ? 200 : 500);
