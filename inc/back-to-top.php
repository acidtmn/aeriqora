<?php
/**
 * Accessible back-to-top control, configured with the native Customizer API.
 *
 * @package Aeriqora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the defaults in one place for rendering and the Customizer.
 *
 * @return array<string, mixed>
 */
function aeriqora_back_top_defaults() {
	return array(
		'enabled'   => true,
		'style'     => 'filled',
		'shape'     => 'circle',
		'size'      => 'medium',
		'position'  => 'right',
		'threshold' => 600,
		'label'     => __( 'Back to top', 'aeriqora' ),
	);
}

/**
 * Sanitize a setting against an explicit allowlist.
 *
 * @param mixed  $value   Submitted value.
 * @param array  $allowed Allowed string values.
 * @param string $default Fallback value.
 * @return string
 */
function aeriqora_sanitize_choice( $value, $allowed, $default ) {
	$value   = sanitize_key( $value );
	$allowed = array_map( 'strval', $allowed );
	return in_array( $value, $allowed, true ) ? $value : $default;
}

/**
 * Sanitize a checkbox without treating the string "false" as enabled.
 *
 * @param mixed $value Submitted value.
 * @return bool
 */
function aeriqora_sanitize_checkbox( $value ) {
	return true === $value || 1 === $value || '1' === $value;
}

/**
 * Keep the appearance threshold in a useful, bounded range.
 *
 * @param mixed $value Submitted value.
 * @return int
 */
function aeriqora_sanitize_back_top_threshold( $value ) {
	return min( 10000, max( 0, (int) $value ) );
}

/**
 * Store a short, plain-text accessible name.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function aeriqora_sanitize_back_top_label( $value ) {
	return wp_html_excerpt( sanitize_text_field( $value ), 80, '' );
}

/**
 * Whether dependent controls should be shown in the Customizer.
 *
 * @return bool
 */
function aeriqora_back_top_is_enabled() {
	return (bool) get_theme_mod( 'aeriqora_back_top_enabled', true );
}

/**
 * Use WordPress settings, controls and preview instead of a proprietary panel.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @return void
 */
function aeriqora_back_top_customize( $wp_customize ) {
	$defaults = aeriqora_back_top_defaults();
	$wp_customize->add_section(
		'aeriqora_back_to_top',
		array(
			'title'       => __( 'Aeriqora: Back to top', 'aeriqora' ),
			'description' => __( 'The circular indicator fills as visitors scroll. Colors follow your Global Styles. The button is keyboard accessible and respects reduced-motion preferences.', 'aeriqora' ),
			'priority'    => 160,
		)
	);

	$wp_customize->add_setting(
		'aeriqora_back_top_enabled',
		array(
			'default'           => $defaults['enabled'],
			'sanitize_callback' => 'aeriqora_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'aeriqora_back_top_enabled',
		array(
			'section' => 'aeriqora_back_to_top',
			'label'   => __( 'Enable back-to-top button', 'aeriqora' ),
			'type'    => 'checkbox',
		)
	);

	$controls = array(
		'style'    => array(
			'label'   => __( 'Button style', 'aeriqora' ),
			'choices' => array(
				'filled'  => __( 'Filled', 'aeriqora' ),
				'outline' => __( 'Outline', 'aeriqora' ),
				'minimal' => __( 'Minimal', 'aeriqora' ),
			),
		),
		'shape'    => array(
			'label'   => __( 'Button shape', 'aeriqora' ),
			'choices' => array(
				'circle' => __( 'Circle', 'aeriqora' ),
				'square' => __( 'Rounded square', 'aeriqora' ),
			),
		),
		'size'     => array(
			'label'   => __( 'Button size', 'aeriqora' ),
			'choices' => array(
				'compact' => __( 'Compact — 44 px', 'aeriqora' ),
				'medium'  => __( 'Medium — 52 px', 'aeriqora' ),
				'large'   => __( 'Large — 60 px', 'aeriqora' ),
			),
		),
		'position' => array(
			'label'   => __( 'Screen position', 'aeriqora' ),
			'choices' => array(
				'right' => __( 'Bottom right', 'aeriqora' ),
				'left'  => __( 'Bottom left', 'aeriqora' ),
			),
		),
	);

	foreach ( $controls as $name => $control ) {
		$setting = 'aeriqora_back_top_' . $name;
		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => $defaults[ $name ],
				'sanitize_callback' => function ( $value ) use ( $control, $defaults, $name ) {
					return aeriqora_sanitize_choice( $value, array_keys( $control['choices'] ), $defaults[ $name ] );
				},
			)
		);
		$wp_customize->add_control(
			$setting,
			array(
				'section'         => 'aeriqora_back_to_top',
				'label'           => $control['label'],
				'type'            => 'select',
				'choices'         => $control['choices'],
				'active_callback' => 'aeriqora_back_top_is_enabled',
			)
		);
	}

	$wp_customize->add_setting(
		'aeriqora_back_top_threshold',
		array(
			'default'           => $defaults['threshold'],
			'sanitize_callback' => 'aeriqora_sanitize_back_top_threshold',
		)
	);
	$wp_customize->add_control(
		'aeriqora_back_top_threshold',
		array(
			'section'         => 'aeriqora_back_to_top',
			'label'           => __( 'Show after scrolling (pixels)', 'aeriqora' ),
			'description'     => __( 'Choose a value from 0 to 10000. The button always remains hidden on a page without a scrollbar.', 'aeriqora' ),
			'type'            => 'number',
			'input_attrs'     => array( 'min' => 0, 'max' => 10000, 'step' => 100 ),
			'active_callback' => 'aeriqora_back_top_is_enabled',
		)
	);

	$wp_customize->add_setting(
		'aeriqora_back_top_label',
		array(
			'default'           => $defaults['label'],
			'sanitize_callback' => 'aeriqora_sanitize_back_top_label',
		)
	);
	$wp_customize->add_control(
		'aeriqora_back_top_label',
		array(
			'section'         => 'aeriqora_back_to_top',
			'label'           => __( 'Accessible button label', 'aeriqora' ),
			'description'     => __( 'Used by screen readers and as a tooltip; up to 80 characters.', 'aeriqora' ),
			'type'            => 'text',
			'input_attrs'     => array( 'maxlength' => 80 ),
			'active_callback' => 'aeriqora_back_top_is_enabled',
		)
	);
}
add_action( 'customize_register', 'aeriqora_back_top_customize' );

/**
 * Load only local assets, and only when the control is enabled.
 *
 * @return void
 */
function aeriqora_back_top_assets() {
	if ( ! get_theme_mod( 'aeriqora_back_top_enabled', true ) ) {
		return;
	}
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style(
		'aeriqora-back-to-top',
		get_template_directory_uri() . '/assets/css/back-to-top.css',
		array( 'aeriqora-main' ),
		$version
	);
	wp_enqueue_script(
		'aeriqora-back-to-top',
		get_template_directory_uri() . '/assets/js/back-to-top.js',
		array(),
		$version,
		true
	);
	wp_script_add_data( 'aeriqora-back-to-top', 'strategy', 'defer' );
	wp_localize_script(
		'aeriqora-back-to-top',
		'aeriqoraBackToTop',
		array(
			'threshold' => aeriqora_sanitize_back_top_threshold( get_theme_mod( 'aeriqora_back_top_threshold', 600 ) ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'aeriqora_back_top_assets', 30 );

/**
 * Print the control in the footer. No content or cookies are created.
 *
 * @return void
 */
function aeriqora_back_top_button() {
	if ( ! get_theme_mod( 'aeriqora_back_top_enabled', true ) ) {
		return;
	}
	$defaults = aeriqora_back_top_defaults();
	$style    = aeriqora_sanitize_choice( get_theme_mod( 'aeriqora_back_top_style', $defaults['style'] ), array( 'filled', 'outline', 'minimal' ), $defaults['style'] );
	$shape    = aeriqora_sanitize_choice( get_theme_mod( 'aeriqora_back_top_shape', $defaults['shape'] ), array( 'circle', 'square' ), $defaults['shape'] );
	$size     = aeriqora_sanitize_choice( get_theme_mod( 'aeriqora_back_top_size', $defaults['size'] ), array( 'compact', 'medium', 'large' ), $defaults['size'] );
	$position = aeriqora_sanitize_choice( get_theme_mod( 'aeriqora_back_top_position', $defaults['position'] ), array( 'right', 'left' ), $defaults['position'] );
	$label    = aeriqora_sanitize_back_top_label( get_theme_mod( 'aeriqora_back_top_label', $defaults['label'] ) );
	if ( '' === $label ) {
		$label = $defaults['label'];
	}
	$classes = 'aeriqora-back-to-top aeriqora-back-to-top--' . $style . ' aeriqora-back-to-top--' . $shape . ' aeriqora-back-to-top--' . $size . ' aeriqora-back-to-top--' . $position;
	?>
	<button type="button" class="<?php echo esc_attr( $classes ); ?>" data-aeriqora-back-to-top aria-label="<?php echo esc_attr( $label ); ?>" title="<?php echo esc_attr( $label ); ?>" hidden>
		<span class="aeriqora-back-to-top__ring" aria-hidden="true"></span>
		<svg class="aeriqora-back-to-top__arrow" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
	</button>
	<?php
}
add_action( 'wp_footer', 'aeriqora_back_top_button', 20 );
