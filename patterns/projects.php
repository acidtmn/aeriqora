<?php
/**
 * Title: Selected projects
 * Slug: aeriqora/projects
 * Categories: aeriqora-sections
 * Viewport Width: 1440
 * Description: Three project cards with original artwork and concise outcomes, introduced by a section heading.
 *
 * @package Aeriqora
 */

$aeriqora_projects_url = aeriqora_page_url( 'projects', '' );
?>
<!-- wp:group {"align":"full","backgroundColor":"soft","className":"aeriqora-home-projects is-style-section-airy","metadata":{"name":"<?php echo esc_attr__( 'Projects section', 'aeriqora' ); ?>"},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull aeriqora-home-projects is-style-section-airy has-soft-background-color has-background">
	<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
	<div class="wp-block-group alignwide" style="padding-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"fontSize":"x-large"} --><h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'A few things we’ve shaped.', 'aeriqora' ); ?></h2><!-- /wp:heading -->
		<?php if ( $aeriqora_projects_url ) : ?><!-- wp:paragraph {"className":"aeriqora-arrow-link"} --><p class="aeriqora-arrow-link"><a href="<?php echo esc_url( $aeriqora_projects_url ); ?>"><?php echo esc_html__( 'View all projects', 'aeriqora' ); ?></a></p><!-- /wp:paragraph --><?php endif; ?>
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
	<div class="wp-block-group alignwide">
		<?php echo aeriqora_project_cards_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
