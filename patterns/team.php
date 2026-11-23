<?php
/**
 * Title: Team
 * Slug: aeriqora/team
 * Categories: aeriqora-sections
 * Viewport Width: 1440
 * Description: A team section with names, roles and short biographies.
 *
 * @package Aeriqora
 */
?>
<!-- wp:group {"align":"wide","className":"is-style-section-airy","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide is-style-section-airy" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'The people behind the work.', 'aeriqora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-columns alignwide" style="gap:var(--wp--preset--spacing--50)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"aeriqora-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group aeriqora-card" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:heading {"level":2,"fontSize":"large"} -->
				<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Elena Morozova', 'aeriqora' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"aeriqora-meta"} -->
				<p class="aeriqora-meta"><?php echo esc_html__( 'Co-founder, strategy', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><?php echo esc_html__( 'Turns a scattered set of ambitions into a plan the whole team can act on.', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"aeriqora-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group aeriqora-card" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:heading {"level":2,"fontSize":"large"} -->
				<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Igor Danilov', 'aeriqora' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"aeriqora-meta"} -->
				<p class="aeriqora-meta"><?php echo esc_html__( 'Co-founder, design', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><?php echo esc_html__( 'Builds visual systems that stay recognisable across every format and channel.', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"aeriqora-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group aeriqora-card" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:heading {"level":2,"fontSize":"large"} -->
				<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Sofia Petrova', 'aeriqora' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"aeriqora-meta"} -->
				<p class="aeriqora-meta"><?php echo esc_html__( 'Digital products', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><?php echo esc_html__( 'Designs interfaces that answer real needs and stay easy to maintain.', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
