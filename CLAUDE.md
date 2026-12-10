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

- **Claude tiene acceso SSH al servidor como root** (desde el 07/12/2026), con la clave dedicada:
  `ssh -i ~/.ssh/claude-castelnuovo -o IdentitiesOnly=yes -o BatchMode=yes root@chianti.castelnuovo.net '<comando>'`
  La clave vale para todas las cuentas del VPS. Para revocarla, se borra su línea (`claude-code …`) de `/root/.ssh/authorized_keys`.
- **Lo de solo lectura (diagnóstico) Claude lo ejecuta directamente. Cualquier cambio** (mover, editar, borrar, purgar cachés, wp-cli que escriba) **necesita la aprobación previa de Rodolfo**, explicando qué hará y cómo se deshace.
- Si Rodolfo prefiere ejecutar algo él mismo, indica siempre DÓNDE: PuTTY (servidor), PowerShell (PC Windows) o terminal de Laragon, en **bloques cortos, uno por pegado** (PuTTY a veces desordena líneas pegadas juntas).
- Siempre: diagnóstico de solo lectura antes de actuar → simulación antes de cambios en lote → copia de seguridad antes de modificar → verificación después de cada paso → comando para deshacer.
- Lo prescindible no se borra: se mueve a `/home/b0let1n/borrar/` y se elimina días después.
- Al terminar en el servidor: `chown` al usuario `b0let1n` y borrar cualquier `error_log` de root dentro de `public_html`.
- Si cambian archivos del servidor, recordar ejecutar `scripts\traer-del-servidor.ps1` (PowerShell) antes del commit.

## Nueva edición del Boletín Salesiano

Cuando Rodolfo diga que hay un Boletín nuevo en documentos.salesianos.online, seguir `scripts/boletin/PROCESO.md` (script `scripts/boletin/nuevo-boletin.php`, clona la plantilla 8900 en borrador).

## Al cerrar cada tanda de trabajo

1. Añade las entradas a `BITACORA.md` bajo la fecha (más recientes arriba).
2. Actualiza `PENDIENTES.md`: fecha de «Actualizado», mueve lo completado a «Hecho» con su fecha, añade lo nuevo.
3. No cambies `README.md` salvo que se pida.
4. Muestra qué cambiaste y **no hagas commit hasta que Rodolfo lo apruebe**; luego un commit con mensaje corto.

Nota: si Rodolfo tiene abiertos estos `.md` en un editor, pídele que los cierre o recargue antes de editarlos (un editor puede volver a guardar la versión vieja encima).
