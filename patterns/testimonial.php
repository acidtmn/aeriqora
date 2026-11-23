<?php
/**
 * Title: Considered testimonial
 * Slug: aeriqora/testimonial
 * Categories: aeriqora-sections
 * Viewport Width: 1440
 * Description: A prominent customer quote with restrained attribution.
 *
 * @package Aeriqora
 */
?>
<!-- wp:group {"align":"wide","className":"aeriqora-home-testimonial is-style-section-contrast","metadata":{"name":"<?php echo esc_attr__( 'Testimonial section', 'aeriqora' ); ?>"},"layout":{"type":"constrained","contentSize":"1040px"}} -->
<div class="wp-block-group alignwide aeriqora-home-testimonial is-style-section-contrast">
	<!-- wp:paragraph {"className":"aeriqora-eyebrow","textColor":"night-text"} --><p class="aeriqora-eyebrow has-night-text-color has-text-color"><?php echo esc_html__( 'A shared perspective', 'aeriqora' ); ?></p><!-- /wp:paragraph -->
	<!-- wp:quote {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} --><blockquote class="wp-block-quote" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":2,"textColor":"night-text","fontSize":"x-large"} --><h2 class="wp-block-heading has-night-text-color has-text-color has-x-large-font-size"><?php echo esc_html__( '“They gave us more than a new identity. They gave our team a clearer way to talk about what matters.”', 'aeriqora' ); ?></h2><!-- /wp:heading --><cite><?php echo esc_html__( 'Elena Morozova — Co-founder, Kile', 'aeriqora' ); ?></cite></blockquote><!-- /wp:quote -->
</div><!-- /wp:group -->
