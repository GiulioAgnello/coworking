<?php
/**
 * Custom Post Type: Prenotazione
 * Ogni invio del form React crea un post qui
 */
add_action( 'init', function () {
    register_post_type( 'cw_prenotazione', [
        'label'           => 'Prenotazioni',
        'labels'          => [
            'name'          => 'Prenotazioni',
            'singular_name' => 'Prenotazione',
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'show_in_rest'    => false,  // non esposta pubblicamente
        'supports'        => [ 'title' ],
        'menu_icon'       => 'dashicons-calendar-alt',
        'capability_type' => 'post',
    ] );
} );

add_action( 'init', function () {
    $fields = [
        'cw_nome'        => 'string',
        'cw_cognome'     => 'string',
        'cw_email'       => 'string',
        'cw_telefono'    => 'string',
        'cw_spazio_id'   => 'string',
        'cw_spazio_nome' => 'string',
        'cw_tipo'        => 'string',
        'cw_data_inizio' => 'string',
        'cw_data_fine'   => 'string',
        'cw_note'        => 'string',
        'cw_stato'       => 'string',  // in_attesa | confermata | annullata
    ];

    foreach ( $fields as $key => $type ) {
        register_post_meta( 'cw_prenotazione', $key, [
            'single'        => true,
            'type'          => $type,
            'show_in_rest'  => false,
            'auth_callback' => '__return_true',
        ] );
    }
} );
