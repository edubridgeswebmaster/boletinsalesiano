# CLAUDE.md — boletinsalesiano.pe

Instrucciones para Claude Code en esta carpeta. Responde siempre en español.

## Qué es este proyecto

Mantenimiento y optimización del sitio WordPress **boletinsalesiano.pe** (TVP; director y responsable: P. Jesús Jurado, sdb). Esta carpeta guarda la bitácora, los pendientes, copias de los archivos propios del servidor e informes. Repositorio privado en GitHub `edubridgeswebmaster/boletinsalesiano`; cada commit se sube solo con el hook global `C:\dev\git-hooks\post-commit`.

Al empezar, lee en este orden: `PENDIENTES.md`, `BITACORA.md` (las entradas más recientes están arriba), `README.md` y, si hace falta, `servidor/`.

## Servidor

- VPS castelnuovo.net (host chianti.castelnuovo.net): AlmaLinux 8.10, cPanel/WHM, CloudLinux con CageFS, Apache (no LiteSpeed). PHP ea-php84.
- Cuenta cPanel `b0let1n` (`/home/b0let1n/public_html`). BD `b0let1n_wpweb`, prefijo `wpyo_`.
- Tema Newspaper + tagDiv Composer. Plugins clave: Jetpack (imágenes por i0.wp.com), WP Super Cache (modo Expert), LiteSpeed Cache solo como optimizador, AIOS, Site Kit.
- Herramientas en el servidor: wp-cli, jpegoptim, pngquant, ImageMagick, screen.
- mu-plugins propios: copias en `servidor/mu-plugins/`.

## Cómo trabajamos (obligatorio)

- **Claude no tiene acceso al servidor.** Rodolfo ejecuta los comandos como root por PuTTY y pega la salida.
- **Indica siempre DÓNDE se ejecuta cada comando:** PuTTY (servidor), PowerShell (PC Windows) o terminal de Laragon.
- Comandos de servidor en **bloques cortos, uno por pegado** (PuTTY a veces desordena líneas pegadas juntas).
- Siempre: diagnóstico de solo lectura antes de actuar → simulación antes de cambios en lote → copia de seguridad antes de modificar → verificación después de cada paso → comando para deshacer.
- Lo prescindible no se borra: se mueve a `/home/b0let1n/borrar/` y se elimina días después.
- Al terminar en el servidor: `chown` al usuario `b0let1n` y borrar cualquier `error_log` de root dentro de `public_html`.
- Si cambian archivos del servidor, recordar ejecutar `scripts\traer-del-servidor.ps1` (PowerShell) antes del commit.

## Al cerrar cada tanda de trabajo

1. Añade las entradas a `BITACORA.md` bajo la fecha (más recientes arriba).
2. Actualiza `PENDIENTES.md`: fecha de «Actualizado», mueve lo completado a «Hecho» con su fecha, añade lo nuevo.
3. No cambies `README.md` salvo que se pida.
4. Muestra qué cambiaste y **no hagas commit hasta que Rodolfo lo apruebe**; luego un commit con mensaje corto.

Nota: si Rodolfo tiene abiertos estos `.md` en un editor, pídele que los cierre o recargue antes de editarlos (un editor puede volver a guardar la versión vieja encima).
