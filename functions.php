<?php
/**
 * Aeriqora theme setup. Presentation only; content belongs to WordPress.
 *
 * @package Aeriqora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load translations and editor styles.
 */
function aeriqora_setup() {
	load_theme_textdomain( 'aeriqora', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	// Block themes receive HTML5 support from WordPress core, so the theme does
	// not declare it again: the "script" and "style" arguments were deprecated
	// in WordPress 7.0.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 60,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/editor.css', 'assets/css/main.css', 'assets/css/comments.css' ) );
}
add_action( 'after_setup_theme', 'aeriqora_setup' );

/**
 * Stop core from printing its emoji script and stylesheet on the front end.
 *
 * The core detection script takes its image addresses from s.w.org; the theme
 * makes no requests to third-party servers, so the front end omits them.
 *
 * @return void
 */
function aeriqora_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'aeriqora_disable_emoji' );

/**
 * Preload the local fonts that the active typography actually uses.
 *
 * Explicit system presets use neither bundled font. Prata is only needed
 * for serif headings, selected in the Customizer or in Global Styles.
 *
 * @return void
 */
function aeriqora_preload_fonts() {
	if ( in_array( aeriqora_option( 'font_scheme' ), array( 'system', 'system-serif' ), true ) ) {
		return;
	}
	$fonts = array( 'manrope-variable.woff2' );
	if ( aeriqora_uses_serif_headings() ) {
		$fonts[] = 'prata-regular.woff2';
	}
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'aeriqora_preload_fonts', 1 );

/**
 * Whether the headings of the current site use the bundled serif font.
 *
 * The theme setting is checked first. When a site instead chooses a serif
 * family through Global Styles, the resolved user styles are inspected so the
 * font is still preloaded and does not flash in the fallback face.
 *
 * @return bool
 */
function aeriqora_uses_serif_headings() {
	$scheme = aeriqora_option( 'font_scheme' );
	if ( in_array( $scheme, array( 'sans', 'serif', 'system', 'system-serif' ), true ) ) {
		return 'serif' === $scheme;
	}
	if ( ! class_exists( 'WP_Theme_JSON_Resolver' ) ) {
		return false;
	}
	$user_data = WP_Theme_JSON_Resolver::get_user_data();
	if ( ! is_object( $user_data ) || ! method_exists( $user_data, 'get_data' ) ) {
		return false;
	}
	$data = $user_data->get_data();
	$family = $data['styles']['elements']['heading']['typography']['fontFamily'] ?? '';

	return is_string( $family ) && false !== stripos( $family, 'prata' );
}

/**
 * Reserve space for bundled images and prioritise the studio introduction.
 *
 * The hero illustration is the usual largest contentful paint element, while
 * project artwork often appears lower on the page. Core adds dimensions for
 * media library attachments; bundled theme illustrations need the same care.
 *
 * @param string $image         Image tag HTML.
 * @param string $context       Context such as "the_content".
 * @param int    $attachment_id Attachment ID, or 0 for bundled images.
 * @return string
 */
function aeriqora_content_image_attributes( $image, $context, $attachment_id ) {
	unset( $context, $attachment_id );
	$processor = new WP_HTML_Tag_Processor( $image );
	if ( ! $processor->next_tag( 'img' ) ) {
		return $image;
	}
	$src    = (string) $processor->get_attribute( 'src' );
	$prefix = get_template_directory_uri() . '/assets/images/';
	if ( 0 !== strpos( $src, $prefix ) ) {
		return $image;
	}

	// Use intrinsic pixels only when both dimensions are absent. The Image
	// block keeps its own crop, user sizing and responsive layout.
	$file  = preg_split( '/[?#]/', substr( $src, strlen( $prefix ) ), 2 )[0];
	$sizes = array(
		'studio-hero.webp'   => array( 1254, 1254 ),
		'about-studio.webp'  => array( 1774, 887 ),
		'project-nord.webp'  => array( 1024, 768 ),
		'project-forma.webp' => array( 1024, 768 ),
		'project-kile.webp'  => array( 1024, 768 ),
	);
	if ( isset( $sizes[ $file ] ) && null === $processor->get_attribute( 'width' ) && null === $processor->get_attribute( 'height' ) ) {
		$processor->set_attribute( 'width', (string) $sizes[ $file ][0] );
		$processor->set_attribute( 'height', (string) $sizes[ $file ][1] );
	}
	if ( in_array( $file, array( 'studio-hero.svg', 'studio-hero.webp' ), true ) ) {
		$processor->set_attribute( 'loading', 'eager' );
		$processor->set_attribute( 'fetchpriority', 'high' );
	} elseif ( preg_match( '/^project-(nord|forma|kile)\.(webp|svg)$/D', $file )
		&& null === $processor->get_attribute( 'loading' )
		&& 'high' !== strtolower( (string) $processor->get_attribute( 'fetchpriority' ) ) ) {
		$processor->set_attribute( 'loading', 'lazy' );
	}
	return $processor->get_updated_html();
}
add_filter( 'wp_content_img_tag', 'aeriqora_content_image_attributes', 10, 3 );

/**
 * Comment styles are needed only where a thread or a reply form can appear.
 */
function aeriqora_needs_comment_styles() {
	$needs = is_singular() && ( comments_open() || get_comments_number() > 0 );

	return (bool) apply_filters( 'aeriqora_needs_comment_styles', $needs );
}

/**
 * Load the small presentational layer shared by all templates.
 */
function aeriqora_enqueue_styles() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'aeriqora-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_style(
		'aeriqora-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'aeriqora-style' ),
		$version
	);
	if ( aeriqora_needs_comment_styles() ) {
		wp_enqueue_style(
			'aeriqora-comments',
			get_template_directory_uri() . '/assets/css/comments.css',
			array( 'aeriqora-main' ),
			$version
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aeriqora_enqueue_styles' );

/**
 * Load layout states after the active palette and comment presentation.
 */
function aeriqora_enqueue_option_styles() {
	$dependencies = array( 'aeriqora-main' );
	if ( wp_style_is( 'aeriqora-comments', 'enqueued' ) ) {
		$dependencies[] = 'aeriqora-comments';
	}
	wp_enqueue_style(
		'aeriqora-options',
		get_template_directory_uri() . '/assets/css/options.css',
		$dependencies,
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'aeriqora_enqueue_option_styles', 20 );

/**
 * Load the header search behaviour when the icon is enabled.
 */
function aeriqora_header_search_script() {
	if ( ! aeriqora_option( 'header_search' ) ) {
		return;
	}
	wp_enqueue_script(
		'aeriqora-header-search',
		get_template_directory_uri() . '/assets/js/header-search.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		array( 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'aeriqora_header_search_script', 30 );

/**
 * Give the inserter a focused, translated collection of design patterns.
 */
function aeriqora_register_pattern_categories() {
	register_block_pattern_category(
		'aeriqora-sections',
		array( 'label' => esc_html__( 'Aeriqora — Page sections', 'aeriqora' ) )
	);
	register_block_pattern_category(
		'aeriqora-pages',
		array( 'label' => esc_html__( 'Aeriqora — Full pages', 'aeriqora' ) )
	);
}
add_action( 'init', 'aeriqora_register_pattern_categories' );

require_once get_template_directory() . '/inc/back-to-top.php';
require_once get_template_directory() . '/inc/block-styles.php';
require_once get_template_directory() . '/inc/options.php';
require_once get_template_directory() . '/inc/patterns.php';
require_once get_template_directory() . '/inc/post-extras.php';
require_once get_template_directory() . '/inc/customizer.php';
