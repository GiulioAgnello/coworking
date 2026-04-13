<?php
/**
 * Meta box visuale per gli spazi nel Gutenberg editor
 */
add_action( 'add_meta_boxes', function () {
    add_meta_box(
        'cw_spazio_dettagli',
        'Dettagli Spazio',
        'cw_render_meta_box_spazi',
        'cw_spazio',
        'normal',
        'high'
    );
} );

function cw_render_meta_box_spazi( WP_Post $post ) {
    wp_nonce_field( 'cw_salva_spazio', 'cw_spazio_nonce' );

    $fields = [
        'cw_metratura'   => [ 'label' => 'Metratura',              'type' => 'text',     'placeholder' => 'es. 25 m²' ],
        'cw_posti'       => [ 'label' => 'Capienza',               'type' => 'text',     'placeholder' => 'es. 1–2 persone' ],
        'cw_tipo'        => [ 'label' => 'Tipo',                   'type' => 'select',   'options' => [ 'ufficio' => 'Ufficio', 'sala' => 'Sala Riunioni' ] ],
        'cw_prezzo_giorno' => [ 'label' => 'Prezzo al giorno (€)', 'type' => 'number',   'placeholder' => 'es. 30' ],
        'cw_prezzo_mese' => [ 'label' => 'Prezzo al mese (€)',     'type' => 'number',   'placeholder' => 'es. 450' ],
        'cw_prezzo_ora'  => [ 'label' => 'Prezzo orario (€)',      'type' => 'number',   'placeholder' => 'solo per Sala Riunioni' ],
        'cw_ordine'      => [ 'label' => 'Ordine visualizzazione', 'type' => 'number',   'placeholder' => '1, 2, 3...' ],
        'cw_evidenziato' => [ 'label' => 'Metti in evidenza',      'type' => 'checkbox' ],
    ];

    echo '<style>
        .cw-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; padding: 8px 0; }
        .cw-meta-field { display: flex; flex-direction: column; gap: 4px; }
        .cw-meta-field label { font-weight: 600; font-size: 13px; color: #1e1e1e; }
        .cw-meta-field input[type="text"],
        .cw-meta-field input[type="number"],
        .cw-meta-field select { width: 100%; padding: 6px 10px; border: 1px solid #8c8f94; border-radius: 4px; font-size: 14px; }
        .cw-meta-checkbox { flex-direction: row; align-items: center; gap: 8px; margin-top: 8px; }
        .cw-meta-note { font-size: 11px; color: #757575; margin-top: 2px; }
    </style>';

    echo '<div class="cw-meta-grid">';

    foreach ( $fields as $key => $field ) {
        $value = get_post_meta( $post->ID, $key, true );

        if ( $field['type'] === 'checkbox' ) {
            echo '<div class="cw-meta-field cw-meta-checkbox" style="grid-column: 1 / -1;">';
            echo '<input type="checkbox" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="1" ' . checked( $value, '1', false ) . '>';
            echo '<label for="' . esc_attr($key) . '">' . esc_html($field['label']) . '</label>';
            echo '</div>';
        } elseif ( $field['type'] === 'select' ) {
            echo '<div class="cw-meta-field">';
            echo '<label for="' . esc_attr($key) . '">' . esc_html($field['label']) . '</label>';
            echo '<select id="' . esc_attr($key) . '" name="' . esc_attr($key) . '">';
            foreach ( $field['options'] as $opt_val => $opt_label ) {
                echo '<option value="' . esc_attr($opt_val) . '" ' . selected($value, $opt_val, false) . '>' . esc_html($opt_label) . '</option>';
            }
            echo '</select>';
            echo '</div>';
        } else {
            echo '<div class="cw-meta-field">';
            echo '<label for="' . esc_attr($key) . '">' . esc_html($field['label']) . '</label>';
            echo '<input type="' . esc_attr($field['type']) . '" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '" placeholder="' . esc_attr($field['placeholder'] ?? '') . '">';
            echo '</div>';
        }
    }

    echo '</div>';
}

add_action( 'save_post_cw_spazio', function ( int $post_id ) {
    if (
        ! isset( $_POST['cw_spazio_nonce'] ) ||
        ! wp_verify_nonce( $_POST['cw_spazio_nonce'], 'cw_salva_spazio' ) ||
        defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE
    ) {
        return;
    }

    $fields = [
        'cw_metratura'     => 'sanitize_text_field',
        'cw_posti'         => 'sanitize_text_field',
        'cw_tipo'          => 'sanitize_text_field',
        'cw_prezzo_giorno' => 'floatval',
        'cw_prezzo_mese'   => 'floatval',
        'cw_prezzo_ora'    => 'floatval',
        'cw_ordine'        => 'intval',
    ];

    foreach ( $fields as $key => $sanitize ) {
        if ( isset( $_POST[$key] ) ) {
            update_post_meta( $post_id, $key, $sanitize( $_POST[$key] ) );
        }
    }

    // Checkbox
    update_post_meta( $post_id, 'cw_evidenziato', isset( $_POST['cw_evidenziato'] ) ? '1' : '0' );
} );
