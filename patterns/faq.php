<?php
/**
 * Title: FAQ
 * Slug: aeriqora/faq
 * Categories: aeriqora-sections
 * Viewport Width: 1200
 * Description: A question and answer section built with the native Details block.
 *
 * @package Aeriqora
 */
?>
<!-- wp:group {"align":"wide","className":"is-style-section-airy","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide is-style-section-airy" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Questions, answered.', 'aeriqora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:details {"className":"aeriqora-faq"} -->
	<details class="wp-block-details aeriqora-faq"><summary><?php echo esc_html__( 'How does a project start?', 'aeriqora' ); ?></summary><!-- wp:paragraph --><p><?php echo esc_html__( 'With a short conversation about your goals, your timing and what is getting in the way. From that conversation we agree on a concrete first step.', 'aeriqora' ); ?></p><!-- /wp:paragraph --></details>
	<!-- /wp:details -->

	<!-- wp:details {"className":"aeriqora-faq"} -->
	<details class="wp-block-details aeriqora-faq"><summary><?php echo esc_html__( 'How long does a typical project take?', 'aeriqora' ); ?></summary><!-- wp:paragraph --><p><?php echo esc_html__( 'It depends on the scope. We agree on the stages and the time each one needs before the work starts, so the plan is clear from the beginning.', 'aeriqora' ); ?></p><!-- /wp:paragraph --></details>
	<!-- /wp:details -->

	<!-- wp:details {"className":"aeriqora-faq"} -->
	<details class="wp-block-details aeriqora-faq"><summary><?php echo esc_html__( 'Do you work with existing brands and websites?', 'aeriqora' ); ?></summary><!-- wp:paragraph --><p><?php echo esc_html__( 'Yes. We often start from what already works and refine the system, the message and the digital product around it.', 'aeriqora' ); ?></p><!-- /wp:paragraph --></details>
	<!-- /wp:details -->

	<!-- wp:details {"className":"aeriqora-faq"} -->
	<details class="wp-block-details aeriqora-faq"><summary><?php echo esc_html__( 'What happens after the launch?', 'aeriqora' ); ?></summary><!-- wp:paragraph --><p><?php echo esc_html__( 'You keep the system, the documentation and the ability to continue without us. If you want a partner for the next stage, we can arrange it.', 'aeriqora' ); ?></p><!-- /wp:paragraph --></details>
	<!-- /wp:details -->
</div>
<!-- /wp:group -->
