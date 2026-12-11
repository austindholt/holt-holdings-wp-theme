<?php
/** Render the real optional tag with offline WordPress doubles. Never loads Google. */
if ( PHP_SAPI !== 'cli' ) { http_response_code( 404 ); exit; }
define( 'ABSPATH', __DIR__ );
function get_template_directory() { return dirname( __DIR__, 2 ); }
function add_action(...$args) {} function add_filter(...$args) {}
function is_user_logged_in() { global $owner; return $owner; }
function current_user_can(...$args) { global $owner; return $owner; }
function get_theme_mod($key, $default = '') { global $measurement; return $key === 'ga4_measurement_id' ? $measurement : $default; }
function is_front_page() { global $route; return $route === ''; }
function is_home() { return false; }
function is_page() { global $route; return $route !== ''; }
function get_post_field(...$args) { global $route; return $route; }
function get_queried_object_id() { return 1; }
function get_permalink() { global $route; return 'http://holtholdings.us/'.$route.'/?email=fixture@example.invalid#private'; }
function home_url($path = '/') { return 'http://holtholdings.us'.$path; }
function wp_parse_url($url, $component = -1) { return parse_url($url, $component); }
function wp_json_encode($data, $flags = 0) { return json_encode($data, $flags); }
require get_template_directory().'/functions.php';
$fixtures = array();
foreach ( array(
    'links' => array('G-TEST1234', 'links', false),
    'home' => array('G-TEST1234', '', false),
    'other' => array('G-TEST1234', 'fixture@example.invalid', false),
    'disabled' => array('', 'links', false),
    'invalid' => array('invalid</script>', 'links', false),
    'admin' => array('G-TEST1234', 'links', true),
) as $name => $values ) {
    list($measurement, $route, $owner) = $values;
    ob_start(); holt_holdings_ga4_tag(); $fixtures[$name] = ob_get_clean();
}
echo json_encode($fixtures);
