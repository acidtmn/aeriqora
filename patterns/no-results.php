<?php
/**
 * Title: No results
 * Slug: aeriqora/no-results
 * Categories: aeriqora-sections
 * Viewport Width: 1200
 *
 * @package Aeriqora
 */

$aeriqora_journal_id  = (int) get_option( 'page_for_posts' );
$aeriqora_journal_url = $aeriqora_journal_id ? get_permalink( $aeriqora_journal_id ) : home_url( '/' );
?>
<!-- wp:group {"backgroundColor":"soft","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}},"border":{"radius":"16px"}},"layout":{"type":"constrained"}} --><div class="wp-block-group has-soft-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":2,"fontSize":"large"} --><h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Nothing here just yet.', 'aeriqora' ); ?></h2><!-- /wp:heading --><!-- wp:paragraph --><p><?php echo esc_html__( 'Try a different search or explore the latest entries in the journal.', 'aeriqora' ); ?></p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $aeriqora_journal_url ); ?>"><?php echo esc_html__( 'Browse the journal', 'aeriqora' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->
