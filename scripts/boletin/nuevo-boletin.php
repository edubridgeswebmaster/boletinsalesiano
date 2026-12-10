<?php
/**
 * Nueva edición del Boletín Salesiano en boletinsalesiano.pe a partir del PDF del repositorio
 * documentos.salesianos.online (carpeta «Boletín Salesiano»).
 *
 * Clona la plantilla (entrada 8900, «BS AÑO XX N° XXX PLANTILLA») y crea un BORRADOR con:
 *   - imagen destacada = página 1 del PDF (carátula), archivo <base>-01.jpg
 *   - imagen del índice = página del índice (normalmente la 2), archivo <base>-02.jpg
 *   - icono de descarga enlazado al PDF del repositorio
 *   - índice de contenidos en texto (un párrafo por línea, leído de un archivo .txt)
 *
 * Uso (en el servidor, como root, desde /home/b0let1n/public_html):
 *   wp --allow-root eval-file /home/b0let1n/scripts/nuevo-boletin.php <archivo.pdf> [pagina_indice] [indice.txt] [run]
 *
 *   <archivo.pdf>   nombre del PDF dentro de «Boletín Salesiano», p. ej. 2026-12-BS_A063_N352_Diciembre_2026_Enero_2027.pdf
 *   pagina_indice   página del PDF con el índice (por defecto 2)
 *   indice.txt      una línea por artículo: «1. Obertura – Título (Pág. 1)». Sin él solo se simula.
 *   run             sin esta palabra es una SIMULACIÓN: descarga y convierte las páginas, pero no sube ni crea nada.
 *
 * Nunca publica: deja la entrada en borrador. Publicar: wp post update <ID> --post_status=publish
 * Deshacer: wp post delete <ID> --force  y  wp post delete <IDs de las imágenes> --force
 */

if (!defined('ABSPATH')) { fwrite(STDERR, "Ejecutar con wp eval-file\n"); exit(1); }

const BS_PLANTILLA   = 8900;
const BS_REPO_URL    = 'https://documentos.salesianos.online';
const BS_CARPETA     = 'Boletín Salesiano';
const BS_DPI         = 140;   // ≈ 1160 px de ancho, como las ediciones anteriores
const BS_MIN_ANCHO   = 1000;  // una imagen ya subida se reutiliza solo si tiene al menos este ancho
const BS_TRABAJO     = '/home/b0let1n/borrar/boletin-trabajo';

$a     = $args ?? [];
$pdf   = basename((string) ($a[0] ?? ''));
$pag   = isset($a[1]) && ctype_digit($a[1]) ? (int) $a[1] : 2;
$txt   = (string) ($a[2] ?? '');
$run   = in_array('run', $a, true);
$modo  = $run ? 'EJECUCIÓN' : 'SIMULACIÓN';

function bs_fin(string $m): void { WP_CLI::error($m); }
function bs_log(string $m): void { WP_CLI::log($m); }

/* 1. Datos de la edición a partir del nombre del archivo */
if (!preg_match('/^(\d{4})-(\d{2})-BS_A0*(\d+)_N0*(\d+)_.+\.pdf$/i', $pdf, $m)) {
    bs_fin("Nombre de PDF no reconocido: «{$pdf}». Formato esperado: AAAA-MM-BS_A063_N352_Mes_Año.pdf");
}
$anio   = (int) $m[3];
$numero = (int) $m[4];
$base   = substr($pdf, 0, -4);
$titulo = "BS AÑO {$anio} N° {$numero}";
$slug   = sanitize_title("bs-ano-{$anio}-n-{$numero}");
$pdfUrl = BS_REPO_URL . '/' . rawurlencode(BS_CARPETA) . '/' . rawurlencode($pdf);
bs_log("== {$modo} · {$titulo} ({$slug})");
bs_log("PDF: {$pdfUrl} · índice en la página {$pag}");

/* 2. Que no exista ya */
$ya = get_posts(['post_type' => 'post', 'post_status' => 'any', 'title' => $titulo, 'numberposts' => 5, 'fields' => 'ids']);
$ya = array_merge($ya, get_posts(['post_type' => 'post', 'post_status' => 'any', 'name' => $slug, 'numberposts' => 5, 'fields' => 'ids']));
if ($ya) bs_fin('Ya existe una entrada para esta edición: ' . implode(', ', array_unique($ya)) . '. No hago nada.');

$plantilla = get_post(BS_PLANTILLA);
if (!$plantilla) bs_fin('No encuentro la plantilla ' . BS_PLANTILLA . '.');

/* 3. Índice en texto */
$lineas = [];
if ($txt !== '') {
    if (!is_file($txt)) bs_fin("No encuentro el índice {$txt}.");
    foreach (preg_split('/\R/u', (string) file_get_contents($txt)) as $l) {
        $l = trim(preg_replace('/\s+/u', ' ', $l));
        if ($l !== '') $lineas[] = $l;
    }
    if (!$lineas) bs_fin('El índice está vacío.');
    bs_log('Índice: ' . count($lineas) . ' líneas.');
} elseif ($run) {
    bs_fin('Para ejecutar hace falta el índice en texto (tercer argumento).');
}

/* 4. Descargar el PDF y convertir las páginas (en una carpeta de trabajo, fuera de la web) */
$dir = BS_TRABAJO . '/' . $base;
if (!is_dir($dir) && !wp_mkdir_p($dir)) bs_fin("No puedo crear {$dir}.");
$local = "{$dir}/{$pdf}";
if (!is_file($local) || filesize($local) < 10000) {
    $r = wp_remote_get($pdfUrl, ['timeout' => 120, 'stream' => true, 'filename' => $local]);
    if (is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200) bs_fin('No pude descargar el PDF (' . (is_wp_error($r) ? $r->get_error_message() : wp_remote_retrieve_response_code($r)) . ').');
}
if (strncmp((string) file_get_contents($local, false, null, 0, 5), '%PDF-', 5) !== 0) bs_fin('Lo descargado no es un PDF.');
bs_log('Descargado: ' . size_format(filesize($local)));

$jpg = [];
foreach (['01' => 1, '02' => $pag] as $suf => $p) {
    $out = "{$dir}/{$base}-{$suf}.jpg";
    if (!is_file($out)) {
        $cmd = sprintf('/usr/bin/gs -q -dSAFER -dBATCH -dNOPAUSE -sDEVICE=jpeg -dJPEGQ=88 -r%d -dTextAlphaBits=4 -dGraphicsAlphaBits=4 -dFirstPage=%d -dLastPage=%d -sOutputFile=%s %s 2>&1',
            BS_DPI, $p, $p, escapeshellarg($out), escapeshellarg($local));
        exec($cmd, $o, $rc);
        if ($rc !== 0 || !is_file($out)) bs_fin("Ghostscript falló en la página {$p}: " . implode(' ', $o));
    }
    $s = getimagesize($out);
    bs_log("Página {$p} → {$out} ({$s[0]}×{$s[1]}, " . size_format(filesize($out)) . ')');
    $jpg[$suf] = $out;
}

/* 5. Imágenes en la biblioteca (reutiliza las ya subidas con el mismo título si son grandes) */
function bs_existente(string $t): int
{
    foreach (get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'title' => $t, 'numberposts' => 5, 'fields' => 'ids']) as $id) {
        $m = wp_get_attachment_metadata($id);
        if (($m['width'] ?? 0) >= BS_MIN_ANCHO) return (int) $id;
        WP_CLI::log("  (ya existe {$t} como {$id}, pero mide {$m['width']} px: se sube una versión grande)");
    }
    return 0;
}
$ids = [];
$subidas = [];
foreach ($jpg as $suf => $f) {
    $t = "{$base}-{$suf}";
    $id = bs_existente($t);
    if ($id) { bs_log("Imagen {$t}: se reutiliza la {$id}."); $ids[$suf] = $id; continue; }
    if (!$run) { bs_log("Imagen {$t}: se subiría a la biblioteca."); $ids[$suf] = 0; continue; }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = wp_tempnam($f);
    copy($f, $tmp);
    $id = media_handle_sideload(['name' => basename($f), 'tmp_name' => $tmp], 0, $t);
    if (is_wp_error($id)) bs_fin("No pude subir {$t}: " . $id->get_error_message());
    bs_log("Imagen {$t}: subida como {$id}.");
    $subidas[] = (int) $id;
    $ids[$suf] = (int) $id;
}

/* 6. Contenido: el de la plantilla con la imagen del índice, el enlace al PDF y el índice nuevos */
$c = $plantilla->post_content;
$idxId  = $ids['02'];
/* URL local del tamaño «large» (sin pasar por los filtros de Jetpack, que la cambiarían por i0.wp.com) */
function bs_url_local(int $id, string $tam): string
{
    $m = wp_get_attachment_metadata($id);
    $base = trailingslashit(wp_get_upload_dir()['baseurl']) . dirname($m['file']) . '/';
    return $base . ($m['sizes'][$tam]['file'] ?? basename($m['file']));
}
$idxSrc = $idxId ? bs_url_local($idxId, 'large') : '(URL de la imagen del índice)';
$c = preg_replace_callback('/<!-- wp:image \{.*?<!-- \/wp:image -->/s', static function () use ($idxId, $idxSrc) {
    return '<!-- wp:image {"id":' . $idxId . ',"sizeSlug":"large","linkDestination":"none"} -->' . "\n"
        . '<figure class="wp-block-image size-large"><img src="' . esc_url($idxSrc) . '" alt="Índice de contenidos" class="wp-image-' . $idxId . '"/></figure>' . "\n"
        . '<!-- /wp:image -->';
}, $c, 1, $n1);
$c = preg_replace('#https://documentos\.salesianos\.online/[^"\s]+\.pdf#i', esc_url($pdfUrl), $c, -1, $n2);
$cab = strpos($c, '<!-- /wp:heading -->');
if (!$n1 || !$n2 || $cab === false) bs_fin("La plantilla cambió de forma (imagen: {$n1}, enlaces PDF: {$n2}, título del índice: " . ($cab === false ? 'no' : 'sí') . '). Revisarla.');
$c = substr($c, 0, $cab + strlen('<!-- /wp:heading -->'));
foreach ($lineas as $l) {
    $c .= "\n\n<!-- wp:paragraph -->\n<p>" . esc_html($l) . "</p>\n<!-- /wp:paragraph -->";
}
$c .= "\n";

if (!$run) {
    bs_log('--- Contenido que tendría la entrada ---');
    bs_log($c);
    bs_log("== Simulación terminada. Imágenes de trabajo en {$dir}");
    return;
}

/* 7. Crear el borrador */
$cats = wp_get_post_categories(BS_PLANTILLA);
$nuevo = wp_insert_post([
    'post_type'     => 'post',
    'post_status'   => 'draft',
    'post_title'    => $titulo,
    'post_name'     => $slug,
    'post_author'   => (int) $plantilla->post_author,
    'post_content'  => $c,
    'post_excerpt'  => $plantilla->post_excerpt,
    'post_category' => $cats,
    'comment_status'=> $plantilla->comment_status,
    'ping_status'   => $plantilla->ping_status,
], true);
if (is_wp_error($nuevo)) bs_fin('No pude crear la entrada: ' . $nuevo->get_error_message());
set_post_thumbnail($nuevo, $ids['01']);
update_post_meta($nuevo, '_dp_original', BS_PLANTILLA);
foreach ($ids as $id) {
    if ($id && !wp_get_post_parent_id($id)) wp_update_post(['ID' => $id, 'post_parent' => $nuevo]);
}
bs_log("Borrador creado: {$nuevo} · " . admin_url("post.php?post={$nuevo}&action=edit"));
bs_log('Carátula (para el iframe): ' . bs_url_local($ids['01'], 'full'));
bs_log('PDF (para el iframe):      ' . BS_CARPETA . '/' . $pdf);
bs_log("Publicar: wp post update {$nuevo} --post_status=publish");
bs_log("Deshacer: wp post delete {$nuevo} --force" . ($subidas ? ' ; wp post delete ' . implode(' ', $subidas) . ' --force   (imágenes subidas ahora)' : ''));
