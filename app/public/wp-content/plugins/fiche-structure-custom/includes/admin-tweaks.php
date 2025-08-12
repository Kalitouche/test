<?php
add_action('admin_init', function () {
    $post_type = 'gd_place';

    if (!post_type_exists($post_type)) return;

    remove_post_type_support($post_type, 'editor');
    remove_meta_box('postexcerpt', $post_type, 'normal');
    remove_meta_box('commentstatusdiv', $post_type, 'normal');
    remove_meta_box('commentsdiv', $post_type, 'normal');
});

add_action('admin_footer', function () {
    $screen = get_current_screen();
    if ($screen->post_type !== 'gd_place') return;
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const structureBox = document.querySelector('.postbox.acf-postbox');
        const geoBox = document.getElementById('geodir_post_info');
        if (structureBox && geoBox) {
            geoBox.parentNode.insertBefore(geoBox, structureBox );
        }
    });
    </script>
    <?php
});
?>
