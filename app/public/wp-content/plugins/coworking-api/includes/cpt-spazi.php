<?php
/**
 * Custom Post Type: Spazio
 * Gestisce gli spazi del coworking (uffici, sala riunioni)
 */
add_action( 'init', function () {
    register_post_type( 'cw_spazio', [
        'label'               => 'Spazi',
        'labels'              => [
            'name'          => 'Spazi',
            'singular_name' => 'Spazio',
            'add_new_item'  => 'Aggiungi Spazio',
            'edit_item'     => 'Modifica Spazio',
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,   // abilita Gutenberg e REST API base
        'rest_base'           => 'spazi-wp',
        'supports'            => [ 'title', 'editor', 'thumbnail' ],
        'menu_icon'           => 'dashicons-building',
    ] );
} );

/**
 * Registra i meta fields degli spazi (visibili in REST API)
 */
add_action( 'init', function () {
    $fields = [
        'cw_metratura'      => [ 'type' => 'string',  'label' => 'Metratura (es. 15 m²)' ],
        'cw_posti'          => [ 'type' => 'string',  'label' => 'Posti (es. 1–2 persone)' ],
        'cw_tipo'           => [ 'type' => 'string',  'label' => 'Tipo: ufficio | sala' ],
        'cw_prezzo_giorno'  => [ 'type' => 'number',  'label' => 'Prezzo al giorno (€)' ],
        'cw_prezzo_mese'    => [ 'type' => 'number',  'label' => 'Prezzo al mese (€)' ],
        'cw_prezzo_ora'     => [ 'type' => 'number',  'label' => 'Prezzo orario (€) – solo sala' ],
        'cw_ordine'         => [ 'type' => 'integer', 'label' => 'Ordine di visualizzazione' ],
        'cw_evidenziato'    => [ 'type' => 'boolean', 'label' => 'Metti in evidenza' ],
    ];

    foreach ( $fields as $key => $config ) {
        register_post_meta( 'cw_spazio', $key, [
            'single'       => true,
            'type'         => $config['type'],
            'show_in_rest' => true,
            'auth_callback' => '__return_true',
        ] );
    }
} );
