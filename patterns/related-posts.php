<?php
/**
 * Title: Related posts
 * Slug: aeriqora/related-posts
 * Categories: aeriqora-sections
 * Inserter: no
 *
 * @package Aeriqora
 */
?>
<!-- wp:group {"className":"aeriqora-related","layout":{"type":"constrained"}} -->
<div class="wp-block-group aeriqora-related">
	<!-- wp:heading {"className":"aeriqora-related-title","level":2} -->
	<h2 class="wp-block-heading aeriqora-related-title"><?php echo esc_html__( 'Related notes', 'aeriqora' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"aeriqora-related-query","layout":{"type":"constrained"}} -->
	<div class="wp-block-query aeriqora-related-query">
		<!-- wp:post-template {"className":"aeriqora-related-posts","layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:post-featured-image {"aspectRatio":"3/2","className":"aeriqora-related-media"} /-->
			<!-- wp:post-title {"isLink":true,"level":3,"className":"aeriqora-related-heading"} /-->
		<!-- /wp:post-template -->
		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"className":"aeriqora-meta"} -->
			<p class="aeriqora-meta"><?php echo esc_html__( 'No related articles yet.', 'aeriqora' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
