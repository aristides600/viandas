const app = Vue.createApp({
    data() {
        return {
            backups: [],
            generando: false,
            cargando: false,
            enviando: '',
            mensaje: '',
            ok: true
        };
    },
    mounted() {
        this.listarBackups();
    },
    methods: {
        formatearTamano(bytes) {
            const n = Number(bytes) || 0;
            if (n < 1024) {
                return n + ' B';
            }
            if (n < 1024 * 1024) {
                return (n / 1024).toFixed(1) + ' KB';
            }
            return (n / (1024 * 1024)).toFixed(1) + ' MB';
        },
        listarBackups() {
            this.cargando = true;
            axios.get('api/listar_backups.php')
                .then((response) => {
                    this.backups = response.data.backups || [];
                })
                .catch((error) => {
                    this.ok = false;
                    this.mensaje = error.response?.data?.error || 'No se pudo listar los backups.';
                })
                .finally(() => {
                    this.cargando = false;
                });
        },
        generarBackup() {
            this.generando = true;
            this.mensaje = '';
            axios.get('api/generar_backup.php')
                .then((response) => {
                    this.ok = true;
                    this.mensaje = response.data.mensaje || 'Backup generado.';
                    Swal.fire('Éxito', this.mensaje, 'success');
                    this.listarBackups();
                })
                .catch((error) => {
                    this.ok = false;
                    this.mensaje = error.response?.data?.error || 'No se pudo generar el backup.';
                    Swal.fire('Error', this.mensaje, 'error');
                })
                .finally(() => {
                    this.generando = false;
                });
        },
        enviarBackup(archivo) {
            this.enviando = archivo;
            axios.get('api/enviar_backup.php', { params: { archivo } })
                .then((response) => {
                    Swal.fire('Éxito', response.data.mensaje || 'Correo enviado.', 'success');
                })
                .catch((error) => {
                    Swal.fire('Error', error.response?.data?.error || 'No se pudo enviar el correo.', 'error');
                })
                .finally(() => {
                    this.enviando = '';
                });
        }
    }
});

app.mount('#app');
