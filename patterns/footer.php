<?php
/**
 * Title: Air footer
 * Slug: aeriqora/footer
 * Categories: aeriqora-sections
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Aeriqora
 */

$aeriqora_contact_url = aeriqora_page_url( 'contact', '' );
$aeriqora_privacy_url = get_privacy_policy_url();
if ( ! $aeriqora_privacy_url ) {
	$aeriqora_privacy_url = aeriqora_page_url( 'privacy', '' );
}
?>
<!-- wp:group {"className":"aeriqora-footer","layout":{"type":"constrained"}} -->
<div class="wp-block-group aeriqora-footer"><!-- wp:group {"className":"aeriqora-footer-inner","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group aeriqora-footer-inner" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:columns {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}}} --><div class="wp-block-columns">
<!-- wp:column {"width":"50%","className":"aeriqora-footer-branding"} --><div class="wp-block-column aeriqora-footer-branding" style="flex-basis:50%"><!-- wp:site-title {"level":0} /--><!-- wp:paragraph {"className":"aeriqora-meta","style":{"spacing":{"margin":{"top":"1rem"}}}} --><p class="aeriqora-meta" style="margin-top:1rem"><?php echo esc_html__( 'Ideas need room. We make it.', 'aeriqora' ); ?></p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column {"className":"aeriqora-footer-navigation"} --><div class="wp-block-column aeriqora-footer-navigation"><!-- wp:heading {"level":3,"fontSize":"small"} --><h3 class="wp-block-heading has-small-font-size"><?php echo esc_html__( 'Explore', 'aeriqora' ); ?></h3><!-- /wp:heading --><!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.65rem"}}} /--></div><!-- /wp:column -->
<!-- wp:column {"className":"aeriqora-footer-contact"} --><div class="wp-block-column aeriqora-footer-contact"><!-- wp:heading {"level":3,"fontSize":"small"} --><h3 class="wp-block-heading has-small-font-size"><?php echo esc_html__( 'Get in touch', 'aeriqora' ); ?></h3><!-- /wp:heading --><!-- wp:paragraph --><p><?php if ( '' !== $aeriqora_contact_url ) : ?><a href="<?php echo esc_url( $aeriqora_contact_url ); ?>"><?php echo esc_html__( 'Write to us', 'aeriqora' ); ?></a><br><?php endif; ?><?php echo esc_html__( 'Yekaterinburg · Working worldwide', 'aeriqora' ); ?></p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div><!-- /wp:columns -->
<!-- wp:separator --><hr class="wp-block-separator has-alpha-channel-opacity"/><!-- /wp:separator -->
<!-- wp:group {"className":"aeriqora-footer-bottom","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} --><div class="wp-block-group aeriqora-footer-bottom"><!-- wp:paragraph {"className":"aeriqora-meta"} --><p class="aeriqora-meta">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html__( 'Your studio. Built with WordPress.', 'aeriqora' ); ?></p><!-- /wp:paragraph --><?php if ( $aeriqora_privacy_url ) : ?><!-- wp:paragraph {"className":"aeriqora-meta"} --><p class="aeriqora-meta"><a href="<?php echo esc_url( $aeriqora_privacy_url ); ?>"><?php echo esc_html__( 'Privacy', 'aeriqora' ); ?></a></p><!-- /wp:paragraph --><?php endif; ?></div><!-- /wp:group -->
</div><!-- /wp:group --></div>
<!-- /wp:group -->
