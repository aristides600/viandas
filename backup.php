<?php
require_once 'api/autenticacion.php';
require_once 'api/permisos.php';

if (!tienePermiso($user_id, 'usuarios')) {
    header('Location: desautorizado.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backup de la base de datos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/estilos.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <div id="app" class="container mt-2">
        <h2>Backup de la base de datos</h2>
        <p class="text-muted">Genera un volcado SQL de la base <strong>dieta</strong> dentro de Docker y, si hace falta, envialo por correo.</p>

        <div class="mb-3 d-flex gap-2 flex-wrap">
            <button class="btn btn-primary" :disabled="generando" @click="generarBackup">
                <i class="bi bi-database-down"></i>
                {{ generando ? 'Generando...' : 'Generar backup' }}
            </button>
            <button class="btn btn-outline-secondary" :disabled="cargando" @click="listarBackups">
                <i class="bi bi-arrow-clockwise"></i> Actualizar lista
            </button>
        </div>

        <div v-if="mensaje" class="alert" :class="ok ? 'alert-success' : 'alert-danger'">{{ mensaje }}</div>

        <div v-if="backups.length" class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Archivo</th>
                        <th>Fecha</th>
                        <th>Tamaño</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in backups" :key="item.archivo">
                        <td>{{ item.archivo }}</td>
                        <td>{{ item.fecha }}</td>
                        <td>{{ formatearTamano(item.tamano) }}</td>
                        <td class="d-flex gap-1 flex-wrap">
                            <a class="btn btn-sm btn-success" :href="'api/descargar_backup.php?archivo=' + encodeURIComponent(item.archivo)">
                                <i class="bi bi-download"></i> Descargar
                            </a>
                            <button class="btn btn-sm btn-outline-primary" :disabled="enviando === item.archivo" @click="enviarBackup(item.archivo)">
                                <i class="bi bi-envelope"></i>
                                {{ enviando === item.archivo ? 'Enviando...' : 'Enviar por mail' }}
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p v-else class="text-muted">Todavía no hay backups generados.</p>

        <div class="d-flex justify-content-end mt-4">
            <a href="index.php" class="btn btn-danger">Salir</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/vue@3.2.33/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="./js/backup.js"></script>
</body>

</html>
