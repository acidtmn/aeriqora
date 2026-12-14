<?php
/**
 * Complete native Customizer panel for Aeriqora.
 *
 * @package Aeriqora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Aeriqora_Action_Control' ) ) {
	/**
	 * A safe link to native WordPress design and content controls.
	 */
	class Aeriqora_Action_Control extends WP_Customize_Control {
		/**
		 * Links displayed by this control.
		 *
		 * @var array<int, array<string, string>>
		 */
		public $links = array();

		/**
		 * Render escaped labels, descriptions and admin links.
		 */
		public function render_content() {
			if ( $this->label ) {
				echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';
			}
			if ( $this->description ) {
				echo '<span class="description customize-control-description">' . esc_html( $this->description ) . '</span>';
			}
			echo '<div class="aeriqora-customizer-actions" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:12px">';
			foreach ( $this->links as $link ) {
				echo '<a class="button button-secondary" href="' . esc_url( $link['url'] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $link['label'] ) . '</a>';
			}
			echo '</div>';
		}
	}
}

/**
 * Add a boolean theme option.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $name         Option name.
 * @param string               $section      Section identifier.
 * @param string               $label        Control label.
 * @param string               $description  Optional explanation.
 */
function aeriqora_customize_checkbox( $wp_customize, $name, $section, $label, $description = '' ) {
	$defaults = aeriqora_option_defaults();
	$setting  = 'aeriqora_' . $name;
	$wp_customize->add_setting(
		$setting,
		array(
			'default'           => $defaults[ $name ],
			'sanitize_callback' => 'aeriqora_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		$setting,
		array(
			'section'     => $section,
			'label'       => $label,
			'description' => $description,
			'type'        => 'checkbox',
		)
	);
}

/**
 * Add a select with an allowlisted value.
 *
 * @param WP_Customize_Manager  $wp_customize Customizer instance.
 * @param string                $name         Option name.
 * @param string                $section      Section identifier.
 * @param string                $label        Control label.
 * @param array<string, string> $choices      Value-label pairs.
 * @param string                $description  Optional explanation.
 */
function aeriqora_customize_select( $wp_customize, $name, $section, $label, $choices, $description = '' ) {
	$defaults = aeriqora_option_defaults();
	$setting  = 'aeriqora_' . $name;
	$wp_customize->add_setting(
		$setting,
		array(
			'default'           => $defaults[ $name ],
			'sanitize_callback' => function ( $value ) use ( $choices, $defaults, $name ) {
				return aeriqora_sanitize_choice( $value, array_keys( $choices ), $defaults[ $name ] );
			},
		)
	);
	$wp_customize->add_control(
		$setting,
		array(
			'section'     => $section,
			'label'       => $label,
			'description' => $description,
			'type'        => 'select',
			'choices'     => $choices,
		)
	);
}

/**
 * Add a single-line text option.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $name         Option name.
 * @param string               $section      Section identifier.
 * @param string               $label        Control label.
 * @param string               $description  Optional explanation.
 */
function aeriqora_customize_text( $wp_customize, $name, $section, $label, $description = '' ) {
	$defaults = aeriqora_option_defaults();
	$setting  = 'aeriqora_' . $name;
	$wp_customize->add_setting(
		$setting,
		array(
			'default'           => $defaults[ $name ],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		$setting,
		array(
			'section'     => $section,
			'label'       => $label,
			'description' => $description,
			'type'        => 'text',
		)
	);
}

/**
 * Add links to native WordPress screens without inventing duplicate controls.
 *
 * @param WP_Customize_Manager               $wp_customize Customizer instance.
 * @param string                             $id           Control identifier.
 * @param string                             $section      Section identifier.
 * @param string                             $label        Control label.
 * @param string                             $description  Explanation.
 * @param array<int, array<string, string>>  $links        Native admin links.
 */
function aeriqora_customize_action( $wp_customize, $id, $section, $label, $description, $links ) {
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => '',
			'sanitize_callback' => '__return_empty_string',
		)
	);
	$wp_customize->add_control(
		new Aeriqora_Action_Control(
			$wp_customize,
			$id,
			array(
				'section'     => $section,
				'label'       => $label,
				'description' => $description,
				'links'       => $links,
			)
		)
	);
}

/**
 * Register every theme section in one predictable place.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function aeriqora_theme_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'aeriqora_options',
		array(
			'title'       => __( 'Aeriqora — Theme settings', 'aeriqora' ),
			'description' => __( 'Layout, site sections, posts and discussions. Changes use the native live preview and are saved only when you click Publish.', 'aeriqora' ),
			'priority'    => 10,
		)
	);
	foreach ( array( 'title_tagline', 'static_front_page' ) as $core_section ) {
		$section = $wp_customize->get_section( $core_section );
		if ( $section ) {
			$section->panel = 'aeriqora_options';
		}
	}

	$sections = array(
		'aeriqora_design'        => array( __( 'Design and layout', 'aeriqora' ), __( 'Choose a color palette, typography and base widths. Global Styles provides detailed control over individual colors, sizes, spacing and blocks.', 'aeriqora' ), 20 ),
		'aeriqora_header'        => array( __( 'Header', 'aeriqora' ), __( 'Control the site header. Edit the logo, title and navigation with the native Site Editor.', 'aeriqora' ), 30 ),
		'aeriqora_front_sections' => array( __( 'Homepage sections', 'aeriqora' ), __( 'Show or hide sections of the bundled Studio home composition. Their text and images remain editable blocks.', 'aeriqora' ), 40 ),
		'aeriqora_single_post'   => array( __( 'Single posts', 'aeriqora' ), __( 'Choose which information appears on individual post pages.', 'aeriqora' ), 50 ),
		'aeriqora_post_extras'   => array( __( 'Reading and discovery', 'aeriqora' ), __( 'Tune reading aids, related articles and the author card below an article. Every element remains an editable block.', 'aeriqora' ), 55 ),
		'aeriqora_archives'      => array( __( 'Blog, archives and search', 'aeriqora' ), __( 'These settings apply to the blog index, category, tag, date, author and search results templates.', 'aeriqora' ), 60 ),
		'aeriqora_footer'        => array( __( 'Footer', 'aeriqora' ), __( 'Control the footer columns and its bottom bar. Edit their content in the Site Editor.', 'aeriqora' ), 70 ),
		'aeriqora_discussion'    => array( __( 'Comments', 'aeriqora' ), __( 'Adjust the discussion presentation. Comment permissions and threading remain in Settings → Discussion.', 'aeriqora' ), 80 ),
	);
	foreach ( $sections as $id => $args ) {
		$wp_customize->add_section(
			$id,
			array(
				'panel'       => 'aeriqora_options',
				'title'       => $args[0],
				'description' => $args[1],
				'priority'    => $args[2],
			)
		);
	}
	$back_top = $wp_customize->get_section( 'aeriqora_back_to_top' );
	if ( $back_top ) {
		$back_top->panel    = 'aeriqora_options';
		$back_top->priority = 90;
	}

	aeriqora_customize_select( $wp_customize, 'color_scheme', 'aeriqora_design', __( 'Color palette', 'aeriqora' ), array( 'global' => __( 'Default — Global Styles', 'aeriqora' ), 'air' => __( 'Air — light and cobalt', 'aeriqora' ), 'night' => __( 'Night Air — dark and luminous', 'aeriqora' ), 'sage' => __( 'Sage — calm green', 'aeriqora' ), 'clay' => __( 'Porcelain and Clay — warm neutrals', 'aeriqora' ) ), __( 'The palette applies to the entire site, including buttons and comments. An explicit choice takes precedence over matching Global Styles values.', 'aeriqora' ) );
	aeriqora_customize_select( $wp_customize, 'font_scheme', 'aeriqora_design', __( 'Typography', 'aeriqora' ), array( 'global' => __( 'Default — Global Styles', 'aeriqora' ), 'sans' => __( 'Manrope — modern sans', 'aeriqora' ), 'serif' => __( 'Prata headings + Manrope text', 'aeriqora' ), 'system' => __( 'System Sans — fast and native', 'aeriqora' ), 'system-serif' => __( 'Georgia headings + System Serif text', 'aeriqora' ) ), __( 'Fonts for body text and headings can be combined with any color palette.', 'aeriqora' ) );
	$styles_url = add_query_arg( array( 'path' => '/wp_global_styles', 'canvas' => 'edit' ), admin_url( 'site-editor.php' ) );
	aeriqora_customize_action( $wp_customize, 'aeriqora_global_styles_link', 'aeriqora_design', __( 'Detailed colors and fonts', 'aeriqora' ), __( 'Customize individual colors, font sizes and spacing in the native Global Styles interface.', 'aeriqora' ), array( array( 'label' => __( 'Open Global Styles', 'aeriqora' ), 'url' => $styles_url ) ) );
	aeriqora_customize_select( $wp_customize, 'layout_content', 'aeriqora_design', __( 'Content width', 'aeriqora' ), array( '680' => __( 'Narrow — 680 px', 'aeriqora' ), '760' => __( 'Standard — 760 px', 'aeriqora' ), '840' => __( 'Spacious — 840 px', 'aeriqora' ) ), __( 'The reading width for articles and constrained content.', 'aeriqora' ) );
	aeriqora_customize_select( $wp_customize, 'layout_wide', 'aeriqora_design', __( 'Wide layout width', 'aeriqora' ), array( '1120' => '1120 px', '1240' => '1240 px', '1360' => '1360 px' ), __( 'Used by wide sections, the header and the footer. The layout stays fluid on smaller screens.', 'aeriqora' ) );

	$header_url = add_query_arg( array( 'postType' => 'wp_template_part', 'postId' => get_stylesheet() . '//header', 'canvas' => 'edit' ), admin_url( 'site-editor.php' ) );
	aeriqora_customize_action( $wp_customize, 'aeriqora_header_editor_link', 'aeriqora_header', __( 'Header content', 'aeriqora' ), __( 'Change the logo, site title, menu and call-to-action text using blocks.', 'aeriqora' ), array( array( 'label' => __( 'Edit header blocks', 'aeriqora' ), 'url' => $header_url ) ) );
	aeriqora_customize_checkbox( $wp_customize, 'header_sticky', 'aeriqora_header', __( 'Sticky header', 'aeriqora' ), __( 'Keep the header at the top while scrolling.', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'header_compact', 'aeriqora_header', __( 'Compact header height', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'header_border', 'aeriqora_header', __( 'Show header bottom border', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'header_action', 'aeriqora_header', __( 'Show header call-to-action', 'aeriqora' ), __( 'The button is automatically hidden on narrow screens to preserve room for navigation.', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'header_search', 'aeriqora_header', __( 'Search icon in the header', 'aeriqora' ), __( 'Opens a compact search field under the header. The search form, results template and the 404 search block stay editable in the Site Editor.', 'aeriqora' ) );

	$home_sections = array(
		'home_hero'        => __( 'Hero introduction', 'aeriqora' ),
		'home_services'    => __( 'Services', 'aeriqora' ),
		'home_projects'    => __( 'Selected projects', 'aeriqora' ),
		'home_process'     => __( 'Working process', 'aeriqora' ),
		'home_testimonial' => __( 'Testimonial', 'aeriqora' ),
		'home_journal'     => __( 'Latest journal entries', 'aeriqora' ),
		'home_cta'         => __( 'Call to action', 'aeriqora' ),
	);
	foreach ( $home_sections as $name => $label ) {
		aeriqora_customize_checkbox( $wp_customize, $name, 'aeriqora_front_sections', $label );
	}
	aeriqora_customize_select( $wp_customize, 'home_latest_count', 'aeriqora_front_sections', __( 'Number of latest posts', 'aeriqora' ), array( '3' => '3', '6' => '6' ) );
	$front_page_id = (int) get_option( 'page_on_front' );
	$home_edit_url = $front_page_id ? get_edit_post_link( $front_page_id, 'raw' ) : add_query_arg( array( 'postType' => 'wp_template', 'postId' => get_stylesheet() . '//home', 'canvas' => 'edit' ), admin_url( 'site-editor.php' ) );
	aeriqora_customize_action( $wp_customize, 'aeriqora_home_editor_link', 'aeriqora_front_sections', __( 'Section content', 'aeriqora' ), __( 'Open the homepage to edit, reorder or replace the content of its blocks.', 'aeriqora' ), array( array( 'label' => __( 'Edit homepage', 'aeriqora' ), 'url' => $home_edit_url ) ) );

	$single_controls = array(
		'single_featured'   => __( 'Featured image', 'aeriqora' ),
		'single_category'   => __( 'Categories', 'aeriqora' ),
		'single_author'     => __( 'Author name', 'aeriqora' ),
		'single_date'       => __( 'Publication date', 'aeriqora' ),
		'single_tags'       => __( 'Tags', 'aeriqora' ),
		'single_navigation' => __( 'Previous and next post links', 'aeriqora' ),
		'single_comments'   => __( 'Comments and comment form', 'aeriqora' ),
	);
	foreach ( $single_controls as $name => $label ) {
		aeriqora_customize_checkbox( $wp_customize, $name, 'aeriqora_single_post', $label );
	}

	aeriqora_customize_select( $wp_customize, 'single_nav_style', 'aeriqora_post_extras', __( 'Previous and next post style', 'aeriqora' ), array( 'cards' => __( 'Navigation cards', 'aeriqora' ), 'minimal' => __( 'Minimal text links', 'aeriqora' ) ), __( 'The card style shows the direction, article title and an arrow. The minimal style keeps a single quiet line.', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'single_related', 'aeriqora_post_extras', __( 'Related posts', 'aeriqora' ), __( 'Shows articles from the same category, then from the same tags, and finally the latest articles. The section disappears when nothing matches.', 'aeriqora' ) );
	aeriqora_customize_select( $wp_customize, 'single_related_count', 'aeriqora_post_extras', __( 'Related posts count', 'aeriqora' ), array( '3' => '3', '6' => '6' ) );
	aeriqora_customize_text( $wp_customize, 'single_related_title', 'aeriqora_post_extras', __( 'Related posts heading', 'aeriqora' ), __( 'Leave empty to keep the heading edited in the template, or type a custom heading. The change applies only after you save it.', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'single_author_box', 'aeriqora_post_extras', __( 'Author card below the article', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'single_author_bio', 'aeriqora_post_extras', __( 'Author biography in the card', 'aeriqora' ), __( 'The biography comes from Users → Profile. It is hidden automatically when the field is empty.', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'single_reading_time', 'aeriqora_post_extras', __( 'Estimated reading time', 'aeriqora' ), __( 'Calculated from the article text at an average reading pace.', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'single_reading_progress', 'aeriqora_post_extras', __( 'Reading progress bar', 'aeriqora' ), __( 'A thin line under the header fills as the visitor reads. It respects reduced-motion preferences and stays out of print.', 'aeriqora' ) );

	aeriqora_customize_select( $wp_customize, 'archive_layout', 'aeriqora_archives', __( 'Post list layout', 'aeriqora' ), array( 'grid' => __( 'Cards grid', 'aeriqora' ), 'list' => __( 'Editorial list', 'aeriqora' ) ) );
	aeriqora_customize_select( $wp_customize, 'archive_columns', 'aeriqora_archives', __( 'Grid columns', 'aeriqora' ), array( '1' => '1', '2' => '2', '3' => '3' ), __( 'Used when Cards grid is selected. Small screens use fewer columns automatically.', 'aeriqora' ) );
	aeriqora_customize_select( $wp_customize, 'archive_per_page', 'aeriqora_archives', __( 'Posts per page', 'aeriqora' ), array( '3' => '3', '6' => '6', '9' => '9', '12' => '12' ) );
	aeriqora_customize_select( $wp_customize, 'archive_pagination', 'aeriqora_archives', __( 'Pagination style', 'aeriqora' ), array( 'arrows' => __( 'Previous and next arrows', 'aeriqora' ), 'numbers' => __( 'Numbered pages', 'aeriqora' ) ), __( 'Numbered pages show the current page and its neighbours, with keyboard-friendly links.', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'archive_featured', 'aeriqora_archives', __( 'Featured images', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'archive_date', 'aeriqora_archives', __( 'Publication dates', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'archive_category', 'aeriqora_archives', __( 'Category labels on cards', 'aeriqora' ), __( 'Shows the first category of each entry as a small pill above its title.', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'archive_excerpt', 'aeriqora_archives', __( 'Post excerpts', 'aeriqora' ) );

	$footer_url = add_query_arg( array( 'postType' => 'wp_template_part', 'postId' => get_stylesheet() . '//footer', 'canvas' => 'edit' ), admin_url( 'site-editor.php' ) );
	aeriqora_customize_action( $wp_customize, 'aeriqora_footer_editor_link', 'aeriqora_footer', __( 'Footer content', 'aeriqora' ), __( 'Edit the description, navigation, contact details and bottom links with blocks.', 'aeriqora' ), array( array( 'label' => __( 'Edit footer blocks', 'aeriqora' ), 'url' => $footer_url ) ) );
	aeriqora_customize_checkbox( $wp_customize, 'footer_branding', 'aeriqora_footer', __( 'Site title and description', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'footer_navigation', 'aeriqora_footer', __( 'Footer navigation', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'footer_contact', 'aeriqora_footer', __( 'Contact column', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'footer_bottom', 'aeriqora_footer', __( 'Copyright and privacy links', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'footer_compact', 'aeriqora_footer', __( 'Compact footer spacing', 'aeriqora' ) );

	aeriqora_customize_select( $wp_customize, 'comments_style', 'aeriqora_discussion', __( 'Comment appearance', 'aeriqora' ), array( 'cards' => __( 'Cards', 'aeriqora' ), 'minimal' => __( 'Minimal list', 'aeriqora' ) ) );
	aeriqora_customize_checkbox( $wp_customize, 'comments_avatars', 'aeriqora_discussion', __( 'Comment author avatars', 'aeriqora' ), __( 'Avatar display must also be enabled in Settings → Discussion.', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'comments_dates', 'aeriqora_discussion', __( 'Comment dates', 'aeriqora' ) );
	aeriqora_customize_checkbox( $wp_customize, 'comment_count', 'aeriqora_discussion', __( 'Comment count on cards and articles', 'aeriqora' ) );
	aeriqora_customize_action( $wp_customize, 'aeriqora_discussion_settings_link', 'aeriqora_discussion', __( 'Discussion permissions', 'aeriqora' ), __( 'Enable or close comments, configure threading, moderation and avatars using WordPress settings.', 'aeriqora' ), array( array( 'label' => __( 'Open Discussion settings', 'aeriqora' ), 'url' => admin_url( 'options-discussion.php' ) ) ) );
}
add_action( 'customize_register', 'aeriqora_theme_customize', 20 );
