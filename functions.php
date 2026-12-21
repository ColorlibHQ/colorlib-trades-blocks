<?php
/** Native starter and editor support. */
defined( 'ABSPATH' ) || exit;
const COLORLIB_TRADES_VERSION = '1.0.1';
const COLORLIB_TRADES_SETUP_FLAG = 'colorlib_trades_setup_complete';
require get_parent_theme_file_path( 'inc/starter-core.php' );
require get_parent_theme_file_path( 'inc/starter-content.php' );
require get_parent_theme_file_path( 'inc/edition.php' );
require get_parent_theme_file_path( 'inc/library.php' );
require get_parent_theme_file_path( 'inc/experience.php' );
require get_parent_theme_file_path( 'inc/starter-layouts.php' );
require get_parent_theme_file_path( 'inc/starter-setup.php' );
require get_parent_theme_file_path( 'inc/starter-screen.php' );
require get_parent_theme_file_path( 'inc/enquiry.php' );
require get_parent_theme_file_path( 'inc/updates.php' );

add_action( 'after_setup_theme', static function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/design.css' );
	add_editor_style( 'assets/starter.css' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	
} );
add_action( 'wp_enqueue_scripts', static function () {
	wp_enqueue_style( 'colorlib-trades-style', get_parent_theme_file_uri( 'assets/design.css' ), array(), COLORLIB_TRADES_VERSION );
	if ( ! get_option( COLORLIB_TRADES_STARTER_OPTION ) ) {
		colorlib_trades_starter_assets();
	}
} );
add_filter( 'colorlib_trades_quote_services', static function () {
	$briefs = colorlib_trades_starter_briefs();
	$names = colorlib_trades_starter_item_names() ?: array_column( reset( $briefs )['items'], 0 );
	$active = get_option( COLORLIB_TRADES_STARTER_OPTION, array() );
	$key = $active['slug'] ?? '';
	if ( in_array( $key, array( 'firm', 'locksmith', 'plumber', 'roofing', 'garage' ), true ) ) {
		$names = array_merge( $names, array_column( colorlib_trades_library()[ $key ]['records'], 1 ) );
	}
	return array_values( array_unique( $names ) );
} );
add_filter( 'colorlib_trades_form_fields', static function ( $fields, $type ) {
	unset( $fields['drawings'] );
	if ( 'quote' === $type ) {
		$fields['company']['label'] = __( 'Service area', 'colorlib-trades' );
		unset( $fields['company']['autocomplete'] );
	}
	return $fields;
}, 10, 2 );

add_action( 'init', static function () {
	register_block_pattern_category( 'colorlib-trades', array( 'label' => __( 'Local trades', 'colorlib-trades' ) ) );
	foreach ( colorlib_trades_get_starter_sites() as $site ) {
		foreach ( array( 'catalog', 'story', 'tool', 'guide', 'contact' ) as $role ) {
			$site['one_page'] = true;
			$markup = colorlib_trades_starter_section( $site, $role );
			$state = get_option( COLORLIB_TRADES_STARTER_OPTION, array() );
			$url = isset( $state['pages']['contact'] ) ? get_permalink( $state['pages']['contact'] ) : '';
			if ( ! $url && ! empty( $state['pages']['home'] ) ) {
				$url = home_url( '/#cl-contact' );
			}
			if ( ! $url ) {
				$markup = str_replace( colorlib_trades_starter_link( $site['cta'], '#cl-action' ), '', $markup );
			} else {
				$markup = str_replace( 'href="#cl-action"', 'href="' . esc_url( $url ) . '"', $markup );
			}
			$markup = colorlib_trades_starter_resolve( $markup, $site + array( 'url' => '' ), $state['pages'] ?? array() );
			$markup = str_replace( ',"anchor":"cl-' . $role . '"', '', $markup );
			$markup = str_replace( ' id="cl-' . $role . '"', '', $markup );
			register_block_pattern( 'colorlib-trades/section-' . $site['key'] . '-' . $role, array(
				'title' => $site['title'] . ' / ' . $site['pages'][ $role ]['title'],
				'categories' => array( 'colorlib-trades' ),
				'content' => $markup,
			) );
		}
	}
} );

require get_parent_theme_file_path( 'inc/showcase.php' );
