<?php
add_shortcode('acf_drag_display', function ($atts) {
    $atts = shortcode_atts([
        'field' => '',
        'title' => '',
        'post_id' => get_the_ID(),
    ], $atts);

    if (!$atts['field']) return '';

    $value = get_field($atts['field'], $atts['post_id']);
    if (!$value) return '';

    $items = array_map('trim', explode(',', $value));
    if (empty($items)) return '';

    ob_start();
    ?>
    <div class="acf-drag-display">
        <?php if ($atts['title']) : ?>
            <h4><?php echo esc_html($atts['title']); ?></h4>
        <?php endif; ?>
        <ul>
            <?php foreach ($items as $item): ?>
                <li><?php echo esc_html($item); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
    return ob_get_clean();
});
?>
<?php
add_shortcode('acf_checkbox_list', function ($atts) {
    $atts = shortcode_atts([
        'field' => '',
        'title' => '',
        'post_id' => get_the_ID(),
    ], $atts);

    if (empty($atts['field'])) return '';

    $values = get_field($atts['field'], $atts['post_id']);
    if (empty($values) || !is_array($values)) return '';

    ob_start();
    ?>
    <div class="acf-checkbox-list">
        <?php if (!empty($atts['title'])) : ?>
            <h4><?php echo esc_html($atts['title']); ?></h4>
        <?php endif; ?>
        <ul>
            <?php foreach ($values as $val) : ?>
                <li><?php echo esc_html($val); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
    return ob_get_clean();
});
?>

<?php
// Colorer automatiquement le GD > Post Badge par post (via default_category)
add_action('wp_footer', function () {
    if ( is_admin() ) return;

    global $wp_query, $wpdb;

    if ( empty( $wp_query ) || empty( $wp_query->posts ) ) return;

    $css = [];

    foreach ( $wp_query->posts as $p ) {
        $post_id   = (int) $p->ID;
        $post_type = get_post_type( $post_id );
        if ( ! $post_type ) continue;

        // Table de détails GeoDirectory pour ce CPT
        $detail_table = $wpdb->prefix . 'geodir_' . $post_type . '_detail';
        // Vérifie que la table existe
        $exists = $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = %s",
            $detail_table
        ) );

        $default_cat_id = 0;
        if ( $exists ) {
            $default_cat_id = (int) $wpdb->get_var( $wpdb->prepare(
                "SELECT default_category FROM {$detail_table} WHERE post_id = %d",
                $post_id
            ) );
        }
        if ( ! $default_cat_id ) {
            // Fallback éventuel si le champ est copié en post meta
            $default_cat_id = (int) get_post_meta( $post_id, 'default_category', true );
        }
        if ( ! $default_cat_id ) continue;

        // Couleur définie dans la catégorie (term meta)
        $color = get_term_meta( $default_cat_id, 'ct_cat_color', true );
        if ( ! $color ) continue;

        // Cible le badge de CE post : <span class="... kab-badge" data-id="POST_ID" ...>
        $css[] = "span.kab-badge[data-id='{$post_id}']{background-color:{$color}!important;border-color:{$color}!important;color:#fff!important;}";
    }

    if ( ! empty( $css ) ) {
        echo "<style id='gd-badge-colors-by-post'>\n" . implode("\n", $css) . "\n</style>";
    }
}, 99);