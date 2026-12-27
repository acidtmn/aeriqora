<?php
/**
 * Reusable pattern fragments shared by several bundled patterns.
 *
 * @package Aeriqora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build the three project cards used on the homepage and on the projects page.
 *
 * Each card is an article with one heading link. The link is extended over the
 * whole card with CSS, so the image does not repeat the same destination for
 * keyboard and screen reader users. Every dynamic value is escaped here; the
 * returned string is block markup and is printed as-is by the patterns.
 *
 * @return string
 */
function aeriqora_project_cards_markup() {
	return aeriqora_project_grid_markup( 3 );
}

/**
 * A standalone grid follows the page title. The section already has an h2.
 *
 * @param int $level Heading level for each project.
 * @return string
 */
function aeriqora_project_grid_markup( $level ) {
	$level    = 2 === $level ? 2 : 3;
	$projects = array(
		'nord'  => array(
			'title' => __( 'Nord — a quieter kind of stay', 'aeriqora' ),
			'meta'  => __( 'Hospitality · Strategy, identity, website', 'aeriqora' ),
			'alt'   => __( 'A navy Nord guest book with a brass room key and a coastal photograph', 'aeriqora' ),
		),
		'forma' => array(
			'title' => __( 'Forma — everyday objects, reconsidered', 'aeriqora' ),
			'meta'  => __( 'Product · Identity, art direction, digital', 'aeriqora' ),
			'alt'   => __( 'A terracotta pitcher and dish with a peach box bearing the Forma wordmark', 'aeriqora' ),
		),
		'kile'  => array(
			'title' => __( 'Kile — local food, shared further', 'aeriqora' ),
			'meta'  => __( 'Community · Brand platform, website', 'aeriqora' ),
			'alt'   => __( 'A lime green Kile market bag with fresh mandarins', 'aeriqora' ),
		),
	);

	$markup = '';
	foreach ( $projects as $slug => $project ) {
		$link  = aeriqora_page_url( 'projects/' . $slug, '' );
		$image = get_template_directory_uri() . '/assets/images/project-' . $slug . '.webp';
		$title = '' === $link
			? esc_html( $project['title'] )
			: '<a href="' . esc_url( $link ) . '">' . esc_html( $project['title'] ) . '</a>';

		$markup .= '<!-- wp:group {"tagName":"article","className":"aeriqora-project","layout":{"type":"default"}} -->' . "\n";
		$markup .= '<article class="wp-block-group aeriqora-project">' . "\n";
		$markup .= "\t" . '<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"aeriqora-project__media"} -->' . "\n";
		$markup .= "\t" . '<figure class="wp-block-image size-full aeriqora-project__media"><img src="' . esc_url( $image ) . '" alt="' . esc_attr( $project['alt'] ) . '"/></figure>' . "\n";
		$markup .= "\t" . '<!-- /wp:image -->' . "\n";
		$markup .= "\t" . '<!-- wp:group {"className":"aeriqora-project__body","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->' . "\n";
		$markup .= "\t" . '<div class="wp-block-group aeriqora-project__body">' . "\n";
		$markup .= "\t\t" . '<!-- wp:heading {"level":' . $level . '} -->' . "\n";
		$markup .= "\t\t" . '<h' . $level . ' class="wp-block-heading">' . $title . '</h' . $level . '>' . "\n";
		$markup .= "\t\t" . '<!-- /wp:heading -->' . "\n";
		$markup .= "\t\t" . '<!-- wp:paragraph {"className":"aeriqora-meta"} -->' . "\n";
		$markup .= "\t\t" . '<p class="aeriqora-meta">' . esc_html( $project['meta'] ) . '</p>' . "\n";
		$markup .= "\t\t" . '<!-- /wp:paragraph -->' . "\n";
		$markup .= "\t" . '</div>' . "\n";
		$markup .= "\t" . '<!-- /wp:group -->' . "\n";
		$markup .= '</article>' . "\n";
		$markup .= '<!-- /wp:group -->' . "\n";
	}
	return $markup;
}
