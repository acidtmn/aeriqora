<?php
/**
 * Title: Calm call to action
 * Slug: aeriqora/call-to-action
 * Categories: aeriqora-sections, call-to-action
 * Viewport Width: 1440
 * Description: A useful invitation to start a conversation, not a sales countdown.
 *
 * @package Aeriqora
 */

$aeriqora_contact_url = aeriqora_page_url( 'contact', '' );
?>
<!-- wp:group {"align":"wide","backgroundColor":"accent-soft","className":"aeriqora-home-cta","metadata":{"name":"<?php echo esc_attr__( 'Call to action section', 'aeriqora' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","right":"var:preset|spacing|60","bottom":"var:preset|spacing|70","left":"var:preset|spacing|60"}},"border":{"radius":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide aeriqora-home-cta has-accent-soft-background-color has-background" style="border-radius:24px;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|60"}}} --><div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"62%"} --><div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%"><!-- wp:paragraph {"className":"aeriqora-eyebrow"} --><p class="aeriqora-eyebrow"><?php echo esc_html__( 'Have something in mind?', 'aeriqora' ); ?></p><!-- /wp:paragraph --><!-- wp:heading {"fontSize":"x-large"} --><h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Let’s give it some space.', 'aeriqora' ); ?></h2><!-- /wp:heading --></div><!-- /wp:column -->
	<!-- wp:column {"verticalAlignment":"center"} --><div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"textColor":"muted"} --><p class="has-muted-color has-text-color"><?php echo esc_html__( 'Tell us where you are and where you’d like to go. We’ll reply with useful questions, not a generic pitch.', 'aeriqora' ); ?></p><!-- /wp:paragraph --><?php if ( $aeriqora_contact_url ) : ?><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $aeriqora_contact_url ); ?>"><?php echo esc_html__( 'Start a conversation', 'aeriqora' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons --><?php endif; ?></div><!-- /wp:column --></div><!-- /wp:columns -->
</div><!-- /wp:group -->
