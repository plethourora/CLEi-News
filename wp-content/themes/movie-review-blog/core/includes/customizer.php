<?php

if ( ! defined( 'MOVIE_REVIEW_BLOG_BUY_NOW_1' ) ) {
define('MOVIE_REVIEW_BLOG_BUY_NOW_1',__('https://www.misbahwp.com/products/movie-review-wordpress-theme','movie-review-blog'));
}

if ( class_exists("Kirki")){

	// LOGO

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'slider',
		'settings'    => 'movie_review_blog_logo_resizer',
		'label'       => esc_html__( 'Adjust Your Logo Size ', 'movie-review-blog' ),
		'section'     => 'title_tagline',
		'choices'     => [
			'min'  => 10,
			'max'  => 300,
			'step' => 10,
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_enable_logo_text',
		'section'     => 'title_tagline',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Enable / Disable Site Title and Tagline', 'movie-review-blog' ) . '</h3>',
		'priority'    => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'movie_review_blog_display_header_title',
		'label'       => esc_html__( 'Site Title Enable / Disable Button', 'movie-review-blog' ),
		'section'     => 'title_tagline',
		'default'     => '1',
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'movie-review-blog' ),
			'off' => esc_html__( 'Disable', 'movie-review-blog' ),
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'movie_review_blog_display_header_text',
		'label'       => esc_html__( 'Tagline Enable / Disable Button', 'movie-review-blog' ),
		'section'     => 'title_tagline',
		'default'     => false,
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'movie-review-blog' ),
			'off' => esc_html__( 'Disable', 'movie-review-blog' ),
		],
	] );

	// FONT STYLE TYPOGRAPHY

	Kirki::add_panel( 'movie_review_blog_panel_id', array(
	    'priority'    => 10,
	    'title'       => esc_html__( 'Typography', 'movie-review-blog' ),
	) );

	Kirki::add_section( 'movie_review_blog_font_style_section', array(
		'title'      => esc_html__( 'Typography Option',  'movie-review-blog' ),
		'priority'   => 2,
		'capability' => 'edit_theme_options',
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
	    'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_font_style_section',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. More Font Family Options </p><p>3. Color Pallete Setup </p><p>4. Section Reordering Facility</p><p>5. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_all_headings_typography',
		'section'     => 'movie_review_blog_font_style_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Heading Of All Sections',  'movie-review-blog' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'global', array(
		'type'        => 'typography',
		'settings'    => 'movie_review_blog_all_headings_typography',
		'label'       => esc_html__( 'Heading Typography',  'movie-review-blog' ),
		'description' => esc_html__( 'Select the typography options for your heading.',  'movie-review-blog' ),
		'section'     => 'movie_review_blog_font_style_section',
		'priority'    => 10,
		'default'     => array(
			'font-family'    => '',
			'variant'        => '',
		),
		'output' => array(
			array(
				'element' => array( 'h1','h2','h3','h4','h5','h6', ),
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_body_content_typography',
		'section'     => 'movie_review_blog_font_style_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Body Content',  'movie-review-blog' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'global', array(
		'type'        => 'typography',
		'settings'    => 'movie_review_blog_body_content_typography',
		'label'       => esc_html__( 'Content Typography',  'movie-review-blog' ),
		'description' => esc_html__( 'Select the typography options for your content.',  'movie-review-blog' ),
		'section'     => 'movie_review_blog_font_style_section',
		'priority'    => 10,
		'default'     => array(
			'font-family'    => '',
			'variant'        => '',
		),
		'output' => array(
			array(
				'element' => array( 'body', ),
			),
		),
	) );

		// PANEL
	Kirki::add_panel( 'movie_review_blog_panel_id_5', array(
	    'priority'    => 10,
	    'title'       => esc_html__( 'Theme Animations', 'movie-review-blog' ),
	) );

	// ANIMATION SECTION
	Kirki::add_section( 'movie_review_blog_section_animation', array(
	    'title'          => esc_html__( 'Animations', 'movie-review-blog' ),
	    'priority'       => 2,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
	    'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_section_animation',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	]);

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'movie_review_blog_animation_enabled',
		'label'       => esc_html__( 'Turn To Show Animation', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_section_animation',
		'default'     => true,
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'movie-review-blog' ),
			'off' => esc_html__( 'Disable', 'movie-review-blog' ),
		],
	] );

	// PANEL
	Kirki::add_panel( 'movie_review_blog_panel_id_2', array(
	    'priority'    => 10,
	    'title'       => esc_html__( 'Theme Dark Mode', 'movie-review-blog' ),
	) );

	// DARK MODE SECTION
	Kirki::add_section( 'movie_review_blog_section_dark_mode', array(
	    'title'          => esc_html__( 'Dark Mode', 'movie-review-blog' ),
	    'priority'       => 3,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
	    'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_section_dark_mode',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	]);

	Kirki::add_field( 'theme_config_id', [
	    'type'        => 'custom',
	    'settings'    => 'movie_review_blog_dark_colors',
	    'section'     => 'movie_review_blog_section_dark_mode',
	    'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Dark Appearance', 'movie-review-blog' ) . '</h3>',
	    'priority'    => 10,
	]);

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'movie_review_blog_is_dark_mode_enabled',
		'label'       => esc_html__( 'Turn To Dark Mode', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_section_dark_mode',
		'default'     => false,
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'movie-review-blog' ),
			'off' => esc_html__( 'Disable', 'movie-review-blog' ),
		],
	] );


// PANEL
	Kirki::add_panel( 'movie_review_blog_panel_id_3', array(
	    'priority'    => 10,
	    'title'       => esc_html__( '404 Settings / No Result', 'movie-review-blog' ),
	) );

	// 404 SECTION
	Kirki::add_section( 'movie_review_blog_section_404', array(
		'panel'          => 'movie_review_blog_panel_id_3',
	    'title'          => esc_html__( '404 Settings', 'movie-review-blog' ),
	    'priority'       => 3,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
	    'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_section_404',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
		'priority'    => 10,
	]);

	Kirki::add_field( 'theme_config_id', [
	    'type'        => 'custom',
	    'settings'    => 'movie_review_blog_404_heading',
	    'section'     => 'movie_review_blog_section_404',
	    'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( '404 Heading', 'movie-review-blog' ) . '</h3>',
	    'priority'    => 10,
	]);

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'movie_review_blog_404_page_title',
		'section'  => 'movie_review_blog_section_404',
		'default'  => esc_html__('404 Not Found', 'movie-review-blog'),
		'priority' => 10,
	] );

		Kirki::add_field( 'theme_config_id', [
	    'type'        => 'custom',
	    'settings'    => 'movie_review_blog_404_text',
	    'section'     => 'movie_review_blog_section_404',
	    'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( '404 Content', 'movie-review-blog' ) . '</h3>',
	    'priority'    => 10,
	]);

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'movie_review_blog_404_page_content',
		'section'  => 'movie_review_blog_section_404',
		'default'  => esc_html__('Sorry, no posts matched your criteria.', 'movie-review-blog'),
		'priority' => 10,
	] );

	// NO Result
	Kirki::add_section( 'movie_review_blog_no_result', array(
		'panel'          => 'movie_review_blog_panel_id_3',
	    'title'          => esc_html__( 'No Result Page Settings', 'movie-review-blog' ),
	    'priority'       => 3,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
	    'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_no_result',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
		'priority'    => 10,
	]);

	Kirki::add_field( 'theme_config_id', [
	    'type'        => 'custom',
	    'settings'    => 'movie_review_blog_not_found_heading',
	    'section'     => 'movie_review_blog_no_result',
	    'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'No Search Result Heading', 'movie-review-blog' ) . '</h3>',
	    'priority'    => 10,
	]);

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'movie_review_blog_no_results_page_title',
		'section'  => 'movie_review_blog_no_result',
		'default'  => esc_html__('404 Not Found', 'movie-review-blog'),
		'priority' => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
	    'type'        => 'custom',
	    'settings'    => 'movie_review_blog_not_found_text',
	    'section'     => 'movie_review_blog_no_result',
	    'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'No Search Result Content', 'movie-review-blog' ) . '</h3>',
	    'priority'    => 10,
	]);

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'movie_review_blog_no_results_page_content',
		'section'  => 'movie_review_blog_no_result',
		'default'  => esc_html__('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'movie-review-blog'),
		'priority' => 10,
	] );

	// PANEL

	Kirki::add_panel( 'movie_review_blog_panel_id', array(
	    'priority'    => 10,
	    'title'       => esc_html__( 'Theme Options', 'movie-review-blog' ),
	) );

	//COLOR SECTION

	Kirki::add_section( 'movie_review_blog_section_color', array(
	    'title'          => esc_html__( 'Global Color', 'movie-review-blog' ),
	    'panel'          => 'movie_review_blog_panel_id',
	    'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
	    'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_section_color',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. More Font Family Options </p><p>3. Color Pallete Setup </p><p>4. Section Reordering Facility</p><p>5. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_global_colors',
		'section'     => 'movie_review_blog_section_color',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Here you can change your theme color on one click.', 'movie-review-blog' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'color',
		'settings'    => 'movie_review_blog_first_color',
		'label'       => __( 'Choose Your First Color', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_section_color',
		'default'     => '#E2C5A1',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'color',
		'settings'    => 'movie_review_blog_second_color',
		'label'       => __( 'Choose Your Second Color', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_section_color',
		'default'     => '#FF0000',
	] );

	// Additional Settings

	Kirki::add_section( 'movie_review_blog_additional_settings', array(
	    'title'          => esc_html__( 'Additional Settings', 'movie-review-blog' ),
	    'panel'          => 'movie_review_blog_panel_id',
	    'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
		'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_additional_settings',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'movie_review_blog_scroll_enable_setting',
		'label'       => esc_html__( 'Here you can enable or disable your scroller.', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_additional_settings',
		'default'     => '1',
		'priority'    => 10,
	] );

	new \Kirki\Field\Radio_Buttonset(
	[
		'settings'    => 'movie_review_blog_scroll_top_position',
		'label'       => esc_html__( 'Alignment for Scroll To Top', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_additional_settings',
		'default'     => 'Right',
		'priority'    => 10,
		'choices'     => [
			'Left'   => esc_html__( 'Left', 'movie-review-blog' ),
			'Center' => esc_html__( 'Center', 'movie-review-blog' ),
			'Right'  => esc_html__( 'Right', 'movie-review-blog' ),
		],
	]
	);

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'dashicons',
		'settings' => 'movie_review_blog_scroll_top_icon',
		'label'    => esc_html__( 'Select Appropriate Scroll Top Icon', 'movie-review-blog' ),
		'section'  => 'movie_review_blog_additional_settings',
		'default'  => 'dashicons dashicons-arrow-up-alt',
		'priority' => 10,
	] );

	new \Kirki\Field\Select(
	[
		'settings'    => 'menu_text_transform_movie_review_blog',
		'label'       => esc_html__( 'Menus Text Transform', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_additional_settings',
		'default'     => 'UPPERCASE',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'CAPITALISE' => esc_html__( 'CAPITALISE', 'movie-review-blog' ),
			'UPPERCASE' => esc_html__( 'UPPERCASE', 'movie-review-blog' ),
			'LOWERCASE' => esc_html__( 'LOWERCASE', 'movie-review-blog' ),

		],
	] );

		new \Kirki\Field\Select(
	[
		'settings'    => 'movie_review_blog_menu_zoom',
		'label'       => esc_html__( 'Menu Transition', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_additional_settings',
		'default' => 'Zoom Out',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'Zoomout' => __('Zoom Out','movie-review-blog'),
            'Zoominn' => __('Zoom Inn','movie-review-blog'),
            
		],
	] );


	Kirki::add_field( 'theme_config_id', [
		'type'        => 'slider',
		'settings'    => 'movie_review_blog_container_width',
		'label'       => esc_html__( 'Theme Container Width', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_additional_settings',
		'default'     => 100,
		'choices'     => [
			'min'  => 50,
			'max'  => 100,
			'step' => 1,
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'movie_review_blog_site_loader',
		'label'       => esc_html__( 'Here you can enable or disable your Site Loader.', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_additional_settings',
		'default'     => false,
		'priority'    => 10,
	] );

	new \Kirki\Field\Select(
	[
		'settings'    => 'movie_review_blog_preloader_type',
		'label'       => esc_html__( 'Preloader Type', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_additional_settings',
		'default' => 'four-way-loader',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'four-way-loader' => __('Type 1','movie-review-blog'),
            'cube-loader' => __('Type 2','movie-review-blog'),
		],
	] );


	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'movie_review_blog_sticky_header',
		'label'       => esc_html__( 'Here you can enable or disable your Sticky Header.', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_additional_settings',
		'default'     => false,
		'priority'    => 10,
	] );

	new \Kirki\Field\Select(
	[
		'settings'    => 'movie_review_blog_page_layout',
		'label'       => esc_html__( 'Page Layout Setting', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_additional_settings',
		'default' => 'Right Sidebar',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'Left Sidebar' => __('Left Sidebar','movie-review-blog'),
            'Right Sidebar' => __('Right Sidebar','movie-review-blog'),
            'One Column' => __('One Column','movie-review-blog')
		],
	] );

	if ( class_exists("woocommerce")){

	// Woocommerce Settings

	Kirki::add_section( 'movie_review_blog_woocommerce_settings', array(
			'title'          => esc_html__( 'Woocommerce Settings', 'movie-review-blog' ),
			'panel'          => 'movie_review_blog_panel_id',
			'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
		'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_woocommerce_settings',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'movie_review_blog_shop_sidebar',
		'label'       => esc_html__( 'Here you can enable or disable shop page sidebar.', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_woocommerce_settings',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'movie_review_blog_product_sidebar',
		'label'       => esc_html__( 'Here you can enable or disable product page sidebar.', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_woocommerce_settings',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'movie_review_blog_related_product_setting',
		'label'       => esc_html__( 'Here you can enable or disable your related products.', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_woocommerce_settings',
		'default'     => true,
		'priority'    => 10,
	] );

	new \Kirki\Field\Number(
		[
			'settings' => 'movie_review_blog_per_columns',
			'label'    => esc_html__( 'Product Per Row', 'movie-review-blog' ),
			'section'  => 'movie_review_blog_woocommerce_settings',
			'default'  => 3,
			'choices'  => [
				'min'  => 1,
				'max'  => 4,
				'step' => 1,
			],
		]
	);

	new \Kirki\Field\Number(
		[
			'settings' => 'movie_review_blog_product_per_page',
			'label'    => esc_html__( 'Product Per Page', 'movie-review-blog' ),
			'section'  => 'movie_review_blog_woocommerce_settings',
			'default'  => 9,
			'choices'  => [
				'min'  => 1,
				'max'  => 15,
				'step' => 1,
			],
		]
	);

		new \Kirki\Field\Number(
	[
		'settings' => 'custom_related_products_number_per_row',
		'label'    => esc_html__( 'Related Product Per Column', 'movie-review-blog' ),
		'section'  => 'movie_review_blog_woocommerce_settings',
		'default'  => 3,
		'choices'  => [
			'min'  => 1,
			'max'  => 4,
			'step' => 1,
		],
	]
	);

	new \Kirki\Field\Number(
	[
		'settings' => 'custom_related_products_number',
		'label'    => esc_html__( 'Related Product Per Page', 'movie-review-blog' ),
		'section'  => 'movie_review_blog_woocommerce_settings',
		'default'  => 3,
		'choices'  => [
			'min'  => 1,
			'max'  => 10,
			'step' => 1,
		],
	]
	);

	new \Kirki\Field\Select(
	[
		'settings'    => 'movie_review_blog_shop_page_layout',
		'label'       => esc_html__( 'Shop Page Layout Setting', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_woocommerce_settings',
		'default' => 'Right Sidebar',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'Left Sidebar' => __('Left Sidebar','movie-review-blog'),
            'Right Sidebar' => __('Right Sidebar','movie-review-blog')
		],
	] );

	new \Kirki\Field\Select(
	[
		'settings'    => 'movie_review_blog_product_page_layout',
		'label'       => esc_html__( 'Product Page Layout Setting', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_woocommerce_settings',
		'default' => 'Right Sidebar',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'Left Sidebar' => __('Left Sidebar','movie-review-blog'),
            'Right Sidebar' => __('Right Sidebar','movie-review-blog')
		],
	] );

	new \Kirki\Field\Radio_Buttonset( [
		'settings'    => 'movie_review_blog_woocommerce_pagination_position',
		'label'       => esc_html__( 'Woocommerce Pagination Alignment', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_woocommerce_settings',
		'default'     => 'Center',
		'priority'    => 10,
		'choices'     => [
			'Left'   => esc_html__( 'Left', 'movie-review-blog' ),
			'Center' => esc_html__( 'Center', 'movie-review-blog' ),
			'Right'  => esc_html__( 'Right', 'movie-review-blog' ),
		],
	]
	);

}

	// POST SECTION

	Kirki::add_section( 'movie_review_blog_section_post', array(
	    'title'          => esc_html__( 'Post Settings', 'movie-review-blog' ),
	    'panel'          => 'movie_review_blog_panel_id',
	    'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
		'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_section_post',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	] );

	new \Kirki\Field\Sortable(
	[
		'settings' => 'movie_review_blog_archive_element_sortable',
		'label'    => __( 'Archive Post Page Element Reordering', 'movie-review-blog' ),
		'description'    => esc_html__( 'This setting is not favorable with post format.', 'movie-review-blog' ),
		'section'  => 'movie_review_blog_section_post',
		'default'  => [ 'option1', 'option2', 'option3', 'option4', 'option5' ],
		'choices'  => [
			'option1' => esc_html__( 'Post Image', 'movie-review-blog' ),
			'option2' => esc_html__( 'Post Meta', 'movie-review-blog' ),
			'option3' => esc_html__( 'Post Title', 'movie-review-blog' ),
			'option4' => esc_html__( 'Post Content', 'movie-review-blog' ),
			'option5' => esc_html__( 'Post Button', 'movie-review-blog' ),
		],
	]
	);

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'slider',
		'settings'    => 'movie_review_blog_post_excerpt_number',
		'label'       => esc_html__( 'Post Content Range', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_section_post',
		'default'     => 10,
		'choices'     => [
			'min'  => 0,
			'max'  => 100,
			'step' => 1,
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'movie_review_blog_pagination_setting',
		'label'       => esc_html__( 'Here you can enable or disable your Pagination.', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_section_post',
		'default'     => true,
		'priority'    => 10,
	] );

	new \Kirki\Field\Select(
	[
		'settings'    => 'movie_review_blog_archive_sidebar_layout',
		'label'       => esc_html__( 'Archive Post Sidebar Layout Setting', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_section_post',
		'default' => 'Right Sidebar',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'Left Sidebar' => __('Left Sidebar','movie-review-blog'),
            'Right Sidebar' => __('Right Sidebar','movie-review-blog'),
            'Three Column' => __('Three Column','movie-review-blog'),
            'Four Column' => __('Four Column','movie-review-blog'),
            'Grid Layout Without Sidebar' => __('Grid Layout Without Sidebar','movie-review-blog'),
            'Grid Layout With Right Sidebar' => __('Grid Layout With Right Sidebar','movie-review-blog'),
            'Grid Layout With Left Sidebar' => __('Grid Layout With Left Sidebar','movie-review-blog')
		],
	] );

	new \Kirki\Field\Select(
	[
		'settings'    => 'movie_review_blog_single_post_sidebar_layout',
		'label'       => esc_html__( 'Single Post Sidebar Layout Setting', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_section_post',
		'default' => 'Right Sidebar',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'Left Sidebar' => __('Left Sidebar','movie-review-blog'),
            'Right Sidebar' => __('Right Sidebar','movie-review-blog'),
		],
	] );

	new \Kirki\Field\Select(
	[
		'settings'    => 'movie_review_blog_search_sidebar_layout',
		'label'       => esc_html__( 'Search Page Sidebar Layout Setting', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_section_post',
		'default' => 'Right Sidebar',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'Left Sidebar' => __('Left Sidebar','movie-review-blog'),
            'Right Sidebar' => __('Right Sidebar','movie-review-blog'),
            'Three Column' => __('Three Column','movie-review-blog'),
            'Four Column' => __('Four Column','movie-review-blog'),
            'Grid Layout Without Sidebar' => __('Grid Layout Without Sidebar','movie-review-blog'),
            'Grid Layout With Right Sidebar' => __('Grid Layout With Right Sidebar','movie-review-blog'),
            'Grid Layout With Left Sidebar' => __('Grid Layout With Left Sidebar','movie-review-blog')
		],
	] );

	// Breadcrumb
	Kirki::add_section( 'movie_review_blog_bradcrumb', array(
	    'title'          => esc_html__( 'Breadcrumb Settings', 'movie-review-blog' ),
	    'panel'          => 'movie_review_blog_panel_id',
	    'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
		'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_bradcrumb',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_enable_breadcrumb_heading',
		'section'     => 'movie_review_blog_bradcrumb',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Enable / Disable Single Page Breadcrumb', 'movie-review-blog' ) . '</h3>',
		'priority'    => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'movie_review_blog_breadcrumb_enable',
		'label'       => esc_html__( 'Breadcrumb Enable / Disable', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_bradcrumb',
		'default'     => true,
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'movie-review-blog' ),
			'off' => esc_html__( 'Disable', 'movie-review-blog' ),
		],
	] );

	Kirki::add_field( 'theme_config_id', [
        'type'     => 'text',
        'default'     => '/',
        'settings' => 'movie_review_blog_breadcrumb_separator' ,
        'label'    => esc_html__( 'Breadcrumb Separator',  'movie-review-blog' ),
        'section'  => 'movie_review_blog_bradcrumb',
    ] );

	// SLIDER SECTION

	Kirki::add_section( 'movie_review_blog_blog_slide_section', array(
        'title'          => esc_html__( ' Slider Settings', 'movie-review-blog' ),
        'panel'          => 'movie_review_blog_panel_id',
        'priority'       => 160,
    ) );

    Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
		'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_blog_slide_section',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_enable_heading',
		'section'     => 'movie_review_blog_blog_slide_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Enable / Disable Slider', 'movie-review-blog' ) . '</h3>',
		'priority'    => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'movie_review_blog_blog_box_enable',
		'label'       => esc_html__( 'Section Enable / Disable', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_blog_slide_section',
		'default'     => false,
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'movie-review-blog' ),
			'off' => esc_html__( 'Disable', 'movie-review-blog' ),
		],
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_slider_heading',
		'section'     => 'movie_review_blog_blog_slide_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Slider', 'movie-review-blog' ) . '</h3>',
		'priority'    => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'number',
		'settings'    => 'movie_review_blog_blog_slide_number',
		'label'       => esc_html__( 'Number of slides to show', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_blog_slide_section',
		'default'     => 3,
		'choices'     => [
			'min'  => 0,
			'max'  => 3,
			'step' => 1,
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'select',
		'settings'    => 'movie_review_blog_blog_slide_category',
		'label'       => esc_html__( 'Select the category to show slider ( Image Dimension 1600 x 600 )', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_blog_slide_section',
		'default'     => '',
		'placeholder' => esc_html__( 'Select an category...', 'movie-review-blog' ),
		'priority'    => 10,
		'choices'     => movie_review_blog_get_categories_select(),
	] );

	//LATEST UPDATE SECTION

	Kirki::add_section( 'movie_review_blog_latest_update_section', array(
	    'title'          => esc_html__( 'Latest Update Settings', 'movie-review-blog' ),
	    'panel'          => 'movie_review_blog_panel_id',
	    'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
		'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_latest_update_section',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	    'priority'    => 1,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_enable_heading',
		'section'     => 'movie_review_blog_latest_update_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Enable / Disable Our Latest Update',  'movie-review-blog' ) . '</h3>',
		'priority'    => 1,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'movie_review_blog_latest_update_section_enable',
		'section'     => 'movie_review_blog_latest_update_section',
		'default'     => false,
		'priority'    => 2,
		'choices'     => [
			'on'  => esc_html__( 'Enable',  'movie-review-blog' ),
			'off' => esc_html__( 'Disable',  'movie-review-blog' ),
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_latest_update_main_heading',
		'section'     => 'movie_review_blog_latest_update_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Heading',  'movie-review-blog' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
        'type'     => 'text',
        'settings' => 'movie_review_blog_latest_update_heading' ,
        'section'  => 'movie_review_blog_latest_update_section',
    ] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_number_heading',
		'section'     => 'movie_review_blog_latest_update_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Number of post to show',  'movie-review-blog' ) . '</h3>',
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'number',
		'settings'    => 'movie_review_blog_latest_update_number',
		'section'     => 'movie_review_blog_latest_update_section',
		'default'     => 0,
		'choices'     => [
			'min'  => 1,
			'max'  => 8,
			'step' => 1,
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_category_heading',
		'section'     => 'movie_review_blog_latest_update_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Select the category to show post',  'movie-review-blog' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'select',
		'settings'    => 'movie_review_blog_latest_update_category',
		'section'     => 'movie_review_blog_latest_update_section',
		'default'     => '',
		'placeholder' => esc_html__( 'Select an category...', 'movie-review-blog' ),
		'priority'    => 10,
		'choices'     => movie_review_blog_get_categories_select(),
	] );

	// FOOTER SECTION

	Kirki::add_section( 'movie_review_blog_footer_section', array(
        'title'          => esc_html__( 'Footer Settings', 'movie-review-blog' ),
        'panel'          => 'movie_review_blog_panel_id',
        'priority'       => 160,
    ) );

    Kirki::add_field( 'theme_config_id', [
	    'label'       => '<span class="custom-label-class">' . esc_html__( 'INFORMATION ABOUT PREMIUM VERSION :-', 'movie-review-blog' ) . '</span>',
		'default'     => '<a class="premium_info_btn" target="_blank" href="' . esc_url( MOVIE_REVIEW_BLOG_BUY_NOW_1 ) . '">' . __( 'GO TO PREMIUM', 'movie-review-blog' ) . '</a>',
	    'type'        => 'custom',
	    'section'     => 'movie_review_blog_footer_section',
	    'description' => '<div class="custom-description-class">' . __( '<p>1. One Click Demo Importer </p><p>2. Color Pallete Setup </p><p>3. Section Reordering Facility</p><p>4. For More Options kindly Go For Premium Version.</p>', 'movie-review-blog' ) . '</div>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_footer_enable_heading',
		'section'     => 'movie_review_blog_footer_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Enable / Disable Footer Link', 'movie-review-blog' ) . '</h3>',
		'priority'    => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'movie_review_blog_copyright_enable',
		'label'       => esc_html__( 'Section Enable / Disable', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_footer_section',
		'default'     => '1',
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'movie-review-blog' ),
			'off' => esc_html__( 'Disable', 'movie-review-blog' ),
		],
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_footer_text_heading',
		'section'     => 'movie_review_blog_footer_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Footer Copyright Text', 'movie-review-blog' ) . '</h3>',
		'priority'    => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'movie_review_blog_footer_text',
		'section'  => 'movie_review_blog_footer_section',
		'default'  => '',
		'priority' => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
	'type'        => 'custom',
	'settings'    => 'movie_review_blog_footer_text_heading_2',
	'section'     => 'movie_review_blog_footer_section',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Footer Copyright Alignment', 'movie-review-blog' ) . '</h3>',
	'priority'    => 10,
	] );

	new \Kirki\Field\Select(
	[
		'settings'    => 'movie_review_blog_copyright_text_alignment',
		'label'       => esc_html__( 'Copyright text Alignment', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_footer_section',
		'default'     => 'LEFT-ALIGN',
		'placeholder' => esc_html__( 'Choose an option', 'movie-review-blog' ),
		'choices'     => [
			'LEFT-ALIGN' => esc_html__( 'LEFT-ALIGN', 'movie-review-blog' ),
			'CENTER-ALIGN' => esc_html__( 'CENTER-ALIGN', 'movie-review-blog' ),
			'RIGHT-ALIGN' => esc_html__( 'RIGHT-ALIGN', 'movie-review-blog' ),

		],
	] );

	Kirki::add_field( 'theme_config_id', [
	'type'        => 'custom',
	'settings'    => 'movie_review_blog_footer_text_heading_1',
	'section'     => 'movie_review_blog_footer_section',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Footer Copyright Background Color', 'movie-review-blog' ) . '</h3>',
	'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'color',
		'settings'    => 'movie_review_blog_copyright_bg',
		'label'       => __( 'Choose Your Copyright Background Color', 'movie-review-blog' ),
		'section'     => 'movie_review_blog_footer_section',
		'default'     => '',
	] );

		Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'movie_review_blog_enable_footer_socail_link',
		'section'     => 'movie_review_blog_footer_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Social Media Link', 'movie-review-blog' ) . '</h3>',
		'priority'    => 11,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'repeater',
		'section'     => 'movie_review_blog_footer_section',
		'priority'    => 11,
		'row_label' => [
			'type'  => 'field',
			'value' => esc_html__( 'Footer Social Icon', 'movie-review-blog' ),
			'field' => 'link_text',
		],
		'button_label' => esc_html__('Add New Social Icon', 'movie-review-blog' ),
		'settings'     => 'movie_review_blog_footer_social_links_settings',
		'default'      => '',
		'fields' 	   => [
			'link_text' => [
				'type'        => 'text',
				'label'       => esc_html__( 'Icon', 'movie-review-blog' ),
				'description' => esc_html__( 'Add the fontawesome class ex: "fab fa-facebook-f".', 'movie-review-blog' ),
				'default'     => '',
			],
			'link_url' => [
				'type'        => 'url',
				'label'       => esc_html__( 'Social Link', 'movie-review-blog' ),
				'description' => esc_html__( 'Add the social icon url here.', 'movie-review-blog' ),
				'default'     => '',
			],
		],
		'choices' => [
			'limit' => 5
		],
	] );
}

/*
 *  Customizer Notifications
 */

$movie_review_blog_config_customizer = array(
    'recommended_plugins' => array( 
        'kirki' => array(
            'recommended' => true,
            'description' => sprintf( 
                /* translators: %s: plugin name */
                esc_html__( 'If you want to show all the sections of the FrontPage, please install and activate %s plugin', 'movie-review-blog' ), 
                '<strong>' . esc_html__( 'Kirki Customizer', 'movie-review-blog' ) . '</strong>'
            ),
        ),
    ),
    'movie_review_blog_recommended_actions'       => array(),
    'movie_review_blog_recommended_actions_title' => esc_html__( 'Recommended Actions', 'movie-review-blog' ),
    'movie_review_blog_recommended_plugins_title' => esc_html__( 'Recommended Plugin', 'movie-review-blog' ),
    'movie_review_blog_install_button_label'      => esc_html__( 'Install and Activate', 'movie-review-blog' ),
    'movie_review_blog_activate_button_label'     => esc_html__( 'Activate', 'movie-review-blog' ),
    'movie_review_blog_deactivate_button_label'   => esc_html__( 'Deactivate', 'movie-review-blog' ),
);

Movie_Review_Blog_Customizer_Notify::init( apply_filters( 'movie_review_blog_customizer_notify_array', $movie_review_blog_config_customizer ) );