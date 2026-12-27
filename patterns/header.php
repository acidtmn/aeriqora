<?php
/**
 * Title: Air header
 * Slug: aeriqora/header
 * Categories: aeriqora-sections
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package Aeriqora
 */

$aeriqora_search_label = __( 'Search', 'aeriqora' );

$aeriqora_contact_url = aeriqora_page_url( 'contact', '' );
?>
<!-- wp:group {"className":"aeriqora-site-header","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"},"style":{"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem"},"blockGap":"2rem"}}} -->
<div class="wp-block-group aeriqora-site-header" style="padding-top:1.25rem;padding-bottom:1.25rem">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.7rem"}}} --><div class="wp-block-group"><!-- wp:site-logo {"width":30,"shouldSyncIcon":false} /--><!-- wp:site-title {"level":0} /--></div><!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} --><div class="wp-block-group"><!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"}} /--><!-- wp:group {"className":"aeriqora-header-search","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group aeriqora-header-search"><!-- wp:details {"className":"aeriqora-search"} --><details class="wp-block-details aeriqora-search"><summary><span class="screen-reader-text"><?php echo esc_html( $aeriqora_search_label ); ?></span></summary><!-- wp:search {"label":"<?php echo esc_attr( $aeriqora_search_label ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the site…', 'aeriqora' ); ?>","buttonText":"<?php echo esc_attr( $aeriqora_search_label ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /--></details><!-- /wp:details --></div><!-- /wp:group --><?php if ( $aeriqora_contact_url ) : ?><!-- wp:buttons {"className":"aeriqora-header-action"} --><div class="wp-block-buttons aeriqora-header-action"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $aeriqora_contact_url ); ?>"><?php echo esc_html__( 'Let’s talk', 'aeriqora' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons --><?php endif; ?></div><!-- /wp:group -->
</div>
<!-- /wp:group -->
