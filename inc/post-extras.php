<?php
/**
 * Reading aids, related articles and navigation around a single post.
 *
 * Everything here stays inside the native block pipeline: the related list is
 * an ordinary Query Loop and previous/next links are core blocks.
 *
 * @package Aeriqora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Use the same taxonomy for the visibility check and the related post list.
 * Term lookups can return WP_Error instead of a list of IDs.
 */
function aeriqora_related_terms( $post_id ) {
	$categories = wp_get_post_categories( $post_id );
	if ( is_array( $categories ) && $categories ) {
		return array( 'category__in' => $categories );
	}
	$tags = wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) );
	return is_array( $tags ) && $tags ? array( 'tag__in' => $tags ) : array();
}

/**
 * Decide whether a related Query Loop should use the same category or tags.
 *
 * The bundled pattern requests the block by its marker class. Category wins
 * over tags; without either the loop keeps the latest posts, so a brand new
 * site still shows something useful. An editor-defined taxonomy filter is
 * respected and never overridden.
 *
 * @param array<string, mixed> $query Query arguments built from the block.
 * @param WP_Block             $block Block instance.
 * @param int                  $page  Current query page.
 * @return array<string, mixed>
 */
function aeriqora_related_query_vars( $query, $block, $page ) {
	unset( $page );
	if ( ! $block instanceof WP_Block ) {
		return $query;
	}
	// The filter receives the Post Template block, not the Query block, so both
	// marker classes are accepted: the template carries the query, while the
	// Query block only provides the context.
	$parsed = $block->parsed_block;
	if ( ! aeriqora_block_has_class( $parsed, 'aeriqora-related-posts' ) && ! aeriqora_block_has_class( $parsed, 'aeriqora-related-query' ) ) {
		return $query;
	}
	$post_id = (int) get_the_ID();
	if ( ! $post_id ) {
		return $query;
	}
	$query['post__not_in']       = array_merge( (array) ( $query['post__not_in'] ?? array() ), array( $post_id ) );
	$query['ignore_sticky_posts'] = true;
	if ( empty( $query['tax_query'] ) && empty( $query['category__in'] ) && empty( $query['tag__in'] ) ) {
		$query = array_merge( $query, aeriqora_related_terms( $post_id ) );
	}
	$count = aeriqora_explicit_choice( 'single_related_count', array( '3', '6' ) );
	if ( null !== $count ) {
		$query['posts_per_page'] = (int) $count;
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'aeriqora_related_query_vars', 10, 3 );

/**
 * Check whether the current article has any related candidate at all.
 *
 * The Query Loop itself cannot tell a wrapping group that it rendered nothing,
 * and an empty "Related" heading looks broken. One cached, index-friendly
 * probe per article keeps the section honest.
 *
 * @param int $post_id Current post ID.
 * @return bool
 */
function aeriqora_related_has_posts( $post_id ) {
	static $cache = array();
	$post_id      = (int) $post_id;
	$key          = get_current_blog_id() . ':' . $post_id;
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'fields'              => 'ids',
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
		'post__not_in'        => array( $post_id ),
	);
	$cache[ $key ] = (bool) get_posts( $args + aeriqora_related_terms( $post_id ) );
	return $cache[ $key ];
}

/**
 * Hide the related section when there is nothing to show.
 *
 * Returning an empty parsed block removes the whole group, including its
 * heading. Editor previews are left untouched.
 *
 * @param array<string, mixed> $block Parsed block.
 * @return array<string, mixed>
 */
function aeriqora_related_visibility( $block ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return $block;
	}
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) || ! aeriqora_block_has_class( $block, 'aeriqora-related' ) ) {
		return $block;
	}
	if ( ! is_singular( 'post' ) || ! aeriqora_option( 'single_related' ) ) {
		return $block;
	}
	$post_id = (int) get_the_ID();
	if ( $post_id && aeriqora_related_has_posts( $post_id ) ) {
		return $block;
	}
	return array(
		'blockName'    => null,
		'attrs'        => array(),
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	);
}
add_filter( 'render_block_data', 'aeriqora_related_visibility' );

/**
 * Apply the optional custom heading to the related section.
 *
 * The heading is a normal editable block. A saved Customizer value wins only
 * after the site owner enters it, so editing the template keeps working. Only
 * plain-text headings are rewritten; a heading with inline formatting is left
 * untouched instead of losing its markup.
 *
 * @param array<string, mixed> $block Parsed block.
 * @return array<string, mixed>
 */
function aeriqora_related_title_attributes( $block ) {
	if ( 'core/heading' !== ( $block['blockName'] ?? '' ) || ! aeriqora_block_has_class( $block, 'aeriqora-related-title' ) ) {
		return $block;
	}
	$title = get_theme_mod( 'aeriqora_single_related_title', '' );
	$title = is_string( $title ) ? trim( $title ) : '';
	if ( '' === $title || empty( $block['innerContent'][0] ) || ! is_string( $block['innerContent'][0] ) ) {
		return $block;
	}
	$block['innerContent'][0] = preg_replace_callback(
		'#(<h[1-6]\b[^>]*>)(.*?)(</h[1-6]>)#s',
		static function ( $matches ) use ( $title ) {
			if ( wp_strip_all_tags( $matches[2] ) !== $matches[2] ) {
				return $matches[0];
			}
			return $matches[1] . esc_html( $title ) . $matches[3];
		},
		$block['innerContent'][0],
		1
	);
	return $block;
}
add_filter( 'render_block_data', 'aeriqora_related_title_attributes' );

/**
 * Turn the author biography on or off without touching the block markup.
 *
 * @param array<string, mixed> $block Parsed block.
 * @return array<string, mixed>
 */
function aeriqora_author_card_attributes( $block ) {
	if ( 'core/post-author' !== ( $block['blockName'] ?? '' ) || ! aeriqora_block_has_class( $block, 'aeriqora-author-card' ) ) {
		return $block;
	}
	$block['attrs']['showBio'] = (bool) aeriqora_option( 'single_author_bio' );
	return $block;
}
add_filter( 'render_block_data', 'aeriqora_author_card_attributes' );

/**
 * Render numbered archive pagination in place of the arrow-only variant.
 *
 * `render_block_core/query-pagination` receives the already wrapped <nav>. The
 * replacement keeps the core class for styling, adds list semantics and uses
 * paginate_links so the current archive context, including search, is kept.
 *
 * @param string               $content Rendered pagination HTML.
 * @param array<string, mixed> $block   Parsed block.
 * @return string
 */
function aeriqora_numbered_pagination( $content, $block ) {
	if ( 'numbers' !== aeriqora_option( 'archive_pagination' ) || ! aeriqora_block_has_class( $block, 'aeriqora-archive-pagination' ) ) {
		return $content;
	}
	if ( ! ( is_home() || is_archive() || is_search() ) ) {
		return $content;
	}
	$links = paginate_links(
		array(
			'type'      => 'array',
			'mid_size'  => 1,
			'current'   => max( 1, (int) get_query_var( 'paged' ) ),
			'prev_text' => '<span aria-hidden="true">&#8249;</span><span class="screen-reader-text">' . esc_html__( 'Previous page', 'aeriqora' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next page', 'aeriqora' ) . '</span><span aria-hidden="true">&#8250;</span>',
		)
	);
	if ( empty( $links ) ) {
		return '';
	}
	$items = '';
	foreach ( $links as $link ) {
		$items .= '<li class="aeriqora-pagination__item">' . $link . '</li>';
	}
	return sprintf(
		'<nav class="wp-block-query-pagination aeriqora-pagination" aria-label="%1$s"><ul class="aeriqora-pagination__list">%2$s</ul></nav>',
		esc_attr__( 'Pagination', 'aeriqora' ),
		$items
	);
}
add_filter( 'render_block_core/query-pagination', 'aeriqora_numbered_pagination', 10, 2 );

/**
 * Load the small progressive-enhancement script on articles only.
 */
function aeriqora_reading_scripts() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	if ( ! aeriqora_option( 'single_reading_progress' ) || post_password_required() ) {
		return;
	}
	wp_enqueue_script(
		'aeriqora-reading-progress',
		get_template_directory_uri() . '/assets/js/reading-progress.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'aeriqora_reading_scripts', 30 );

/**
 * Append the estimated reading time after a marked post date.
 *
 * The date block stays fully editable in the editor; the reading time is a
 * presentation enhancement calculated from the article text.
 *
 * @param string               $content Rendered date HTML.
 * @param array<string, mixed> $block   Parsed block.
 * @return string
 */
function aeriqora_append_reading_time( $content, $block ) {
	if ( '' === trim( $content ) || ! aeriqora_block_has_class( $block, 'aeriqora-has-reading-time' ) || ! is_singular( 'post' ) || ! aeriqora_option( 'single_reading_time' ) ) {
		return $content;
	}
	$post = get_post();
	if ( ! $post instanceof WP_Post || post_password_required( $post ) ) {
		return $content;
	}
	$text = strip_shortcodes( (string) $post->post_content );
	$text = preg_replace( '#<!--.*?-->#s', ' ', (string) $text );
	$text = wp_strip_all_tags( (string) $text );
	$words = preg_match_all( "/[\\p{L}\\p{N}]+(?:['\x{2019}][\\p{L}]+)*/u", (string) $text );
	$minutes = max( 1, (int) ceil( (int) $words / 180 ) );
	if ( 1 === $minutes ) {
		$label = __( '1 min read', 'aeriqora' );
	} else {
		$label = sprintf(
			/* translators: %s: number of minutes. */
			__( '%s min read', 'aeriqora' ),
			number_format_i18n( $minutes )
		);
	}
	return $content . sprintf( '<span class="aeriqora-meta aeriqora-reading-time">%s</span>', esc_html( $label ) );
}
add_filter( 'render_block_core/post-date', 'aeriqora_append_reading_time', 10, 2 );

/**
 * Append the approved comment count to the post date when enabled.
 *
 * @param string               $content Rendered date HTML.
 * @param array<string, mixed> $block   Parsed block.
 * @return string
 */
function aeriqora_append_comment_count( $content, $block ) {
	// Keep explicitly enabled counts on custom date blocks, but leave unrelated
	// dates alone by default. Never revive a date hidden by render_block.
	if ( '' === trim( $content ) || ! aeriqora_option( 'comment_count' ) ) {
		return $content;
	}
	if ( ! aeriqora_block_has_class( $block, 'aeriqora-has-comment-count' )
		&& ! aeriqora_block_has_class( $block, 'aeriqora-archive-date' )
		&& ! aeriqora_block_has_class( $block, 'aeriqora-single-date' )
		&& ! get_theme_mod( 'aeriqora_comment_count', false ) ) {
		return $content;
	}
	$count = (int) get_comments_number();
	if ( $count < 1 || post_password_required() ) {
		return $content;
	}
	$text = esc_html( get_comments_number_text() );
	$link = aeriqora_option( 'single_comments' ) ? esc_url( get_comments_link() ) : '';
	if ( '' === $link ) {
		$tag = '<span class="aeriqora-meta aeriqora-comment-count">' . $text . '</span>';
	} else {
		$label = sprintf(
			/* translators: %s: number of comments. */
			__( 'Comments: %s', 'aeriqora' ),
			number_format_i18n( $count )
		);
		$tag = sprintf(
			'<a class="aeriqora-meta aeriqora-comment-count" href="%s" aria-label="%s">%s</a>',
			$link,
			esc_attr( $label ),
			$text
		);
	}
	if ( 1 === preg_match( '#</div>\s*$#', (string) $content ) ) {
		return substr( $content, 0, strrpos( $content, '</div>' ) ) . $tag . '</div>';
	}
	return $content . $tag;
}
add_filter( 'render_block_core/post-date', 'aeriqora_append_comment_count', 11, 2 );
