<?php
/**
 * Title: Search introduction
 * Slug: aeriqora/search-header
 * Categories: aeriqora-sections
 * Viewport Width: 1200
 *
 * @package Aeriqora
 */
?>
<!-- wp:group {"align":"wide","className":"aeriqora-results-header","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} --><div class="wp-block-group alignwide aeriqora-results-header" style="padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:query-title {"type":"search","level":1,"align":"wide","fontSize":"x-large"} /--><!-- wp:search {"align":"wide","label":"<?php echo esc_attr__( 'Search', 'aeriqora' ); ?>","showLabel":true,"placeholder":"<?php echo esc_attr__( 'Search all pages and posts…', 'aeriqora' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'aeriqora' ); ?>"} /--></div><!-- /wp:group -->
