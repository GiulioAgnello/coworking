<?php
/**
 * Plugin Name: Coworking API
 * Description: Custom Post Types e REST API per il sito coworking
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once __DIR__ . '/includes/cpt-spazi.php';
require_once __DIR__ . '/includes/cpt-prenotazioni.php';
require_once __DIR__ . '/includes/meta-box-spazi.php';
require_once __DIR__ . '/includes/rest-spazi.php';
require_once __DIR__ . '/includes/rest-prenotazioni.php';
require_once __DIR__ . '/includes/cors.php';
