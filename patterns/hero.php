<?php
/**
 * Title: Air hero
 * Slug: aeriqora/hero
 * Categories: aeriqora-sections, featured
 * Viewport Width: 1440
 * Description: A studio introduction with a view of the sea through a cobalt arch.
 *
 * @package Aeriqora
 */

$aeriqora_projects_url = aeriqora_page_url( 'projects', '' );
$aeriqora_about_url    = aeriqora_page_url( 'about', '' );
?>
<!-- wp:group {"align":"wide","className":"aeriqora-hero aeriqora-home-hero is-style-section-airy","metadata":{"name":"<?php echo esc_attr__( 'Hero section', 'aeriqora' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide aeriqora-hero aeriqora-home-hero is-style-section-airy">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|70"}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"53%"} --><div class="wp-block-column is-vertically-aligned-center" style="flex-basis:53%">
			<!-- wp:paragraph {"className":"aeriqora-eyebrow"} --><p class="aeriqora-eyebrow"><?php echo esc_html__( 'Independent design studio', 'aeriqora' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|50"}}}} --><h1 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html__( 'Ideas need room. We make it.', 'aeriqora' ); ?></h1><!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"large","style":{"color":{"text":"var:preset|color|muted"}}} --><p class="has-text-color has-large-font-size" style="color:var(--wp--preset--color--muted)"><?php echo esc_html__( 'We design identities, packaging and websites for independent brands.', 'aeriqora' ); ?></p><!-- /wp:paragraph -->
			<?php if ( $aeriqora_projects_url || $aeriqora_about_url ) : ?><!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} --><div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
				<?php if ( $aeriqora_projects_url ) : ?><!-- wp:button {"className":"aeriqora-work-link"} --><div class="wp-block-button aeriqora-work-link"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $aeriqora_projects_url ); ?>"><?php echo esc_html__( 'Explore our work', 'aeriqora' ); ?></a></div><!-- /wp:button --><?php endif; ?>
				<?php if ( $aeriqora_about_url ) : ?><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $aeriqora_about_url ); ?>"><?php echo esc_html__( 'Meet the studio', 'aeriqora' ); ?></a></div><!-- /wp:button --><?php endif; ?>
			</div><!-- /wp:buttons --><?php endif; ?>
		</div><!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"47%"} --><div class="wp-block-column is-vertically-aligned-center" style="flex-basis:47%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"aeriqora-hero-visual"} --><figure class="wp-block-image size-full aeriqora-hero-visual"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/studio-hero.webp' ); ?>" alt="<?php echo esc_attr__( 'A cobalt arch framing the sea beside a sunlit staircase and a mirrored sphere', 'aeriqora' ); ?>"/></figure><!-- /wp:image -->
		</div><!-- /wp:column -->
	</div><!-- /wp:columns -->
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"top":{"color":"var:preset|color|line","width":"1px"}}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;padding-top:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph {"className":"aeriqora-meta"} --><p class="aeriqora-meta"><?php echo esc_html__( 'Strategy · Identity · Digital', 'aeriqora' ); ?></p><!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"aeriqora-meta"} --><p class="aeriqora-meta"><?php echo esc_html__( 'Work directly with the designers on your project.', 'aeriqora' ); ?></p><!-- /wp:paragraph -->
	</div><!-- /wp:group -->
</div><!-- /wp:group -->
