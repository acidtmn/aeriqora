<?php
/**
 * Title: Latest journal entries
 * Slug: aeriqora/latest-posts
 * Categories: aeriqora-sections
 * Viewport Width: 1440
 * Description: A three-column query of recent posts with images and excerpts.
 *
 * @package Aeriqora
 */

$aeriqora_journal_id  = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
$aeriqora_journal_url = $aeriqora_journal_id && 'publish' === get_post_status( $aeriqora_journal_id )
	? get_permalink( $aeriqora_journal_id )
	: aeriqora_page_url( 'journal', '' );
?>
<!-- wp:group {"align":"wide","className":"aeriqora-home-journal is-style-section-airy","metadata":{"name":"<?php echo esc_attr__( 'Journal section', 'aeriqora' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide aeriqora-home-journal is-style-section-airy">
	<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"},"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"}}}} --><div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"fontSize":"x-large"} --><h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Notes from the studio.', 'aeriqora' ); ?></h2><!-- /wp:heading --><?php if ( $aeriqora_journal_url ) : ?><!-- wp:paragraph {"className":"aeriqora-arrow-link"} --><p class="aeriqora-arrow-link"><a href="<?php echo esc_url( $aeriqora_journal_url ); ?>"><?php echo esc_html__( 'Visit the journal', 'aeriqora' ); ?></a></p><!-- /wp:paragraph --><?php endif; ?></div><!-- /wp:group -->
	<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"aeriqora-home-journal-query"} --><div class="wp-block-query aeriqora-home-journal-query"><!-- wp:post-template {"className":"aeriqora-post","layout":{"type":"grid","columnCount":3}} --><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"aeriqora-journal-media"} /--><!-- wp:post-date {"className":"aeriqora-has-comment-count"} /--><!-- wp:post-title {"isLink":true,"level":3} /--><!-- wp:post-excerpt {"moreText":"<?php echo esc_html__( 'Read article', 'aeriqora' ); ?>","excerptLength":18} /--><!-- /wp:post-template --><!-- wp:query-no-results --><!-- wp:pattern {"slug":"aeriqora/no-results"} /--><!-- /wp:query-no-results --></div><!-- /wp:query -->
</div><!-- /wp:group -->
