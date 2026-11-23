<?php
/**
 * Title: Comments and discussion
 * Slug: aeriqora/comments
 * Categories: aeriqora-sections
 * Inserter: no
 *
 * @package Aeriqora
 */
?>
<!-- wp:comments {"className":"aeriqora-single-comments"} -->
<div class="wp-block-comments aeriqora-single-comments">
	<!-- wp:comments-title {"showPostTitle":false} /-->
	<!-- wp:comment-template -->
	<!-- wp:group {"className":"aeriqora-comment","layout":{"type":"default"}} -->
	<div class="wp-block-group aeriqora-comment">
		<!-- wp:group {"className":"aeriqora-comment-header","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group aeriqora-comment-header">
			<!-- wp:group {"className":"aeriqora-comment-byline","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group aeriqora-comment-byline">
				<!-- wp:avatar {"size":44,"className":"aeriqora-comment-avatar"} /-->
				<!-- wp:group {"className":"aeriqora-comment-author","style":{"spacing":{"blockGap":"0.2rem"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group aeriqora-comment-author">
					<!-- wp:comment-author-name /-->
					<!-- wp:comment-date {"className":"aeriqora-comment-date"} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- wp:comment-content /-->
		<!-- wp:group {"className":"aeriqora-comment-footer","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group aeriqora-comment-footer">
			<!-- wp:comment-reply-link /-->
			<!-- wp:comment-edit-link /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- /wp:comment-template -->
	<!-- wp:comments-pagination -->
	<!-- wp:comments-pagination-previous /-->
	<!-- wp:comments-pagination-numbers /-->
	<!-- wp:comments-pagination-next /-->
	<!-- /wp:comments-pagination -->
	<!-- wp:post-comments-form /-->
</div>
<!-- /wp:comments -->
