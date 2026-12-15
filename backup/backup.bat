@echo off
<<<<<<< HEAD

:: Establecer la fecha en formato dd/mm/yyyy
for /f "tokens=2 delims==" %%I in ('wmic os get localdatetime /value') do set datetime=%%I
set fecha=%datetime:~6,2%-%datetime:~4,2%-%datetime:~0,4%

:: Establecer la hora en formato HHMMSS
set hora=%time:~0,2%%time:~3,2%%time:~6,2%
set hora=%hora: =0%

:: Realizar el backup
"C:\xampp\mysql\bin\mysqldump.exe" -u root fraser > "C:\xampp\htdocs\vianda\backup\backup_cocina_%fecha%_%hora%.sql"

exit
=======
setlocal EnableExtensions

rem Backup de la base de datos dieta.
set "MYSQLDUMP=C:\xampp\mysql\bin\mysqldump.exe"
set "BACKUP_DIR=%~dp0"

if not exist "%MYSQLDUMP%" (
    echo ERROR: No se encontro mysqldump.exe en "%MYSQLDUMP%".
    exit /b 1
)

for /f %%I in ('powershell.exe -NoProfile -Command "Get-Date -Format yyyy-MM-dd_HHmmss"') do set "STAMP=%%I"
if not defined STAMP (
    echo ERROR: No se pudo obtener la fecha y hora.
    exit /b 1
)

set "BACKUP_FILE=%BACKUP_DIR%backup_dieta_%STAMP%.sql"
echo Generando "%BACKUP_FILE%"...

"%MYSQLDUMP%" --host=127.0.0.1 --user=root --result-file="%BACKUP_FILE%" dieta
if errorlevel 1 (
    echo ERROR: mysqldump no pudo completar el backup.
    if exist "%BACKUP_FILE%" del /q "%BACKUP_FILE%"
    exit /b 1
)

if not exist "%BACKUP_FILE%" (
    echo ERROR: mysqldump termino sin crear el archivo.
    exit /b 1
)

for %%A in ("%BACKUP_FILE%") do if %%~zA LEQ 0 (
    echo ERROR: El archivo generado esta vacio.
    del /q "%BACKUP_FILE%"
    exit /b 1
)

echo Backup completado correctamente.
exit /b 0
>>>>>>> d62bb61 (SISTEMA EN PRODUCCION SIN BANDEJAS)
