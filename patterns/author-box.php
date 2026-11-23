<?php
/**
 * Title: Author card
 * Slug: aeriqora/author-box
 * Categories: aeriqora-sections
 * Inserter: no
 *
 * @package Aeriqora
 */
?>
<!-- wp:group {"className":"aeriqora-author-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group aeriqora-author-box">
	<!-- wp:group {"className":"aeriqora-author-card","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
	<div class="wp-block-group aeriqora-author-card">
		<!-- wp:avatar {"size":88,"isLink":true,"className":"aeriqora-author-avatar"} /-->
		<!-- wp:group {"className":"aeriqora-author-body","layout":{"type":"default"}} -->
		<div class="wp-block-group aeriqora-author-body">
			<!-- wp:paragraph {"className":"aeriqora-eyebrow"} -->
			<p class="aeriqora-eyebrow"><?php echo esc_html__( 'About the author', 'aeriqora' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:post-author-name {"isLink":true,"className":"aeriqora-author-name"} /-->
			<!-- wp:post-author-biography {"className":"aeriqora-author-bio"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
