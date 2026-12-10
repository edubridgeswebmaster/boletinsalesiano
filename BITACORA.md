# Bitácora de cambios — boletinsalesiano.pe

Las entradas más recientes, arriba.

## 10/12/2026

- **Rol «Redactor CSC» para la cuenta `CSC`** (`redactor_csc`): el rol Redactor más `gestionar_firmas`. `rluna` sigue como Redactor, sin estos permisos.
  - **Fotos de las firmas:** mu-plugin nuevo `firmas-autores.php`, que añade al menú la página «Firmas de autores». Lista las 70 cuentas que pueden firmar (colaboradores, redactores y editor; nunca administradores) y permite poner, cambiar o quitar su foto de Simple Local Avatars eligiéndola en la biblioteca de medios. Después purga LiteSpeed y, por `sincronizar-caches.php`, WP Super Cache. No da acceso a perfiles, correos, contraseñas ni roles. Probado como `CSC`: cambió y quitó la foto de `mgonzales`, que quedó como estaba, sin foto; el intento sobre el administrador se rechaza. Deshacer: mover el archivo a `borrar/`.
  - **Jetpack Estadísticas:** `redactor_csc` añadido a `stats_options[roles]`. Ahora pueden verlas el administrador y `CSC`.
  - **Site Kit:** Analytics 4 y Search Console compartidos con `redactor_csc` en modo solo lectura; la gestión sigue a cargo del propietario, la cuenta 1. La primera vez, `CSC` verá una pantalla de bienvenida y entrará al panel al pulsar el botón.
  - Copias previas en `respaldos/`: `wpyo_user_roles-antes-redactor-csc-2026-12-10.json`, `stats_options-antes-2026-12-10.json` y `googlesitekit_dashboard_sharing-antes-2026-12-10.json`. Deshacer el rol: `wp user set-role CSC redactor` y `wp role delete redactor_csc`.

## 07/12/2026

- **Roles reorganizados (decisión de Rodolfo):** solo publican y eligen firmas `rluna`, `CSC`, `jjurado` y `3dubr1dg3s`; las demás cuentas son firmas que se asignan. `CSC` pasa de autor a **Redactor**. **33 cuentas pasan de autor a colaborador**: las 12 nuevas de esta sesión y 21 antiguas (de `jnavarro` a `mgonzales`, incluida `rodolfovelardeg`). Antes se comprobó que ninguna tenía ediciones propias desde junio; las únicas con acceso este año eran `rodolfovelardeg` (24/11) y `CSC`. Sus noticias publicadas no cambian; los borradores de `nleon`, `aguerrero` y `dfranco` se conservan. Resultado: 1 administrador, 1 editor, 2 redactores, 67 colaboradores y 15 suscriptores. Verificado: `CSC` ve el selector de autor (71 cuentas, entre ellas `jnavarro` y `fattard`) y las páginas de autor responden 200. Copia previa: `respaldos/roles-antes-colaboradores-2026-12-07.tsv` (deshacer: devolver a cada cuenta el rol que figura ahí).
- **Rol nuevo «Redactor» para `rluna`:** es el rol Autor más `edit_others_posts`, para que pueda elegir como autor de una noticia cualquier cuenta, nueva o antigua, y seguir corrigiéndola. No borra noticias de otros ni edita páginas, menús, apariencia, ajustes o usuarios. Comprobado por la API REST como `rluna`: ve el selector de autor en una noticia ajena (71 cuentas, entre ellas `fattard`, `misiones` y `ans`), mientras que un autor normal recibe 403. Copia previa de los roles: `respaldos/wpyo_user_roles-antes-redactor-2026-12-07.json`. Deshacer: `wp user set-role rluna author` y `wp role delete redactor`.
- **`rluna` pasa de editor a autor** (decisión de Rodolfo): puede publicar y corregir sus noticias, pero ya no edita páginas ni entradas de otros. No tenía páginas propias. El único editor que queda es `jjurado`. Deshacer: `wp user set-role rluna editor`.
- **Rol Autor revisado:** puede publicar sin revisión, editar lo suyo y subir imágenes, pero no tiene `delete_published_posts`; es decir, no puede borrar sus noticias ya publicadas. Ningún plugin modifica los roles.

- **Padres: «P. Nombre Apellido, sdb».** Rodolfo corrigió la norma: el «P.» va siempre delante. Aplicado con `wp eval-file` (simulación y luego `run`) a 13 cuentas: nombre visible y apodo «P. Nombre Apellido, sdb», y la ficha unificada en Nombre / «Apellido, sdb» (cuatro llevaban «P.» en el nombre y cinco lo tenían vacío). Cuentas: rector (Ángel Fernández), jjurado, pmedina, jatarama, jpalcas, arecuenco, ejaramillo, mseminario, jkamza, fadjanohoun, sgorecki, dyanqui y fattard. Copia previa de los valores: `respaldos/padres-antes-P-2026-12-07.tsv` (deshacer: volver a escribirlos desde ese archivo). Cachés purgadas; el script quedó en `borrar/`. También corregida la tabla `usuarios-autores.tsv` de `_insumos`.

- **Autores con foto (avatares) y cuentas nuevas.** A partir de las 41 imágenes de `C:\dev\_insumos\boletinsalesiano-pe\avatares\` (ambientes, autoridades, equipo CSC, líderes), con la tabla `usuarios-autores.tsv` y el script `autores-avatares.php` (simulación y luego `run`, sin errores). Copia previa: `respaldos/db-antes-autores-2026-12-07.sql.gz`.
  - **27 cuentas nuevas** con correo `usuario@comunicadores.red`, contraseña aleatoria y sin aviso por correo: 8 ambientes y 7 autoridades como colaboradores (pueden figurar como autores, no publican); 4 del equipo CSC y 8 líderes como autores (IDs 208-234).
  - **14 cuentas existentes conservadas** (Rodolfo aprobó no crear duplicados ni borrar: varias se usan a diario y 8 ya tenían correo `@comunicadores.red`). Se les añadió foto y cargo como biografía; sus noticias, correo y contraseña no cambian. Nombres corregidos: `CSC` → «Centro Salesiano de Comunicación», `pastoraljuvenil` → «Pastoral Juvenil Salesiana Perú», `dfranco` → «David Franco Córdova», `jromero` → «Jéssica Romero», `aguerrero` → «Alexander Guerrero».
  - **Norma de Rodolfo para los padres: «Nombre Apellido, sdb»** (sin «P.», «sdb» en minúscula). (Sustituida después por «P. Nombre Apellido, sdb»; ver la entrada de arriba.) Aplicada a 9 cuentas: Juan Pablo Alcas, Angel Recuenco, Elmer Jaramillo, Miguel Seminario, José Kamza, Fidélius-Marie Adjanohoun, Stefan Gorecki, Domingo Yanqui y Fabio Attard.
  - Imágenes recortadas en cuadrado a 400×400 en el PC (PNG si tienen transparencia; 40 de 41), subidas a la biblioteca como `avatar-<usuario>` y asignadas con Simple Local Avatars. Verificado: noticias y páginas de autor muestran la foto local (26 y 96 px) y la biografía; ya no se pide nada a Gravatar. Cachés purgadas.
  - `rluna` (editor que firma «CSC», 42 noticias) se dejó como estaba, sin foto. Archivos de trabajo del servidor apartados a `borrar/avatares-2026-12-07`; registro en `_insumos\...\avatares\ejecucion-2026-12-07.log`.

- **«Other Usage» de cPanel (5,2 GB) aclarado y liberado:** eran archivos de `b0let1n` fuera de su home, en `/root/respaldo-boletin/` (trabajos del 27 al 30/10): `fotos-originales/` (502 fotos a resolución completa, 4,7 GB), 8 copias `.sql` de la BD (550 MB), `uploads-hasta-2023.tgz` (1,3 GB, de root) y scripts y listas. **Por decisión de Rodolfo se borró todo sin descargarlo** (885 archivos, 6,5 GB): las fotos quedan solo a 1.920 px, como se ven en el sitio. Antes se guardaron los scripts, listas y registros (380 archivos, 32 MB, sin fotos originales, `.sql` ni `.tgz`) en `C:\dev\_insumos\boletinsalesiano-pe\respaldos\servidor-respaldo-boletin-oct2026\`. Cuota de la cuenta: de 11,85 a 6,47 GB. Disco del VPS: del 48 % (106 GB) al 45 % (100 GB). Fuera del home solo quedan los 3 archivos de correo de cPanel en `/etc/v*/boletinsalesiano.pe`.
- **Ejecutor de copias de edubridges ya presente:** `/root/ejecutor-vps/` (`eb-backup.py`, `config.json`, `servicios.json`, `instalar.sh`, del 20-21/10), sin boletinsalesiano.pe configurado y sin tarea en cron. El directorio tiene permisos `drwx---rwx`; conviene dejarlo en 700 (ahora no es explotable porque `/root` no deja pasar a otros usuarios).

- **Copias de seguridad, cambio de plan:** Rodolfo prefiere no usar rclone con el Drive de TVP desde el propio servidor. Las copias se harán con una instancia de backup en el panel **edubridges.com/cx**, como último paso. Se había instalado `/root/mantenimiento/backup-drive.sh` y `sitios/boletinsalesiano.conf` (rclone, remoto `bs`); el remoto no llegó a crearse y no se subió nada. Se quitará `/root/mantenimiento/` cuando cx instale lo suyo.
- **Fotos duplicadas, análisis de uso:** de 514 copias repetidas, 44 son imagen destacada, unas 287 aparecen dentro del contenido de entradas o páginas, y **194 no se usan en ninguna parte**; 509 están adjuntas a una entrada.
- **`session.gc_divisor` en otras versiones de PHP:** 45 de 46 sitios del VPS usan ea-php84 (corregido). Solo mariareina.net (`itin3r4`) usa ea-php83, sin ningún aviso en sus registros. ea-php80 a ea-php83 se dejan como están.
- **CSS crítico en móvil:** la portada lleva 65 KB de CSS crítico en línea (`#litespeed-ccss`) y 6 hojas de estilo diferidas con `preload` y `onload`. No se pudo medir el parpadeo en el navegador integrado (estaba en segundo plano); queda verlo en un móvil real.

- **Copia de la BD en el servidor:** `wp db export --single-transaction` → `/home/b0let1n/respaldos/db-2026-12-07.sql.gz` (5 MB comprimida, 47 MB de SQL, 39 de 39 tablas, `gzip -t` correcto, permisos 600). Es provisional: sigue dentro del mismo servidor.
- **`session.gc_divisor` corregido en ea-php84:** de 0 a 1000 con `whmapi1 php_ini_set_directives` (así cPanel no lo deshace). Copia previa: `/root/php.ini.ea-php84.2026-12-07`. Deshacer: `whmapi1 php_ini_set_directives version=ea-php84 directive-1=session.gc_divisor:0`. PHP ya no da el aviso y el sitio responde 200. Las versiones ea-php80 a ea-php83 siguen en 0 (este sitio no las usa).
- **`borrar/` vaciado:** `limpiar-tamanos.php`, `estimar-verticales.php`, `descarga/error_log`, `fondos-originales/` (65.jpg y mob.jpg) y `error_log-wp-admin-includes-2026-11-19`; 436 KB. `respaldos/` se conserva.
- **CSS crítico revisado:** 18 archivos en `wp-content/litespeed/ccss/` (18-26/11). La portada y las categorías llevan el CSS crítico; las búsquedas no, porque no se guardan en caché.
- **Fotos duplicadas:** 515 adjuntos repetidos (mismo autor, título y día de subida) entre 2023 y 2026, 255 de ellos de 2026. Solo los archivos principales suman 153 MB. Sin acción por ahora.
- **Informe del 18/11 corregido:** `261207 boletinsalesiano.pe - Informe de optimización.docx` en `OneDrive\Edubridges\Clientes\boletinsalesiano.pe\` (PDF en `OneDrive\Edubridges\PDF\`; copia en `informes/`). Cambios: fecha en español; «5 o 6 tamaños» pasa a 8; el límite de 1.920 px se aplica al lado más largo; sección «Actualización del 7 de diciembre de 2026» (compresión al subir, avisos, tamaños retirados, CSS crítico y nota de corrección); tres filas de la tabla de pendientes marcadas como hechas. Se editó el XML con PowerShell (no hay Python ni LibreOffice en el PC) y el PDF se exportó con Word.
- **Diagnóstico (solo lectura, por SSH):**
  - **Copias de seguridad: no hay ninguna en el servidor.** Los backups de cPanel están desactivados (`BACKUPENABLE: 'no'`), aunque el cron de `/usr/local/cpanel/bin/backup` siga cada noche a las 2:00; `/backup` está vacío; rclone está instalado, pero sin `rclone.conf`. El sitio ocupa 6,3 GB y la BD 81 MB (73 MB el 24/11).
  - **`session.gc_divisor = 0`** en `/opt/cpanel/ea-php84/root/etc/php.ini`, línea 1295: es el origen del aviso de wp-cli. `session.gc_probability` es 0.
  - **Fotos de prueba:** ya no están en la biblioteca.
  - **Redacción** sube a veces la misma foto dos veces (archivos `-1`, `-2`).
  - **PageSpeed:** la API pública respondió 429 (cuota agotada); queda para el 15/12.

- **Carpeta local trasladada** de `C:\dev\salesianos\www\boletinsalesiano` a `C:\dev\salesianos\www\boletinsalesiano-pe`, según la convención de `C:\dev\entorno` (dominio con guiones). No se pudo renombrar porque la sesión de Code la tenía abierta; se movió el contenido, `.git` incluido (`git fsck` sin errores). Rutas actualizadas en `README.md`, `scripts\pedido-cowork.md` y `scripts\traer-del-servidor.ps1`, y la entrada de `C:\dev\entorno\sitios.json` pasó a `migrado`. El repositorio de GitHub sigue llamándose `boletinsalesiano`.

- **Acceso SSH de Claude Code al servidor:** clave dedicada `claude-castelnuovo` (ed25519, en `C:\Users\Rodolfo\.ssh\`) añadida al final de `/root/.ssh/authorized_keys`, con la etiqueta `claude-code boletinsalesiano`. Entra como root, así que sirve para todas las cuentas del VPS. Para revocarla, se borra esa línea. Nota: `ssh-keygen -N '""'` en PowerShell 7 guarda la frase de paso literal `""`; se quitó con `ssh-keygen -p`.
- **Revisión de 404 de `td_485x360` y `td_324x400`:** el registro actual solo cubría el 07/12 (cPanel lo rota), así que se buscó también en `/home/b0let1n/logs/boletinsalesiano.pe-ssl_log-{Nov,Dec}-2026.gz` y en los de http. Desde el 24/11, cero peticiones a esos tamaños. Solo hubo 2 errores 404 del 14/11, anteriores a la retirada. Las últimas peticiones directas (16-17/11, desde la portada y las búsquedas) respondieron 200.
- **Borrado `/home/b0let1n/borrar/tamanos-2026-11-24`:** 17.731 archivos, 645 MB en disco. `/home/b0let1n` ocupa ahora 6,8 GB; el disco del VPS está al 48 % (106 de 237 GB).
- **`limpiar-tamanos.php` apartado** a `/home/b0let1n/borrar/`. `chown` a `b0let1n` en `borrar/`; no hay `error_log` de root en `public_html`.
- **Borrada `borrar/error_log-root-261128`:** dos `error_log` de root apartados el 28/11 sin anotarlo (en `public_html` y en `wp-content/mu-plugins`), con 18 avisos cosméticos `session.gc_divisor must be greater than 0` de wp-cli del 23-24/11. Origen: `session.gc_divisor = 0` en el PHP de línea de comandos del servidor; mientras no se corrija, cada uso de wp-cli como root deja un `error_log`.

- **`CLAUDE.md` creado** en la raíz del proyecto: ficha del sitio y del servidor, método de trabajo (dónde se ejecuta cada comando: PuTTY, PowerShell o terminal de Laragon; bloques cortos; diagnóstico, copia, verificación y forma de deshacer; carpeta `borrar/`) y cierre de cada tanda (bitácora, pendientes, commit solo con aprobación). Permite seguir el proyecto desde Claude Code.
- **Organización de los chats:** grupo «boletinsalesiano.pe» en Cowork; títulos con el formato «dominio · AAAA-MM-DD · tema»; cada chat vuelca lo que falte a `BITACORA.md` y `PENDIENTES.md` antes de archivarse.
- **Lección (24/11):** si `BITACORA.md` o `PENDIENTES.md` están abiertos en un editor, este puede volver a guardar la versión vieja encima de los cambios. Cerrarlos o recargarlos antes de que Claude los edite.

## 24/11/2026

- **Repositorio:** añadido `.gitattributes` para guardar los archivos con saltos de línea LF, como en el servidor (excepto `*.ps1` en CRLF y `*.docx` como binario).
- **`/home/b0let1n/logs/.php.error.log` revisado:** solo avisos «Deprecated» del webmail Roundcube de cPanel del 22/11; no afectan al sitio. Sin acción.

- **Tamaños `td_485x360` y `td_324x400` retirados.** Diagnóstico: cero peticiones directas desde el 18/11; Jetpack los sirve recortando la foto principal (`?resize=`), así que los archivos del disco no se usaban. El `td_218x150` se conserva: el móvil lo pide directamente al cargar más noticias por AJAX.
  - `tamanos-imagen.php`: añadidos a la lista de tamaños que no se generan (copia: `respaldos/tamanos-imagen.php.2026-11-24`).
  - `limpiar-tamanos.php`: 10.432 imágenes, 17.731 archivos, 609 MB apartados a `/home/b0let1n/borrar/tamanos-2026-11-24/` y quitados de los metadatos (copia de la tabla: `respaldos/postmeta-antes-recortes-2026-11-24.sql.gz`).
  - Cada foto nueva genera ahora 8 tamaños (antes 10).
- **Carpeta local del proyecto** creada en `C:\dev\salesianos\www\boletinsalesiano` y respaldada en GitHub (`edubridgeswebmaster/boletinsalesiano`, privado). Cada commit se sube solo con el hook global `C:\dev\git-hooks\post-commit`.
- **`avisos-subida.php` instalado** (mu-plugin nuevo). Motivo: al rechazar un PNG, WordPress mostraba a los Autores el mensaje genérico «El archivo no lo ha podido procesar el servidor web», que no explica nada. Ahora se muestra «No se admiten imágenes PNG. Guarda la imagen como JPG y vuelve a subirla.» (y equivalentes para vídeos y archivos de más de 15 MB).
  - v1: revisaba los archivos en `FilesAdded` → no actuaba, porque el cargador rechaza el PNG por tipo antes de ese paso.
  - v2: sustituye el mensaje `FILE_EXTENSION_ERROR` → no actuaba, porque Jetpack VideoPress (`videopress-plupload.js`) reemplaza el cargador después.
  - v3 (definitiva): el mismo código, ejecutado cuando la página termina de cargar (`jQuery(function…)`). **Confirmado por Rodolfo.**
  - Copias: `/home/b0let1n/respaldos/avisos-subida.php.v1` y `.v2`.
- **`reglas-subida.php` probado** con la cuenta de Autor `rodolfovelardeg`: bloquea PNG correctamente (ningún PNG guardado desde el 17/11).
- **Fotos verticales ya existentes: descartado.** 148 fotos con el lado largo > 1.920 px (77 MB); ahorro estimado 31 MB, no compensa. Las nuevas ya se reducen al subirlas. Script apartado a `borrar/`.
- **AIOS revisado:** `wpyo_aiowps_audit_log` 2 MB y `wpyo_aiowps_login_lockdown` 1 MB. Sin acción. Base de datos total 73 MB (estable desde el 18/11: 72 MB).
- **Aclaración de cifras:** los 609 MB retirados son la suma del contenido de los archivos; los 645 MB de `borrar/tamanos-2026-11-24` son el espacio en disco (bloques de 4 KB por archivo). Ambas cifras son correctas.
- **Pedido reutilizable para Cowork** guardado en `scripts\pedido-cowork.md`.

## 23/11/2026

- **`comprimir-al-subir.php` instalado y probado.** jpegoptim y pngquant ya eran visibles dentro de CageFS. Foto de prueba: 2.862 KB → 922 KB, calidad 82.
- **`tamanos-imagen.php` modificado:** el límite de 1.920 px pasa del ancho al **lado más largo**, para que las fotos verticales también se reduzcan (prueba: 1.872×4.096 → 878×1.920 px, 261 KB). Copia: `/home/b0let1n/respaldos/tamanos-imagen.php.2026-11-23`.
- **Registros limpiados:** borrado el `error_log` de root en `public_html` (solo avisos cosméticos `session.gc_divisor` de wp-cli); apartado a `borrar/` el de `wp-admin/includes` (4 errores fatales del 19/11 causados por un escáner que pidió `admin.php` directamente, sin efecto en el sitio).
- **Detectado:** cada foto generaba 10 tamaños, no «5 o 6» como dice el informe del 18/11 → corregir el informe (desde el 24/11 son 8).

## 17-18/11/2026 — optimización inicial

Detalle completo en `informes/Informe-optimizacion-boletinsalesiano.pe.docx`.

- uploads 13 → 6,4 GB; BD 124 → 72 MB; respuesta del servidor 3,1 s → 0,015 s; PageSpeed móvil 61 → ~68; LCP de laboratorio 21,8 → 5,7 s.
- Tamaños desactivados y borrados: 1536x1536, 2048x2048, medium_large, td_1920x0, jetpack-portfolio-admin-thumb. Originales borrados con redirección 301 a su versión actual.
- Compresión de toda la biblioteca: jpegoptim 82, pngquant 40-85.
- WP Super Cache 3.1.5 en modo Expert; `WP_CACHE` en `public_html/wp-cache-constante.php`, cargado en la línea 2 de `wp-config.php` (quitar esa línea si se quita WP Super Cache).
- LiteSpeed Cache 7.9.3 solo como optimizador (sin caché); JS diferido excepto jquery.js; CSS asíncrono; CSS crítico con QUIC.cloud gratuito, sin CDN.
- `.htaccess`: caché de navegador, quitar `fbclid`, originales → versión actual. `robots.txt` estático. Cron real cada 5 min en el crontab de `b0let1n`.
- Newspaper: animación de LazyLoad desactivada. Jetpack: búsqueda, comentarios, woocommerce-analytics y búsqueda instantánea desactivados.
- BD limpiada (copia en `/home/b0let1n/respaldos/db-antes-limpieza-2026-11-18.sql.gz`); `WP_POST_REVISIONS = 5`.
- Restos de plugins apartados en `/home/b0let1n/borrar/`. Backup completo previo descargado en el PC de Rodolfo.
