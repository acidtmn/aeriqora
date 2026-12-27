<?php
/**
 * Title: Page not found
 * Slug: aeriqora/not-found
 * Categories: aeriqora-sections
 * Viewport Width: 1200
 *
 * @package Aeriqora
 */
?>
<!-- wp:group {"align":"wide","className":"aeriqora-missing","layout":{"type":"default"}} --><div class="wp-block-group alignwide aeriqora-missing"><!-- wp:paragraph {"className":"aeriqora-eyebrow"} --><p class="aeriqora-eyebrow">404</p><!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display"} --><h1 class="wp-block-heading has-display-font-size"><?php echo esc_html__( 'Page not found', 'aeriqora' ); ?></h1><!-- /wp:heading --><!-- wp:paragraph {"fontSize":"large","textColor":"muted"} --><p class="has-muted-color has-text-color has-large-font-size"><?php echo esc_html__( 'The address may have changed. Search the site or go back to the homepage.', 'aeriqora' ); ?></p><!-- /wp:paragraph --><!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'aeriqora' ); ?>","showLabel":true,"buttonText":"<?php echo esc_attr__( 'Search', 'aeriqora' ); ?>"} /--><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Back to the homepage', 'aeriqora' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->
