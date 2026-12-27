<?php
/**
 * Title: Pricing
 * Slug: aeriqora/pricing
 * Categories: aeriqora-sections
 * Viewport Width: 1440
 * Description: Three pricing plans with native columns, text and buttons.
 *
 * @package Aeriqora
 */

$aeriqora_contact_url = aeriqora_page_url( 'contact', '' );
?>
<!-- wp:group {"align":"wide","className":"is-style-section-airy","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide is-style-section-airy" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Ways to work together.', 'aeriqora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"aeriqora-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group aeriqora-card" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Consulting', 'aeriqora' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"aeriqora-meta"} -->
				<p class="aeriqora-meta"><?php echo esc_html__( 'From €2,400', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><?php echo esc_html__( 'A focused review of what exists, a clear list of what to improve and the order in which to do it.', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<?php if ( $aeriqora_contact_url ) : ?><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $aeriqora_contact_url ); ?>"><?php echo esc_html__( 'Book a consultation', 'aeriqora' ); ?></a></div>
				<!-- /wp:button --></div><!-- /wp:buttons --><?php endif; ?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"aeriqora-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"backgroundColor":"soft","layout":{"type":"constrained"}} -->
			<div class="wp-block-group aeriqora-card has-soft-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:paragraph {"className":"aeriqora-eyebrow"} -->
				<p class="aeriqora-eyebrow"><?php echo esc_html__( 'Most chosen', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Full project', 'aeriqora' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"aeriqora-meta"} -->
				<p class="aeriqora-meta"><?php echo esc_html__( 'From €8,000', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><?php echo esc_html__( 'Strategy, identity and a digital product built as one system, from the first workshop to the launch.', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<?php if ( $aeriqora_contact_url ) : ?><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $aeriqora_contact_url ); ?>"><?php echo esc_html__( 'Start a project', 'aeriqora' ); ?></a></div>
				<!-- /wp:button --></div><!-- /wp:buttons --><?php endif; ?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"aeriqora-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group aeriqora-card" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Support', 'aeriqora' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"aeriqora-meta"} -->
				<p class="aeriqora-meta"><?php echo esc_html__( 'From €900 / month', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><?php echo esc_html__( 'A regular day of design and development work for teams that keep their system alive.', 'aeriqora' ); ?></p>
				<!-- /wp:paragraph -->
				<?php if ( $aeriqora_contact_url ) : ?><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $aeriqora_contact_url ); ?>"><?php echo esc_html__( 'Discuss a retainer', 'aeriqora' ); ?></a></div>
				<!-- /wp:button --></div><!-- /wp:buttons --><?php endif; ?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
