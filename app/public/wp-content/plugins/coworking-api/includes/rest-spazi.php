<?php
/**
 * Endpoint: GET /wp-json/coworking/v1/spazi
 * Restituisce tutti gli spazi con i loro meta
 */
add_action( 'rest_api_init', function () {
    register_rest_route( 'coworking/v1', '/spazi', [
        'methods'             => 'GET',
        'callback'            => 'cw_get_spazi',
        'permission_callback' => '__return_true',
    ] );

    register_rest_route( 'coworking/v1', '/spazi/(?P<id>\d+)', [
        'methods'             => 'GET',
        'callback'            => 'cw_get_spazio_singolo',
        'permission_callback' => '__return_true',
        'args'                => [
            'id' => [ 'validate_callback' => fn($v) => is_numeric($v) ],
        ],
    ] );
} );

function cw_get_spazi( WP_REST_Request $request ) {
    $posts = get_posts( [
        'post_type'      => 'cw_spazio',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'ASC',
    ] );

    return array_map( 'cw_formato_spazio', $posts );
}

function cw_get_spazio_singolo( WP_REST_Request $request ) {
    $post = get_post( (int) $request['id'] );

    if ( ! $post || $post->post_type !== 'cw_spazio' || $post->post_status !== 'publish' ) {
        return new WP_Error( 'not_found', 'Spazio non trovato', [ 'status' => 404 ] );
    }

    return cw_formato_spazio( $post );
}

function cw_formato_spazio( WP_Post $post ): array {
    $meta = get_post_meta( $post->ID );

    $thumbnail_url = '';
    if ( has_post_thumbnail( $post->ID ) ) {
        $thumbnail_url = get_the_post_thumbnail_url( $post->ID, 'large' );
    }

    return [
        'id'             => $post->ID,
        'nome'           => $post->post_title,
        'descrizione'    => wp_strip_all_tags( $post->post_content ),
        'immagine'       => $thumbnail_url,
        'metratura'      => $meta['cw_metratura'][0]     ?? '',
        'posti'          => $meta['cw_posti'][0]         ?? '',
        'tipo'           => $meta['cw_tipo'][0]          ?? 'ufficio',
        'prezzo_giorno'  => (float) ( $meta['cw_prezzo_giorno'][0] ?? 0 ),
        'prezzo_mese'    => (float) ( $meta['cw_prezzo_mese'][0]   ?? 0 ),
        'prezzo_ora'     => (float) ( $meta['cw_prezzo_ora'][0]    ?? 0 ),
        'evidenziato'    => (bool)  ( $meta['cw_evidenziato'][0]   ?? false ),
        'ordine'         => (int)   ( $meta['cw_ordine'][0]        ?? 0 ),
    ];
}
