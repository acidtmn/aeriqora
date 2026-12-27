<?php
/**
 * Register the theme's section styles in the block editor.
 *
 * @package Aeriqora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep the style names used by existing pages and patterns.
 */
function aeriqora_register_block_styles() {
	$sections = array( 'core/group', 'core/columns' );
	$surfaces = array( 'core/group', 'core/columns', 'core/cover' );
	$sides    = array( 'top', 'right', 'bottom', 'left' );

	register_block_style(
		$sections,
		array(
			'name'       => 'section-airy',
			'label'      => _x( 'Airy section', 'Style variation name', 'aeriqora' ),
			'style_data' => array(
				'spacing' => array(
					'padding' => array(
						'top'    => 'var:preset|spacing|70',
						'right'  => '0',
						'bottom' => 'var:preset|spacing|70',
						'left'   => '0',
					),
				),
			),
		)
	);

	register_block_style(
		$sections,
		array(
			'name'       => 'section-compact',
			'label'      => _x( 'Compact section', 'Style variation name', 'aeriqora' ),
			'style_data' => array(
				'spacing' => array( 'padding' => array_fill_keys( $sides, 'var:preset|spacing|40' ) ),
			),
		)
	);

	register_block_style(
		$surfaces,
		array(
			'name'       => 'section-card',
			'label'      => _x( 'Surface card', 'Style variation name', 'aeriqora' ),
			'style_data' => array(
				'color'    => array(
					'background' => 'var:preset|color|surface',
					'text'       => 'var:preset|color|ink',
				),
				'border'   => array(
					'color'  => 'var:preset|color|line',
					'radius' => 'var(--wp--custom--corner--panel)',
					'style'  => 'solid',
					'width'  => '1px',
				),
				'shadow'   => 'var:preset|shadow|lift',
				'spacing'  => array( 'padding' => array_fill_keys( $sides, 'var:preset|spacing|50' ) ),
				'elements' => array( 'heading' => array( 'color' => array( 'text' => 'var:preset|color|ink' ) ) ),
			),
		)
	);

	$night      = 'var:preset|color|night';
	$night_text = 'var:preset|color|night-text';
	$accent     = 'var:preset|color|accent-soft';
	register_block_style(
		$surfaces,
		array(
			'name'       => 'section-contrast',
			'label'      => _x( 'Contrast section', 'Style variation name', 'aeriqora' ),
			'style_data' => array(
				'color'    => array( 'background' => $night, 'text' => $night_text ),
				'border'   => array( 'radius' => 'var(--wp--custom--corner--panel)' ),
				'spacing'  => array( 'padding' => array_fill_keys( $sides, 'var:preset|spacing|60' ) ),
				'elements' => array(
					'heading' => array( 'color' => array( 'text' => $night_text ) ),
					'link'    => array(
						'color'  => array( 'text' => $night_text ),
						':hover' => array( 'color' => array( 'text' => $accent ) ),
					),
					'caption' => array( 'color' => array( 'text' => $night_text ) ),
				),
				'blocks'   => array(
					'core/paragraph' => array( 'color' => array( 'text' => $night_text ) ),
					'core/button'    => array(
						'color'  => array( 'background' => $night_text, 'text' => $night ),
						':hover' => array( 'color' => array( 'background' => $accent, 'text' => $night ) ),
					),
				),
			),
		)
	);
}
add_action( 'init', 'aeriqora_register_block_styles' );
