# Nueva edición del Boletín Salesiano

Cuándo: cada vez que se sube un PDF nuevo a la carpeta «Boletín Salesiano» de
https://documentos.salesianos.online/?p=Bolet%C3%ADn%20Salesiano

Basta con decirle a Claude Code, en esta carpeta: **«Hay un Boletín nuevo»**. Claude sigue estos pasos.

## Qué se publica

Una entrada en boletinsalesiano.pe, clonada de la plantilla **8900** («BS AÑO XX N° XXX PLANTILLA», programada para 2035 y nunca publicada), con:

- Título `BS AÑO 63 N° 352` y URL `bs-ano-63-n-352` (año y número salen del nombre del PDF: `AAAA-MM-BS_A063_N352_…pdf`).
- Imagen destacada: página 1 del PDF (carátula), `<base>-01.jpg`.
- Imagen del índice: página del índice (normalmente la 2), `<base>-02.jpg`.
- Icono «Descargar en formato PDF» enlazado al PDF del repositorio.
- «Índice de Contenidos» en texto: un párrafo por artículo, `N. Sección – Título (Pág. N)`, ordenado por página.
- Autor y categoría de la plantilla (CSC, «Revista BS»).

Si se quiere cambiar el diseño de todas las ediciones futuras, se cambia la plantilla 8900 (la imagen, el bloque del PDF y el título «Índice de Contenidos» deben seguir existiendo; el script avisa si no los encuentra).

## Pasos

1. **Leer el repositorio** (solo lectura): el PDF más reciente de la carpeta y comprobar en WordPress que esa edición no existe aún.
   `curl -s "https://documentos.salesianos.online/?p=Bolet%C3%ADn%20Salesiano" | grep -o 'BS_A[^"&]*\.pdf' | sort -u | tail -3`
2. **Simulación** en el servidor (descarga el PDF y convierte las páginas en `/home/b0let1n/borrar/boletin-trabajo/<base>/`; no sube ni crea nada):
   `scp scripts/boletin/nuevo-boletin.php root@chianti…:/home/b0let1n/scripts/` y luego
   `cd /home/b0let1n/public_html && wp --allow-root eval-file /home/b0let1n/scripts/nuevo-boletin.php <archivo.pdf> 2`
3. **Índice en texto:** Claude trae `<base>-02.jpg`, lo lee y escribe `scripts/boletin/indices/<número>.txt` (se guarda en el repositorio como historial). Los padres: «P. Nombre Apellido, sdb».
4. **Simulación con el índice** (tercer argumento) y revisión del contenido que saldría.
5. **Con aprobación de Rodolfo, ejecución** (cuarto argumento `run`): sube las dos imágenes y crea la entrada **en borrador**. El script imprime el ID, el enlace para editar, la URL de la carátula y el comando para deshacer.
6. **Revisión del borrador** (vista previa) y, con aprobación, **publicar**: `wp --allow-root post update <ID> --post_status=publish`. Las cachés se purgan solas al publicar (`sincronizar-caches.php`).
7. **Iframe de los pies de página: automático** (modo automático del panel «Boletín» de documentos.salesianos.online, desde el 10/12/2026). En 30 minutos como mucho, el fragmento toma la imagen destacada de la publicación y enlaza a ella; el QR `/q/ultimo-boletin` pasa al PDF nuevo. Para no esperar: https://documentos.salesianos.online/admin/?a=boletin → «Comprobar y actualizar ahora».
   - Comprobar: `curl -s "https://documentos.salesianos.online/Bolet%C3%ADn%20Salesiano/ULTIMO_BOLETIN.html"` (debe enlazar a `https://boletinsalesiano.pe/bs-ano-<año>-n-<número>/`).
   - Para forzarlo desde Claude (acceso SSH a turin desde el 10/12/2026): `ssh -i ~/.ssh/yahveh -o IdentitiesOnly=yes root@turin.yahveh.net 'rm -f /home/sale50nl/documentos/_data/boletin/auto.stamp'` y pedir el fragmento con `curl` (la comprobación se hace al servirlo). Si el estado guardado ya es ese número, solo «Comprobar y actualizar ahora» del panel fuerza la escritura.
   - **Sitios que guardan el fragmento 6 horas** (no usan iframe: su tema lo lee en el servidor y lo guarda en el transitorio `rsn_boletin_2_…`): en turin, salesianosfs.edu.pe (`sfs4l3s14n0`, además con WP Super Cache), salesianorosenthal.edu.pe (`saler0s3nt4`) y salesianoshuancayo.pe (`sal3shy0p3`); cetprodomingosavio.edu.pe (`cetpr0rim4c`) y sdb.edu.pe (`s4l3sdb`) tienen código parecido. Se actualizan solos en 6 horas como mucho. Para que sea inmediato, y con aprobación de Rodolfo, en cada cuenta: `cd /home/<cuenta>/public_html && wp --allow-root eval 'global $wpdb; foreach ($wpdb->get_col("SELECT option_name FROM $wpdb->options WHERE option_name LIKE \"\\_transient\\_rsn\\_boletin\\_%\"") as $o) delete_transient(substr($o, 11));'`, y vaciar su caché de páginas si la tiene (`wp_cache_clear_cache()`). Comprobar el pie con `curl -s https://<dominio>/ | grep -o 'https://boletinsalesiano.pe/bs-ano-[^"]*'`.
   - Por eso el título y la URL de la entrada deben seguir el formato `BS AÑO 63 N° 352` / `bs-ano-63-n-352` (el script ya lo hace).
8. **Cierre:** `chown` a `b0let1n`, mover `borrar/boletin-trabajo/<base>` a la papelera habitual (se borra días después), bitácora y pendientes.

## Deshacer

`wp --allow-root post delete <ID> --force` y, solo para las imágenes subidas en esa ejecución, `wp --allow-root post delete <IDs> --force` (el script imprime los IDs exactos).
En el panel del iframe, el historial guarda las 20 últimas versiones y se restauran con un botón.
