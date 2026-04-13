<?php
/**
 * Endpoint: POST /wp-json/coworking/v1/prenotazioni
 * Riceve il form React e crea un post prenotazione
 */
add_action( 'rest_api_init', function () {
    register_rest_route( 'coworking/v1', '/prenotazioni', [
        'methods'             => 'POST',
        'callback'            => 'cw_crea_prenotazione',
        'permission_callback' => '__return_true',
        'args'                => cw_prenotazione_args(),
    ] );
} );

function cw_prenotazione_args(): array {
    return [
        'nome'       => [ 'required' => true,  'sanitize_callback' => 'sanitize_text_field' ],
        'cognome'    => [ 'required' => true,  'sanitize_callback' => 'sanitize_text_field' ],
        'email'      => [ 'required' => true,  'sanitize_callback' => 'sanitize_email',
                          'validate_callback' => fn($v) => is_email($v) ],
        'telefono'   => [ 'required' => false, 'sanitize_callback' => 'sanitize_text_field' ],
        'spazio'     => [ 'required' => true,  'sanitize_callback' => 'sanitize_text_field' ],
        'tipo'       => [ 'required' => true,  'sanitize_callback' => 'sanitize_text_field',
                          'validate_callback' => fn($v) => in_array($v, ['giornaliero','mensile','orario'], true) ],
        'dataInizio' => [ 'required' => true,  'sanitize_callback' => 'sanitize_text_field' ],
        'dataFine'   => [ 'required' => false, 'sanitize_callback' => 'sanitize_text_field' ],
        'note'       => [ 'required' => false, 'sanitize_callback' => 'sanitize_textarea_field' ],
    ];
}

function cw_crea_prenotazione( WP_REST_Request $request ) {
    $spazio_id   = (int) $request['spazio'];
    $spazio_post = get_post( $spazio_id );
    $spazio_nome = $spazio_post ? $spazio_post->post_title : 'Spazio #' . $spazio_id;

    $nome    = $request['nome'];
    $cognome = $request['cognome'];

    $post_id = wp_insert_post( [
        'post_type'   => 'cw_prenotazione',
        'post_status' => 'publish',
        'post_title'  => "$nome $cognome – $spazio_nome – " . $request['dataInizio'],
    ] );

    if ( is_wp_error( $post_id ) ) {
        return new WP_Error( 'insert_failed', 'Errore nel salvataggio', [ 'status' => 500 ] );
    }

    $meta_map = [
        'cw_nome'        => $nome,
        'cw_cognome'     => $cognome,
        'cw_email'       => $request['email'],
        'cw_telefono'    => $request['telefono'] ?? '',
        'cw_spazio_id'   => (string) $spazio_id,
        'cw_spazio_nome' => $spazio_nome,
        'cw_tipo'        => $request['tipo'],
        'cw_data_inizio' => $request['dataInizio'],
        'cw_data_fine'   => $request['dataFine'] ?? '',
        'cw_note'        => $request['note'] ?? '',
        'cw_stato'       => 'in_attesa',
    ];

    foreach ( $meta_map as $key => $value ) {
        update_post_meta( $post_id, $key, $value );
    }

    // Email di notifica all'admin
    $admin_email = get_option( 'admin_email' );
    $subject = "Nuova prenotazione: $spazio_nome";
    $body  = "Hai ricevuto una nuova richiesta di prenotazione.\n\n";
    $body .= "Nome: $nome $cognome\n";
    $body .= "Email: {$request['email']}\n";
    $body .= "Telefono: {$request['telefono']}\n";
    $body .= "Spazio: $spazio_nome\n";
    $body .= "Tipo: {$request['tipo']}\n";
    $body .= "Dal: {$request['dataInizio']}\n";
    $body .= "Al: {$request['dataFine']}\n";
    $body .= "Note: {$request['note']}\n\n";
    $body .= "Gestisci la prenotazione: " . admin_url( 'post.php?post=' . $post_id . '&action=edit' );

    wp_mail( $admin_email, $subject, $body );

    return new WP_REST_Response( [
        'success' => true,
        'message' => 'Prenotazione ricevuta. Ti contatteremo presto.',
        'id'      => $post_id,
    ], 201 );
}
