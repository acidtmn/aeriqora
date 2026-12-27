<?php
/**
 * Title: Project cards
 * Slug: aeriqora/projects-grid
 * Categories: aeriqora-sections
 * Viewport Width: 1440
 * Description: Three linked project cards that reflow in an adaptive grid. Place it under any introduction.
 *
 * @package Aeriqora
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group alignwide">
	<?php echo aeriqora_project_grid_markup( 2 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
</div>
<!-- /wp:group -->
