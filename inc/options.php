<?php
/**
 * Presentation options shared by the Customizer and block templates.
 *
 * @package Aeriqora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All option defaults. Existing sites keep their current appearance.
 *
 * @return array<string, mixed>
 */
function aeriqora_option_defaults() {
	return array(
		'color_scheme'        => 'global',
		'font_scheme'         => 'global',
		'layout_content'      => '760',
		'layout_wide'         => '1240',
		'header_sticky'       => false,
		'header_compact'      => false,
		'header_border'       => false,
		'header_action'       => false, // Show the optional action only when a Contact page is available.
		'header_search'       => true,
		'home_hero'           => true,
		'home_services'       => true,
		'home_projects'       => true,
		'home_process'        => true,
		'home_testimonial'    => true,
		'home_journal'        => true,
		'home_cta'            => true,
		'home_latest_count'   => '3',
		'single_featured'     => true,
		'single_category'     => true,
		'single_author'       => true,
		'single_date'         => true,
		'single_tags'         => true,
		'single_navigation'   => true,
		'single_comments'     => true,
		'single_nav_style'    => 'cards',
		'single_related'      => true,
		'single_related_count' => '3',
		'single_related_title' => '',
		'single_author_box'   => true,
		'single_author_bio'   => true,
		'single_reading_time' => true,
		'single_reading_progress' => true,
		'archive_layout'      => 'grid',
		'archive_columns'     => '2',
		'archive_per_page'    => '6',
		'archive_pagination'  => 'arrows',
		'archive_featured'    => true,
		'archive_date'        => true,
		'archive_category'    => true,
		'archive_excerpt'     => true,
		'footer_branding'     => true,
		'footer_navigation'   => true,
		'footer_contact'      => true,
		'footer_bottom'       => true,
		'footer_compact'      => false,
		'comments_style'      => 'cards',
		'comments_avatars'    => true,
		'comments_dates'      => true,
		'comment_count'       => true,
	);
}

/**
 * Read one theme option without scattering default values through templates.
 *
 * @param string $name Option name without the aeriqora_ prefix.
 * @return mixed
 */
function aeriqora_option( $name ) {
	$defaults = aeriqora_option_defaults();
	if ( ! array_key_exists( $name, $defaults ) ) {
		return null;
	}
	return get_theme_mod( 'aeriqora_' . $name, $defaults[ $name ] );
}

/**
 * Resolve an example page link to a page that exists on this site.
 *
 * Bundled patterns link to pages such as "Contact", "Projects" or a project
 * case. A fresh installation does not have them yet, so a hard-coded URL would
 * end in a 404. Return the permalink of the published page and the standard
 * fallback otherwise, so the link never leads to a missing page or to "#".
 *
 * @param string      $path     Page path without slashes, for example "projects/nord".
 * @param string|null $fallback URL to use while the page does not exist. Null means the home page.
 * @return string Raw URL; escape it where it is printed. Empty only when $fallback is ''.
 */
function aeriqora_page_url( $path, $fallback = null ) {
	static $urls = array();
	$path        = trim( (string) $path, '/' );
	if ( '' === $path ) {
		return home_url( '/' );
	}
	$key = get_current_blog_id() . ':' . $path;
	if ( ! array_key_exists( $key, $urls ) ) {
		$page          = get_page_by_path( $path, OBJECT, 'page' );
		$permalink     = $page instanceof WP_Post && 'publish' === $page->post_status ? get_permalink( $page ) : false;
		$urls[ $key ]  = $permalink ? $permalink : '';
	}
	if ( '' !== $urls[ $key ] ) {
		return $urls[ $key ];
	}
	return null === $fallback ? home_url( '/' ) : $fallback;
}

/**
 * Use the posts index for a posts-based front page unless its template was edited.
 *
 * @param string[] $templates Template candidates in priority order.
 * @return string[]
 */
function aeriqora_posts_front_page_templates( $templates ) {
	if ( ! is_home() || is_child_theme() ) {
		return $templates;
	}

	$front_page = get_block_template( get_stylesheet() . '//front-page' );
	if ( $front_page && 'theme' === $front_page->source ) {
		return array( 'home.php', 'index.php' );
	}

	return $templates;
}
add_filter( 'frontpage_template_hierarchy', 'aeriqora_posts_front_page_templates' );

/**
 * Test a marker class in parsed block attributes.
 *
 * @param array<string, mixed> $block Parsed block.
 * @param string               $class Required class.
 * @return bool
 */
function aeriqora_block_has_class( $block, $class ) {
	if ( empty( $block['attrs']['className'] ) || ! is_string( $block['attrs']['className'] ) ) {
		return false;
	}
	return in_array( $class, preg_split( '/\s+/', $block['attrs']['className'] ), true );
}

/**
 * Read a bundled, allowlisted style definition.
 *
 * @param string $name Style name without directory or extension.
 * @return array<string, mixed>
 */
function aeriqora_style_definition( $name ) {
	if ( ! in_array( $name, array( 'theme', 'dark', 'sage', 'clay', 'serif' ), true ) ) {
		return array();
	}
	$file = 'theme' === $name ? get_template_directory() . '/theme.json' : get_template_directory() . '/styles/' . $name . '.json';
	if ( ! is_readable( $file ) ) {
		return array();
	}
	$data = wp_json_file_decode( $file, array( 'associative' => true ) );
	return is_array( $data ) ? $data : array();
}

/**
 * Apply the palette and font choices through the native Global Styles layer.
 *
 * The two choices compose independently. Color presets always provide the
 * matching base button rules, even if another style was previously selected.
 *
 * @param WP_Theme_JSON_Data $theme_json User style data object.
 * @return WP_Theme_JSON_Data
 */
function aeriqora_design_theme_json( $theme_json ) {
	$palette = aeriqora_sanitize_choice( aeriqora_option( 'color_scheme' ), array( 'global', 'air', 'night', 'sage', 'clay' ), 'global' );
	$font    = aeriqora_sanitize_choice( aeriqora_option( 'font_scheme' ), array( 'global', 'sans', 'serif', 'system', 'system-serif' ), 'global' );
	if ( 'global' === $palette && 'global' === $font ) {
		return $theme_json;
	}
	$base       = aeriqora_style_definition( 'theme' );
	$base_style = isset( $base['styles'] ) && is_array( $base['styles'] ) ? $base['styles'] : array();
	if ( ! $base_style || ( 'global' !== $font && ! is_array( $base_style['typography'] ?? null ) ) ) {
		return $theme_json;
	}
	$settings   = array();
	$styles     = array();
	if ( 'global' !== $palette ) {
		$variation = 'air' === $palette ? $base : aeriqora_style_definition( 'night' === $palette ? 'dark' : $palette );
		$button    = array();
		foreach ( array( 'color', ':hover', ':focus-visible' ) as $property ) {
			if ( isset( $base_style['elements']['button'][ $property ] ) ) {
				$button[ $property ] = $base_style['elements']['button'][ $property ];
			}
		}
		$settings['color'] = isset( $variation['settings']['color'] ) ? $variation['settings']['color'] : array();
		$styles            = array(
			'color'    => isset( $base_style['color'] ) ? $base_style['color'] : array(),
			'elements' => array(
				'button'  => $button,
				'heading' => array( 'color' => isset( $base_style['elements']['heading']['color'] ) ? $base_style['elements']['heading']['color'] : array() ),
				'link'    => array( 'color' => isset( $base_style['elements']['link']['color'] ) ? $base_style['elements']['link']['color'] : array() ),
				'caption' => array( 'color' => isset( $base_style['elements']['caption']['color'] ) ? $base_style['elements']['caption']['color'] : array() ),
			),
		);
		// Air uses the base file. Its typography and spacing belong to Global Styles.
		if ( 'air' !== $palette && isset( $variation['styles'] ) && is_array( $variation['styles'] ) ) {
			$styles = array_replace_recursive( $styles, $variation['styles'] );
		}
	}
	if ( 'global' !== $font ) {
		$heading = isset( $base_style['elements']['heading']['typography'] ) ? $base_style['elements']['heading']['typography'] : array();
		$title   = isset( $base_style['blocks']['core/post-title']['typography'] ) ? $base_style['blocks']['core/post-title']['typography'] : array();
		$family  = 'manrope';
		if ( 'system' === $font || 'system-serif' === $font ) {
			$family = $font;
		}
		$heading['fontFamily'] = 'var(--wp--preset--font-family--' . $family . ')';
		$title['fontFamily']   = 'var(--wp--preset--font-family--' . $family . ')';
		if ( 'system-serif' === $font ) {
			$heading['fontWeight']    = '700';
			$heading['letterSpacing'] = '-0.025em';
			$heading['lineHeight']    = '1.18';
			$title['fontWeight']      = '700';
		}
		$font_styles = array(
			'typography' => array_replace( $base_style['typography'], array( 'fontFamily' => 'var(--wp--preset--font-family--' . $family . ')' ) ),
			'elements'   => array( 'heading' => array( 'typography' => $heading ) ),
			'blocks'     => array( 'core/post-title' => array( 'typography' => $title ) ),
		);
		if ( 'serif' === $font ) {
			$serif = aeriqora_style_definition( 'serif' );
			if ( isset( $serif['styles'] ) && is_array( $serif['styles'] ) ) {
				$font_styles = array_replace_recursive( $font_styles, $serif['styles'] );
			}
		}
		$styles = array_replace_recursive( $styles, $font_styles );
	}
	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => $settings,
			'styles'   => $styles,
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'aeriqora_design_theme_json', 20 );
add_filter( 'wp_theme_json_data_user', 'aeriqora_design_theme_json', 20 );

/**
 * Read a width only when the site owner chose one in the Customizer.
 *
 * Global Styles owns the base widths. A stored theme mod is the only reliable
 * signal that the Customizer value should win; without it the user's own
 * Global Styles widths must stay untouched.
 *
 * @param string            $name    Option name without the aeriqora_ prefix.
 * @param array<int,string> $allowed Allowed pixel values.
 * @return string|null Null when no explicit choice exists.
 */
function aeriqora_layout_choice( $name, $allowed ) {
	return aeriqora_explicit_choice( $name, $allowed );
}

/**
 * Apply the selected base widths through the native theme.json pipeline.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme data object.
 * @return WP_Theme_JSON_Data
 */
function aeriqora_layout_theme_json( $theme_json ) {
	$content = aeriqora_layout_choice( 'layout_content', array( '680', '760', '840' ) );
	$wide    = aeriqora_layout_choice( 'layout_wide', array( '1120', '1240', '1360' ) );
	if ( null === $content && null === $wide ) {
		return $theme_json;
	}
	$layout = array();
	if ( null !== $content ) {
		$layout['contentSize'] = $content . 'px';
	}
	if ( null !== $wide ) {
		$layout['wideSize'] = $wide . 'px';
	}
	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => array(
				'layout' => $layout,
			),
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'aeriqora_layout_theme_json' );
add_filter( 'wp_theme_json_data_user', 'aeriqora_layout_theme_json' );

/**
 * Add layout state without replacing classes supplied by WordPress.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function aeriqora_option_body_classes( $classes ) {
	if ( aeriqora_option( 'header_sticky' ) ) {
		$classes[] = 'aeriqora-header-sticky';
	}
	if ( aeriqora_option( 'header_compact' ) ) {
		$classes[] = 'aeriqora-header-compact';
	}
	if ( aeriqora_option( 'header_border' ) ) {
		$classes[] = 'aeriqora-header-bordered';
	}
	if ( aeriqora_option( 'footer_compact' ) ) {
		$classes[] = 'aeriqora-footer-compact';
	}
	if ( is_home() || is_archive() || is_search() ) {
		$layout    = aeriqora_sanitize_choice( aeriqora_option( 'archive_layout' ), array( 'grid', 'list' ), 'grid' );
		$classes[] = 'aeriqora-archive-' . $layout;
	}
	if ( is_singular() && 'minimal' === aeriqora_option( 'comments_style' ) ) {
		$classes[] = 'aeriqora-comments-minimal';
	}
	if ( is_singular( 'post' ) && 'minimal' === aeriqora_option( 'single_nav_style' ) ) {
		$classes[] = 'aeriqora-nav-minimal';
	}
	if ( ( is_home() || is_archive() || is_search() ) && 'numbers' === aeriqora_option( 'archive_pagination' ) ) {
		$classes[] = 'aeriqora-pagination-numbers';
	}
	return $classes;
}
add_filter( 'body_class', 'aeriqora_option_body_classes' );

/**
 * Read a choice only when the site owner saved one in the Customizer.
 *
 * Archive and homepage query settings are presentation defaults, not locks:
 * without an explicit choice the Query Loop blocks keep the values from the
 * Site Editor and the Reading settings.
 *
 * @param string            $name    Option name without the aeriqora_ prefix.
 * @param array<int,string> $allowed Allowed values.
 * @return string|null Null when no explicit choice exists.
 */
function aeriqora_explicit_choice( $name, $allowed ) {
	$value = get_theme_mod( 'aeriqora_' . $name, null );
	return null === $value ? null : aeriqora_sanitize_choice( $value, $allowed, null );
}

/**
 * Keep inherited Query Loop pagination in sync with the archive setting.
 *
 * @param WP_Query $query Main WordPress query.
 */
function aeriqora_archive_main_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() || $query->is_archive() || $query->is_search() ) {
		$per_page = aeriqora_explicit_choice( 'archive_per_page', array( '3', '6', '9', '12' ) );
		if ( null !== $per_page ) {
			$query->set( 'posts_per_page', (int) $per_page );
		}
	}
}
add_action( 'pre_get_posts', 'aeriqora_archive_main_query' );

/**
 * Adjust native query blocks while keeping them editable in the Site Editor.
 *
 * The marker classes belong to the bundled templates. Values are overridden
 * only when the matching Customizer control has an explicit saved value, so
 * editing the same Query Loop in the Site Editor still works on its own.
 *
 * @param array<string, mixed> $block Parsed block.
 * @return array<string, mixed>
 */
function aeriqora_option_query_attributes( $block ) {
	if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
		foreach ( $block['innerBlocks'] as $index => $inner_block ) {
			$block['innerBlocks'][ $index ] = aeriqora_option_query_attributes( $inner_block );
		}
	}
	// This filter runs on every block. Read only the options used by this node.
	$name = $block['blockName'] ?? '';
	if ( 'core/query' === $name ) {
		if ( isset( $block['attrs']['query'] ) && ! is_array( $block['attrs']['query'] ) ) {
			return $block;
		}
		if ( aeriqora_block_has_class( $block, 'aeriqora-archive-query' ) ) {
			$per_page = aeriqora_explicit_choice( 'archive_per_page', array( '3', '6', '9', '12' ) );
		} elseif ( aeriqora_block_has_class( $block, 'aeriqora-home-journal-query' ) ) {
			$per_page = aeriqora_explicit_choice( 'home_latest_count', array( '3', '6' ) );
		} else {
			return $block;
		}
		if ( null !== $per_page ) {
			$block['attrs']['query']['perPage'] = (int) $per_page;
		}
		return $block;
	}
	if ( 'core/post-template' !== $name || ! aeriqora_block_has_class( $block, 'aeriqora-archive-posts' ) ) {
		return $block;
	}
	$layout  = aeriqora_explicit_choice( 'archive_layout', array( 'grid', 'list' ) );
	$columns = aeriqora_explicit_choice( 'archive_columns', array( '1', '2', '3' ) );
	if ( null === $layout && null === $columns ) {
		return $block;
	}
	$block['attrs']['layout'] = array(
		'type'        => 'grid',
		'columnCount' => 'list' === $layout ? 1 : (int) ( $columns ?? '2' ),
	);
	return $block;
}
add_filter( 'render_block_data', 'aeriqora_option_query_attributes' );

/**
 * Keep the front-end variables aligned with the two layout settings.
 *
 * Prints nothing until a width is explicitly chosen, otherwise the inline
 * variables would override Global Styles on every site.
 */
function aeriqora_option_layout_styles() {
	$content = aeriqora_layout_choice( 'layout_content', array( '680', '760', '840' ) );
	$wide    = aeriqora_layout_choice( 'layout_wide', array( '1120', '1240', '1360' ) );
	if ( null === $content && null === $wide ) {
		return;
	}
	$css = '';
	if ( null !== $content ) {
		$css .= '--wp--style--global--content-size:' . $content . 'px;';
	}
	if ( null !== $wide ) {
		$css .= '--wp--style--global--wide-size:' . $wide . 'px;';
	}
	wp_add_inline_style( 'aeriqora-options', ':root{' . $css . '}' );
}
add_action( 'wp_enqueue_scripts', 'aeriqora_option_layout_styles', 25 );

/**
 * Toggle only marked presentational blocks; user content remains untouched.
 *
 * @param string               $content Rendered block HTML.
 * @param array<string, mixed> $block   Parsed block.
 * @return string
 */
function aeriqora_option_block_visibility( $content, $block ) {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $content;
	}
	// A fragment jump alone can leave keyboard focus on the skip link.
	// Keep the native landmark out of the normal Tab sequence.
	if ( 'core/group' === ( $block['blockName'] ?? '' ) && 'main' === ( $block['attrs']['tagName'] ?? '' ) ) {
		$landmark = new WP_HTML_Tag_Processor( $content );
		if ( $landmark->next_tag( 'main' ) && null === $landmark->get_attribute( 'tabindex' ) ) {
			$landmark->set_attribute( 'tabindex', '-1' );
			return $landmark->get_updated_html();
		}
	}
	$classes = $block['attrs']['className'] ?? '';
	if ( ! is_string( $classes ) || false === strpos( $classes, 'aeriqora-' ) ) {
		return $content;
	}
	// When the studio introduction is hidden, keep a native page title.
	// Only the bundled front-page content opts in. Respect an existing h1.
	if ( 'core/post-content' === ( $block['blockName'] ?? '' )
		&& aeriqora_block_has_class( $block, 'aeriqora-front-content' )
		&& ! aeriqora_option( 'home_hero' ) && is_front_page() && ! is_home() ) {
		$tags = new WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag( 'h1' ) ) {
			$front_page = get_block_template( get_stylesheet() . '//front-page' );
			if ( $front_page && 'theme' === $front_page->source && ! is_child_theme() ) {
				return do_blocks( '<!-- wp:post-title {"level":1,"align":"wide"} /-->' ) . $content;
			}
		}
	}
	static $controls = array(
		'aeriqora-header-action'       => 'header_action',
		'aeriqora-header-search'       => 'header_search',
		'aeriqora-home-hero'           => 'home_hero',
		'aeriqora-home-services'       => 'home_services',
		'aeriqora-home-projects'       => 'home_projects',
		'aeriqora-home-process'        => 'home_process',
		'aeriqora-home-testimonial'    => 'home_testimonial',
		'aeriqora-home-journal'        => 'home_journal',
		'aeriqora-home-cta'            => 'home_cta',
		'aeriqora-single-featured'     => 'single_featured',
		'aeriqora-single-category'     => 'single_category',
		'aeriqora-single-author'       => 'single_author',
		'aeriqora-single-date'         => 'single_date',
		'aeriqora-single-tags'         => 'single_tags',
		'aeriqora-single-navigation'   => 'single_navigation',
		'aeriqora-single-comments'     => 'single_comments',
		'aeriqora-related'             => 'single_related',
		'aeriqora-author-box'          => 'single_author_box',
		'aeriqora-author-bio'          => 'single_author_bio',
		'aeriqora-archive-featured'    => 'archive_featured',
		'aeriqora-archive-date'        => 'archive_date',
		'aeriqora-archive-terms'       => 'archive_category',
		'aeriqora-archive-excerpt'     => 'archive_excerpt',
		'aeriqora-footer-branding'     => 'footer_branding',
		'aeriqora-footer-navigation'   => 'footer_navigation',
		'aeriqora-footer-contact'      => 'footer_contact',
		'aeriqora-footer-bottom'       => 'footer_bottom',
		'aeriqora-comment-avatar'      => 'comments_avatars',
		'aeriqora-comment-date'        => 'comments_dates',
	);
	foreach ( preg_split( '/\s+/', $classes ) as $class ) {
		if ( isset( $controls[ $class ] ) && ! aeriqora_option( $controls[ $class ] ) ) {
			return '';
		}
	}
	// Decorate an empty image slot only when the template still includes it.
	// A removed block, a disabled thumbnail or a text-only list stays empty.
	if ( 'core/post-featured-image' === ( $block['blockName'] ?? '' ) && '' === trim( $content ) ) {
		$archive = aeriqora_block_has_class( $block, 'aeriqora-archive-featured' ) && 'list' !== aeriqora_option( 'archive_layout' );
		if ( $archive || aeriqora_block_has_class( $block, 'aeriqora-journal-media' ) || aeriqora_block_has_class( $block, 'aeriqora-related-media' ) ) {
			return '<div class="aeriqora-cover-art" aria-hidden="true"></div>';
		}
	}
	return $content;
}
add_filter( 'render_block', 'aeriqora_option_block_visibility', 10, 2 );
