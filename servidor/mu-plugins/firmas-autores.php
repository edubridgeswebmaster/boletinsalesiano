<?php
/*
 * Boletín Salesiano: página «Firmas de autores».
 * Permite a quien tenga la capacidad 'gestionar_firmas' (rol «Redactor CSC» y administradores)
 * cambiar o quitar la foto (Simple Local Avatars) de las cuentas que firman noticias,
 * sin darle acceso a perfiles, correos, contraseñas ni roles.
 * Deshacer: mover este archivo a /home/b0let1n/borrar/.
 */

if (!defined('ABSPATH')) {
    exit;
}

const BS_FIRMAS_CAP   = 'gestionar_firmas';
const BS_FIRMAS_ROLES = ['contributor', 'author', 'redactor', 'redactor_csc', 'editor'];

/* Los administradores también la tienen, sin tocar su rol. */
add_filter('user_has_cap', function ($allcaps) {
    if (!empty($allcaps['manage_options'])) {
        $allcaps[BS_FIRMAS_CAP] = true;
    }
    return $allcaps;
});

function bs_firmas_usuario_valido($user_id) {
    $u = get_userdata((int) $user_id);
    return $u && array_intersect(BS_FIRMAS_ROLES, (array) $u->roles) && !in_array('administrator', (array) $u->roles, true);
}

add_action('admin_menu', function () {
    add_menu_page('Firmas de autores', 'Firmas de autores', BS_FIRMAS_CAP, 'firmas-autores', 'bs_firmas_pagina', 'dashicons-id-alt', 71);
});

add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook === 'toplevel_page_firmas-autores') {
        wp_enqueue_media();
    }
});

add_action('admin_post_bs_firmas', function () {
    if (!current_user_can(BS_FIRMAS_CAP) || !current_user_can('upload_files')) {
        wp_die('No tienes permiso para cambiar las firmas.', 403);
    }
    $uid = isset($_POST['user_id']) ? absint($_POST['user_id']) : 0;
    check_admin_referer('bs_firmas_' . $uid);
    if (!bs_firmas_usuario_valido($uid)) {
        wp_die('Esa cuenta no se puede modificar desde aquí.', 403);
    }
    global $simple_local_avatars;
    if (!is_object($simple_local_avatars)) {
        wp_die('El plugin Simple Local Avatars no está activo.');
    }
    $accion = isset($_POST['accion']) ? sanitize_key($_POST['accion']) : '';
    $msg    = 'error';
    if ($accion === 'cambiar') {
        $att = isset($_POST['attachment_id']) ? absint($_POST['attachment_id']) : 0;
        if ($att && get_post_type($att) === 'attachment' && wp_attachment_is_image($att)) {
            $simple_local_avatars->assign_new_user_avatar($att, $uid);
            $msg = 'cambiada';
        }
    } elseif ($accion === 'quitar') {
        $simple_local_avatars->avatar_delete($uid);
        delete_user_meta($uid, 'simple_local_avatar');
        $msg = 'quitada';
    }
    if ($msg !== 'error') {
        // Vacía LiteSpeed y, por sincronizar-caches.php, también WP Super Cache.
        do_action('litespeed_purge_all');
    }
    wp_safe_redirect(add_query_arg(['page' => 'firmas-autores', 'firma' => $msg, 'u' => $uid], admin_url('admin.php')));
    exit;
});

function bs_firmas_pagina() {
    if (!current_user_can(BS_FIRMAS_CAP)) {
        return;
    }
    $usuarios = get_users([
        'role__in' => BS_FIRMAS_ROLES,
        'orderby'  => 'display_name',
        'order'    => 'ASC',
    ]);
    $conteo = count_many_users_posts(wp_list_pluck($usuarios, 'ID'), 'post', true);
    $buscar = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
    ?>
    <div class="wrap">
        <h1>Firmas de autores</h1>
        <p>Foto de las cuentas que pueden figurar como autor de una noticia. Use una imagen cuadrada en JPG (mínimo 200 × 200 px). El cambio se ve en el sitio en uno o dos minutos.</p>
        <?php if (!empty($_GET['firma'])) :
            $u = get_userdata(absint($_GET['u'] ?? 0));
            $n = $u ? esc_html($u->display_name) : '';
            $t = ['cambiada' => "Foto de $n cambiada.", 'quitada' => "Foto de $n quitada.", 'error' => 'No se pudo cambiar la foto: elija una imagen de la biblioteca.'];
            $c = $_GET['firma'] === 'error' ? 'notice-error' : 'notice-success'; ?>
            <div class="notice <?php echo $c; ?> is-dismissible"><p><?php echo $t[$_GET['firma']] ?? ''; ?></p></div>
        <?php endif; ?>
        <form method="get" style="margin:12px 0">
            <input type="hidden" name="page" value="firmas-autores">
            <input type="search" name="s" value="<?php echo esc_attr($buscar); ?>" placeholder="Buscar por nombre">
            <button class="button">Buscar</button>
        </form>
        <table class="widefat striped">
            <thead><tr><th style="width:80px">Foto</th><th>Nombre</th><th>Usuario</th><th>Noticias</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($usuarios as $u) :
                if ($buscar !== '' && stripos($u->display_name . ' ' . $u->user_login, $buscar) === false) {
                    continue;
                }
                $tiene = (bool) get_user_meta($u->ID, 'simple_local_avatar', true); ?>
                <tr>
                    <td><?php echo get_avatar($u->ID, 64); ?></td>
                    <td><strong><?php echo esc_html($u->display_name); ?></strong></td>
                    <td><?php echo esc_html($u->user_login); ?></td>
                    <td><?php echo (int) ($conteo[$u->ID] ?? 0); ?></td>
                    <td>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:inline">
                            <?php wp_nonce_field('bs_firmas_' . $u->ID); ?>
                            <input type="hidden" name="action" value="bs_firmas">
                            <input type="hidden" name="accion" value="cambiar">
                            <input type="hidden" name="user_id" value="<?php echo (int) $u->ID; ?>">
                            <input type="hidden" name="attachment_id" value="">
                            <button type="button" class="button button-primary bs-elegir"><?php echo $tiene ? 'Cambiar foto' : 'Poner foto'; ?></button>
                        </form>
                        <?php if ($tiene) : ?>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:inline" onsubmit="return confirm('¿Quitar la foto de <?php echo esc_js($u->display_name); ?>?');">
                            <?php wp_nonce_field('bs_firmas_' . $u->ID); ?>
                            <input type="hidden" name="action" value="bs_firmas">
                            <input type="hidden" name="accion" value="quitar">
                            <input type="hidden" name="user_id" value="<?php echo (int) $u->ID; ?>">
                            <button class="button">Quitar</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script>
    jQuery(function ($) {
        $('.bs-elegir').on('click', function () {
            var form = $(this).closest('form');
            var marco = wp.media({ title: 'Elegir la foto', button: { text: 'Usar esta foto' }, library: { type: 'image' }, multiple: false });
            marco.on('select', function () {
                form.find('[name=attachment_id]').val(marco.state().get('selection').first().get('id'));
                form.trigger('submit');
            });
            marco.open();
        });
    });
    </script>
    <?php
}
