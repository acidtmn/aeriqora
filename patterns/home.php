<?php
/**
 * Title: Studio home
 * Slug: aeriqora/home
 * Categories: aeriqora-pages, featured
 * Viewport Width: 1440
 * Description: A complete studio homepage with an introduction, services, selected work, process and journal.
 *
 * @package Aeriqora
 */
?>
<!-- wp:pattern {"slug":"aeriqora/hero"} /-->
<!-- wp:pattern {"slug":"aeriqora/services"} /-->
<!-- wp:pattern {"slug":"aeriqora/projects"} /-->
<!-- wp:pattern {"slug":"aeriqora/process"} /-->
<!-- wp:pattern {"slug":"aeriqora/testimonial"} /-->
<!-- wp:pattern {"slug":"aeriqora/latest-posts"} /-->
<?php if ( aeriqora_page_url( 'contact', '' ) ) : ?>
<!-- wp:pattern {"slug":"aeriqora/call-to-action"} /-->
<?php endif; ?>
