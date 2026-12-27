<?php
/**
 * Title: No results
 * Slug: aeriqora/no-results
 * Categories: aeriqora-sections
 * Viewport Width: 1200
 *
 * @package Aeriqora
 */

$aeriqora_journal_id  = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
$aeriqora_journal_url = $aeriqora_journal_id && 'publish' === get_post_status( $aeriqora_journal_id ) ? get_permalink( $aeriqora_journal_id ) : '';
?>
<!-- wp:group {"className":"aeriqora-empty","backgroundColor":"soft","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} --><div class="wp-block-group aeriqora-empty has-soft-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":2,"fontSize":"large"} --><h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'No posts found', 'aeriqora' ); ?></h2><!-- /wp:heading --><!-- wp:paragraph --><p><?php echo esc_html__( 'Try a different word or browse the journal.', 'aeriqora' ); ?></p><!-- /wp:paragraph --><?php if ( ! is_home() && ( $aeriqora_journal_url || ! is_front_page() ) ) : ?><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $aeriqora_journal_url ?: home_url( '/' ) ); ?>"><?php echo $aeriqora_journal_url ? esc_html__( 'Browse the journal', 'aeriqora' ) : esc_html__( 'Back to the homepage', 'aeriqora' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons --><?php endif; ?></div><!-- /wp:group -->
