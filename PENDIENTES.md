# Pendientes — boletinsalesiano.pe

Actualizado: 07/12/2026

## En curso

- [ ] **⚠ URGENTE: copias de seguridad.** Diagnóstico del 07/12: el VPS **no hace ninguna copia** (backups de cPanel desactivados, `BACKUPENABLE: 'no'`; `/backup` vacío; rclone instalado pero sin configurar). La única copia completa es la del PC de Rodolfo, anterior al 24/11 (además, BD del 07/12 en `respaldos/db-2026-12-07.sql.gz`, dentro del propio servidor). Hay que respaldar 6,3 GB de archivos y 81 MB de base de datos. Plan: Google Drive de TVP con rclone y cron (necesita que Rodolfo autorice la cuenta de Drive) o desde el panel edubridges.com/admin.
- [ ] **Archivar los 3 chats del grupo boletinsalesiano.pe** en Cowork cuando cada uno haya volcado lo pendiente.
- [ ] **Prueba en el editor de bloques:** como Autor, arrastrar un PNG a un bloque Imagen y comprobar que el mensaje se entiende.

## Próximos

- [ ] **Enviar a TVP el informe corregido** (`261207 boletinsalesiano.pe - Informe de optimización`, Word y PDF en OneDrive). Revisarlo antes en Word.
- [ ] **CSS crítico:** comprobar a simple vista, en un móvil, que la portada no parpadea al cargar (los 18 archivos están generados y en uso).
- [ ] **Avatares de autores:** subirlos y purgar (`wp litespeed-purge all --allow-root`).
- [ ] **`respaldos/`** (1,8 MB más la BD del 07/12): no se borra hasta que haya copias en Drive.
- [ ] **Fotos subidas dos veces por redacción:** 515 copias repetidas (mismo autor, título y día) entre 2023 y 2026; 255 son de 2026. Solo los archivos principales suman 153 MB, sin contar sus tamaños. Antes de limpiar hay que comprobar cuáles se usan (destacadas o dentro de las noticias), con simulación previa. Recordar al equipo que no repita las subidas.
- [ ] **`session.gc_divisor = 0`** sigue en ea-php80 a ea-php83 (no las usa este sitio). Corregirlas si alguna otra cuenta del VPS da el mismo aviso.

## Más adelante

- [ ] **Informe automático periódico** por correo (con los backups).
- [ ] **Mediados de diciembre de 2026 (hacia el 15/12):** revisar los datos de usuarios reales en PageSpeed. El 07/12 la API pública respondió 429 (cuota agotada); hacerlo en pagespeed.web.dev o con una clave de API.
- [ ] **Reglas de subida para redacción:** comunicarlas al equipo de TVP.
- [ ] **Jetpack:** Rodolfo lo valora por los suscriptores por correo, el carrusel y la vista previa en Facebook. Se habló de retirarlo; sin decidir (no recomendado por ahora).
- [ ] **Rediseño visual** (aplazado): copia en `/vista-previa/` protegida con contraseña; paletas A) #0B2545 + #8B1E3F, B) #1C1C1E + #B08D57, C) negro/blanco/#B71C1C; titulares serif, texto sans.
- [ ] **Otros sitios salesianos en `C:\dev\www`:** revisar qué merece repositorio en GitHub (código propio) y qué va a los backups de Drive (sitios completos).

## Hecho

- [x] 07/12 — `session.gc_divisor` a 1000 en ea-php84 (API de WHM); wp-cli ya no da el aviso.
- [x] 07/12 — `borrar/` vaciado (6 archivos, 436 KB).
- [x] 07/12 — Informe del 18/11 corregido y actualizado (Word y PDF en OneDrive; copia en `informes/`).
- [x] 07/12 — CSS crítico revisado: 18 archivos generados (18-26/11); portada y categorías lo usan.
- [x] 07/12 — Copia de la BD en el servidor: `respaldos/db-2026-12-07.sql.gz` (39 tablas, 5 MB).

- [x] 07/12 — Carpeta antigua `C:\dev\salesianos\www\boletinsalesiano` borrada.
- [x] 07/12 — Fotos de prueba: ya no están en la biblioteca (ni `IMG_20261121_*` ni subidas de `rodolfovelardeg`).

- [x] 07/12 — Carpeta local trasladada a `C:\dev\salesianos\www\boletinsalesiano-pe`.

- [x] 07/12 — 404 revisados (cero peticiones a los tamaños retirados desde el 24/11) y `borrar/tamanos-2026-11-24` borrado (645 MB). `limpiar-tamanos.php` apartado a `borrar/`.
- [x] 07/12 — Acceso SSH de Claude Code al servidor con la clave dedicada `claude-castelnuovo`.

- [x] 07/12 — `CLAUDE.md` creado y subido al repositorio (en este mismo commit).
- [x] 24/11 — `.gitattributes` (LF como en el servidor) y revisión de `.php.error.log` (solo Roundcube, sin acción).

- [x] 24/11 — Fotos verticales ya existentes: descartado (148 fotos, ahorro estimado 31 MB; no compensa).
- [x] 24/11 — AIOS: retención del registro de auditoría revisada; tablas de 2 y 1 MB, sin acción. Revisar de nuevo en mayo de 2027.
- [x] 24/11 — Retirados `td_485x360` y `td_324x400`: 17.731 archivos, 609 MB apartados.
- [x] 24/11 — Carpeta local y repositorio privado en GitHub.
- [x] 24/11 — `avisos-subida.php`: mensajes claros al rechazar PNG, vídeo o más de 15 MB.
- [x] 24/11 — `reglas-subida.php` probado con cuenta de Autor.
- [x] 23/11 — `comprimir-al-subir.php` instalado y probado.
- [x] 23/11 — Límite de 1.920 px en el lado más largo (también verticales).
