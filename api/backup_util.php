<?php

function backupEsCli()
{
    return PHP_SAPI === 'cli';
}

function backupDir()
{
    $dir = __DIR__ . '/../backup';
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException('No se pudo crear el directorio de backups.');
    }
    $real = realpath($dir);
    if ($real === false) {
        throw new RuntimeException('No se pudo resolver el directorio de backups.');
    }
    return $real;
}

function backupNombreValido($nombre)
{
    return is_string($nombre) && (bool) preg_match('/^backup_dieta_[A-Za-z0-9._-]+\.sql$/', $nombre);
}

function exigirAccesoBackup()
{
    if (backupEsCli()) {
        return;
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require_once __DIR__ . '/permisos.php';

    $autorizado = isset($_SESSION['user_id']) && tienePermiso((int) $_SESSION['user_id'], 'usuarios');
    if ($autorizado) {
        return;
    }

    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(403);
    }
    echo json_encode(['ok' => false, 'error' => 'No autorizado para gestionar backups.']);
    exit;
}

function responderBackup($payload, $codigo = 200)
{
    if (backupEsCli()) {
        $mensaje = $payload['mensaje'] ?? ($payload['error'] ?? json_encode($payload, JSON_UNESCAPED_UNICODE));
        fwrite($codigo >= 400 ? STDERR : STDOUT, $mensaje . PHP_EOL);
        exit($codigo >= 400 ? 1 : 0);
    }

    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($codigo);
    }
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function generarDumpDieta()
{
    require_once __DIR__ . '/db.php';

    $backupDir = backupDir();
    $stamp = date('Y-m-d_His');
    $filename = 'backup_dieta_' . $stamp . '.sql';
    $filePath = $backupDir . DIRECTORY_SEPARATOR . $filename;

    $mysqldump = trim((string) shell_exec('command -v mysqldump 2>/dev/null'));
    if ($mysqldump === '') {
        return [
            'ok' => false,
            'error' => 'No se encontro mysqldump en el contenedor. Reconstruya la imagen: docker compose up -d --build',
        ];
    }

    $cmd = [
        $mysqldump,
        '--skip-ssl',
        '--single-transaction',
        '--routines',
        '--triggers',
        '--host=' . $servername,
        '--user=' . $username,
        '--result-file=' . $filePath,
        $database,
    ];

    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $env = getenv();
    if (!is_array($env)) {
        $env = [];
    }
    $env['MYSQL_PWD'] = $password;

    $process = proc_open($cmd, $descriptors, $pipes, null, $env);
    if (!is_resource($process)) {
        return ['ok' => false, 'error' => 'No se pudo iniciar mysqldump.'];
    }

    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $code = proc_close($process);

    $errorText = trim($stdout . "\n" . $stderr);

    if ($code !== 0) {
        if (is_file($filePath)) {
            @unlink($filePath);
        }
        return [
            'ok' => false,
            'error' => 'mysqldump no pudo completar el backup' . ($errorText !== '' ? ': ' . $errorText : '.'),
        ];
    }

    if (!is_file($filePath)) {
        return ['ok' => false, 'error' => 'mysqldump termino sin crear el archivo.'];
    }

    $size = filesize($filePath);
    if ($size === false || $size <= 0) {
        @unlink($filePath);
        return ['ok' => false, 'error' => 'El archivo generado esta vacio.'];
    }

    return [
        'ok' => true,
        'archivo' => $filename,
        'tamano' => $size,
        'mensaje' => 'Backup completado correctamente: ' . $filename,
    ];
}
