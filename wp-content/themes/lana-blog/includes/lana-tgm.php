<?php
defined( 'ABSPATH' ) or die();

/**
 * Include the TGM_Plugin_Activation class
 */
require_once get_template_directory() . '/includes/class-tgm-plugin-activation.php';

/**
 * Register the required plugins for this theme
 */
function lana_blog_register_required_plugins() {

	$plugins = array(
		array(
			'name'               => __( 'Classic Editor', 'lana-blog' ),
			'slug'               => 'classic-editor',
			'required'           => false,
			'version'            => '1.0.0',
			'force_activation'   => false,
			'force_deactivation' => false,
			'external_url'       => '',
			'is_callable'        => '',
		),
		array(
			'name'               => __( 'Classic Widgets', 'lana-blog' ),
			'slug'               => 'classic-widgets',
			'required'           => false,
			'version'            => '0.1',
			'force_activation'   => false,
			'force_deactivation' => false,
			'external_url'       => '',
			'is_callable'        => '',
		),
		array(
			'name'               => __( 'Lana Shortcodes', 'lana-blog' ),
			'slug'               => 'lana-shortcodes',
			'required'           => false,
			'version'            => '1.0.4',
			'force_activation'   => false,
			'force_deactivation' => false,
			'external_url'       => '',
			'is_callable'        => '',
		),
		array(
			'name'               => __( 'Lana Breadcrumb', 'lana-blog' ),
			'slug'               => 'lana-breadcrumb',
			'required'           => false,
			'version'            => '1.0.1',
			'force_activation'   => false,
			'force_deactivation' => false,
			'external_url'       => '',
			'is_callable'        => '',
		),
		array(
			'name'               => __( 'Lana Widgets', 'lana-blog' ),
			'slug'               => 'lana-widgets',
			'required'           => false,
			'version'            => '1.0.5',
			'force_activation'   => false,
			'force_deactivation' => false,
			'external_url'       => '',
			'is_callable'        => '',
		),
	);

	$config = array(
		'id'           => 'lana-blog',
		'default_path' => '',
		'menu'         => 'tgmpa-install-plugins',
		'parent_slug'  => 'themes.php',
		'capability'   => 'edit_theme_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'dismiss_msg'  => '',
		'is_automatic' => false,
		'message'      => '',
	);

	tgmpa( $plugins, $config );
}

add_action( 'tgmpa_register', 'lana_blog_register_required_plugins' );