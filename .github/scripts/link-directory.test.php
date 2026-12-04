<?php
/** Offline directory contract. No WordPress, network, database or credentials. */
define( 'ABSPATH', __DIR__ );
function holt_holdings_link_setting( $key, $default ) { return $default; }
require dirname( __DIR__, 2 ) . '/template-parts/links-hub.php';

// PHP overwrites duplicate array keys before runtime validation can see them.
function duplicate_literal_keys( $source ) {
	$tokens = array_values( array_filter( token_get_all( $source ), static function ( $token ) {
		return ! is_array( $token ) || ! in_array( $token[0], array( T_WHITESPACE, T_COMMENT, T_DOC_COMMENT ), true );
	} ) );
	$stack = array(); $errors = array();
	foreach ( $tokens as $i => $token ) {
		if ( '(' === $token || '[' === $token ) {
			$previous = $tokens[ $i - 1 ] ?? null;
			$stack[] = array( 'array' => '[' === $token || ( is_array( $previous ) && T_ARRAY === $previous[0] ), 'keys' => array() );
		} elseif ( ')' === $token || ']' === $token ) {
			array_pop( $stack );
		} elseif ( is_array( $token ) && T_CONSTANT_ENCAPSED_STRING === $token[0] && ( $tokens[ $i + 1 ][0] ?? null ) === T_DOUBLE_ARROW ) {
			$index = count( $stack ) - 1;
			if ( $index < 0 || ! $stack[ $index ]['array'] ) { continue; }
			$key = stripcslashes( substr( $token[1], 1, -1 ) );
			if ( isset( $stack[ $index ]['keys'][ $key ] ) ) { $errors[] = "Duplicate literal key: $key (line {$token[2]})."; }
			$stack[ $index ]['keys'][ $key ] = true;
		}
	}
	return $errors;
}

function directory_errors( $groups, $expected ) {
	$errors = array(); $ids = array(); $urls = array();
	foreach ( $groups as $group_id => $group ) {
		if ( ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', (string) $group_id ) ) { $errors[] = 'Invalid category key.'; }
		if ( ! is_string( $group['title'] ?? null ) || '' === trim( $group['title'] ) ) { $errors[] = 'Missing category title.'; }
		if ( ! is_array( $group['items'] ?? null ) ) { $errors[] = 'Missing category items.'; continue; }
		foreach ( $group['items'] as $id => $item ) {
			if ( ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', (string) $id ) || strlen( 'links_' . $id ) > 80 ) { $errors[] = 'Invalid placement identifier.'; }
			if ( isset( $ids[ $id ] ) ) { $errors[] = "Duplicate item/placement: $id."; }
			$ids[ $id ] = $item;
			foreach ( array( 'label', 'description' ) as $field ) {
				if ( ! is_string( $item[ $field ] ?? null ) || '' === trim( $item[ $field ] ) ) { $errors[] = "Missing $field: $id."; }
			}
			$url = $item['url'] ?? '';
			$parts = is_string( $url ) ? parse_url( $url ) : false;
			if ( ! is_string( $url ) || ! filter_var( $url, FILTER_VALIDATE_URL ) || ! in_array( $parts['scheme'] ?? '', array( 'http', 'https' ), true ) || isset( $parts['user'] ) || isset( $parts['pass'] ) || preg_match( '/\s/', $url ) ) {
				$errors[] = "Invalid URL: $id.";
				continue;
			}
			if ( isset( $urls[ $url ] ) ) { $errors[] = "Duplicate destination: $id."; }
			$urls[ $url ] = true;
		}
	}
	foreach ( $expected as $id => $code ) {
		if ( ( $ids[ $id ]['url'] ?? '' ) !== 'https://amzn.to/' . $code ) { $errors[] = "Approved Amazon destination changed or missing: $id."; }
	}
	return $errors;
}

function require_check( $condition, $message ) {
	if ( ! $condition ) { fwrite( STDERR, "FAIL: $message\n" ); exit( 1 ); }
}
$source = file_get_contents( dirname( __DIR__, 2 ) . '/template-parts/links-hub.php' );
$expected = json_decode( file_get_contents( __DIR__ . '/amazon-links.expected.json' ), true, 512, JSON_THROW_ON_ERROR );
$directory = holt_holdings_amazon_directory();
require_check( '' === holt_holdings_amazon_url( 'jewelry-making' ), 'Owner-removed category reintroduced.' );
require_check( ! duplicate_literal_keys( $source ), implode( '\n', duplicate_literal_keys( $source ) ) );
require_check( ! directory_errors( $directory, $expected ), implode( '\n', directory_errors( $directory, $expected ) ) );

// Negative fixtures prove that the validator rejects real maintenance mistakes.
foreach ( array( '', 'not-a-url', 'javascript:alert(1)', 'https://user:password@example.com', 'https://example.com/a b' ) as $url ) {
	$bad = $directory; $bad['shop']['items']['storefront']['url'] = $url;
	require_check( (bool) directory_errors( $bad, $expected ), 'Invalid destination accepted.' );
}
foreach ( array( 'label', 'description', 'url' ) as $field ) {
	$bad = $directory; unset( $bad['shop']['items']['storefront'][ $field ] );
	require_check( (bool) directory_errors( $bad, $expected ), "Missing $field accepted." );
}
$bad = $directory; $bad['shop']['items']['audible'] = $directory['listening-reading']['items']['audible'];
require_check( (bool) directory_errors( $bad, $expected ), 'Duplicate item accepted.' );
$bad = $directory; $bad['shop']['items']['storefront']['url'] = $bad['listening-reading']['items']['audible']['url'];
require_check( (bool) directory_errors( $bad, $expected ), 'Duplicate destination accepted.' );
$bad = $directory; unset( $bad['video']['items'] );
require_check( (bool) directory_errors( $bad, $expected ), 'Missing category assignment accepted.' );
$bad = $directory; $bad['video']['title'] = '';
require_check( (bool) directory_errors( $bad, $expected ), 'Missing category label accepted.' );
$bad = $directory; $bad['shop']['items'][''] = $bad['shop']['items']['storefront'];
require_check( (bool) directory_errors( $bad, $expected ), 'Missing placement accepted.' );
foreach ( $directory as $group_id => $group ) {
	foreach ( $group['items'] as $id => $item ) {
		if ( ! isset( $expected[ $id ] ) ) { continue; }
		$bad = $directory; $bad[ $group_id ]['items'][ $id ]['url'] = 'https://amzn.to/changed';
		require_check( in_array( "Approved Amazon destination changed or missing: $id.", directory_errors( $bad, $expected ), true ), "Changed affiliate URL accepted: $id." );
	}
}
require_check( (bool) duplicate_literal_keys( "<?php return array('video'=>array(), 'video'=>array());" ), 'Duplicate category literal accepted.' );
require_check( (bool) duplicate_literal_keys( "<?php return ['items'=>['prime'=>1, 'prime'=>2]];" ), 'Duplicate item literal accepted.' );
require_check( ! duplicate_literal_keys( "<?php return ['a'=>['label'=>1], 'b'=>['label'=>2]];" ), 'Independent keys rejected.' );
echo "PASS: directory structure, URLs, stable placements, approved Amazon fixture and negative regression cases.\n";
