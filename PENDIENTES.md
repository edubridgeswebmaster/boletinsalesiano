# Pendientes — boletinsalesiano.pe

Actualizado: 10/12/2026

## En curso

- [ ] **Imagen 20015** (carátula de 600 px del N° 352 subida a mano el 10/12): el iframe ya usa la 20024, así que queda sin uso; comprobar que no se usa en ninguna parte y apartarla.
- [ ] **Copia en turin** `/home/sale50nl/respaldos/boletin-auto-antes-2026-12-10/`: borrar dentro de unos días si el modo automático va bien.
- [ ] **`borrar/boletin-trabajo/`** (PDF y JPG de trabajo del N° 352, 10 MB): borrar dentro de unos días.

- [ ] **⚠ URGENTE: copias de seguridad.** Diagnóstico del 07/12: el VPS **no hace ninguna copia** (backups de cPanel desactivados, `BACKUPENABLE: 'no'`; `/backup` vacío; rclone instalado pero sin configurar). La única copia completa es la del PC de Rodolfo, anterior al 24/11 (además, BD del 07/12 en `respaldos/db-2026-12-07.sql.gz`, dentro del propio servidor). Hay que respaldar 6,3 GB de archivos y 81 MB de base de datos. **Decisión (07/12): las copias se harán fuera del servidor creando una instancia de backup en el panel edubridges.com/cx**, como último paso de esta tanda. En el servidor ya está el ejecutor de edubridges (`/root/ejecutor-vps/`, del 20/10), sin este sitio configurado; al configurarlo, dejar ese directorio con permisos 700 (hoy `drwx---rwx`). Después: (1) **quitar `/root/mantenimiento/`** (script y configuración de rclone instalados el 07/12 y sin usar) para que no haya dos sistemas de copias; (2) quitar `respaldos/db-2026-12-07.sql.gz` cuando cx haya hecho la primera copia externa; (3) fijar la retención y el informe automático.
- [ ] **Archivar los 3 chats del grupo boletinsalesiano.pe** en Cowork cuando cada uno haya volcado lo pendiente.
- [ ] **Prueba de `CSC` (10/12):** entrar con su cuenta, cambiar una foto en «Firmas de autores», abrir Jetpack › Estadísticas y Site Kit (pulsar la bienvenida la primera vez) y elegir la firma de una noticia.
- [ ] **Prueba en el editor de bloques:** como Autor, arrastrar un PNG a un bloque Imagen y comprobar que el mensaje se entiende.

## Próximos

- [ ] **Enviar a TVP el informe corregido** (`261207 boletinsalesiano.pe - Informe de optimización`, Word y PDF en OneDrive). Revisarlo antes en Word.
- [ ] **CSS crítico:** comprobar a simple vista, en un móvil real, que la portada no parpadea al cargar. Técnicamente está bien montado: 65 KB de CSS crítico en línea y 6 hojas de estilo diferidas (07/12).
- [ ] **Autores sin foto que siguen publicando:** `rluna` (firma «CSC»), Juan Uriel, Andrea Buenaño, Angela Hidalgo, P. Miguel Seminario, sdb, Agencia ANS y Líderes en Comunicación, entre otros. Decidir si `rluna` debe firmar como «Centro Salesiano de Comunicación» (o pasar sus noticias a `CSC`) y conseguir las imágenes que falten.
- [ ] **Cuentas inactivas:** 15 suscriptores de 2023-2024 sin actividad y 11 colaboradores sin ninguna noticia. Revisar si deben seguir existiendo.
- [ ] **Apartado el 07/12 en `borrar/avatares-2026-12-07`** (script, tabla e imágenes de trabajo): borrar dentro de unos días.
- [ ] **`respaldos/`** (1,8 MB, más la BD del 07/12 y la de antes de los autores): no se borra hasta que haya copias externas.
- [ ] **Fotos subidas dos veces por redacción:** 514 copias repetidas (mismo autor, título y día) entre 2023 y 2026. **194 no se usan en ninguna parte** (ni como destacada ni dentro de una entrada o página); las otras 320 sí se usan (44 como destacada, unas 287 dentro del contenido), así que no se tocan. Los archivos principales de las 514 suman 153 MB. Limpieza posible de las 194, siempre con simulación y después de tener copias externas. Recordar al equipo que no repita las subidas.

## Más adelante

- [ ] **Informe automático periódico** por correo (con los backups).
- [ ] **Mediados de diciembre de 2026 (hacia el 15/12):** revisar los datos de usuarios reales en PageSpeed. El 07/12 la API pública respondió 429 (cuota agotada); hacerlo en pagespeed.web.dev o con una clave de API.
- [ ] **Reglas de subida para redacción:** comunicarlas al equipo de TVP.
- [ ] **Jetpack:** Rodolfo lo valora por los suscriptores por correo, el carrusel y la vista previa en Facebook. Se habló de retirarlo; sin decidir (no recomendado por ahora).
- [ ] **Rediseño visual** (aplazado): copia en `/vista-previa/` protegida con contraseña; paletas A) #0B2545 + #8B1E3F, B) #1C1C1E + #B08D57, C) negro/blanco/#B71C1C; titulares serif, texto sans.
- [ ] **Otros sitios salesianos en `C:\dev\www`:** revisar qué merece repositorio en GitHub (código propio) y qué va a los backups de Drive (sitios completos).

## Hecho

- [x] 10/12 — Proceso «Nueva edición del Boletín» (`scripts/boletin/`) y **N° 352 publicado** (entrada 20026).
- [x] 10/12 — Iframe del pie en modo automático (documentos.salesianos.online): enlaza a la publicación de la última edición.
- [x] 10/12 — Portada: «Revista BS» excluida de la cuadrícula superior.
- [x] 10/12 — `CSC` con rol «Redactor CSC»: página «Firmas de autores» para las fotos, y acceso a Jetpack Estadísticas y a Site Kit (Analytics y Search Console, solo lectura).
- [x] 07/12 — Roles: `CSC` y `rluna` como Redactor; 33 cuentas de autor pasan a colaborador (solo firmas).
- [x] 07/12 — Rol «Redactor» (Autor + editar noticias ajenas) para `rluna`: elige la firma de sus publicaciones sin tocar páginas ni ajustes.
- [x] 07/12 — Avatares de autores: 27 cuentas nuevas (`@comunicadores.red`) y 14 existentes con foto y cargo; 41 avatares locales, sin Gravatar. Padres con el formato «P. Nombre Apellido, sdb» (13 cuentas).

- [x] 07/12 — `/root/respaldo-boletin/` borrado (restos de octubre: fotos originales, copias `.sql` y `.tgz`; 6,5 GB), sin descargarlo, por decisión de Rodolfo. Scripts y listas guardados en `_insumos`. Cuota: de 11,85 a 6,47 GB.

- [x] 07/12 — `session.gc_divisor` en las demás versiones de PHP: no hace falta tocarlas. De 46 sitios del VPS, 45 usan ea-php84 (ya corregido) y solo mariareina.net (`itin3r4`) usa ea-php83, sin ningún aviso en sus registros.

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
