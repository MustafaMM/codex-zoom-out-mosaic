<?php
/**
 * Plugin Name: Codex Zoom-Out Mosaic for Elementor
 * Description: A full-width, scroll-scrubbed 10 × 6 image mosaic that zooms from its grayscale middle four tiles into a colorful grid with a centered headline.
 * Version: 1.0.11
 * Author: Codex
 * Text Domain: codex-zoom-out-mosaic
 * Requires at least: 6.4
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CZOM_VERSION', '1.0.11' );
define( 'CZOM_PATH', plugin_dir_path( __FILE__ ) );
define( 'CZOM_URL', plugin_dir_url( __FILE__ ) );

final class Codex_Zoom_Out_Mosaic_Plugin {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ), 20 );
	}

	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'elementor_missing_notice' ) );
			return;
		}

		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/before_register_scripts', array( $this, 'register_assets' ), 30 );
		add_action( 'elementor/frontend/before_register_styles', array( $this, 'register_assets' ), 30 );
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'register_assets' ), 30 );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 30 );
	}

	public function register_assets() {
		if ( ! wp_script_is( 'czom-gsap', 'registered' ) ) {
			wp_register_script( 'czom-gsap', CZOM_URL . 'assets/vendor/gsap.min.js', array(), '3.13.0', true );
			wp_register_script( 'czom-scrolltrigger', CZOM_URL . 'assets/vendor/ScrollTrigger.min.js', array( 'czom-gsap' ), '3.13.0', true );
			wp_register_script(
				'czom-widget',
				CZOM_URL . 'assets/js/widget.js',
				array( 'jquery', 'elementor-frontend', 'czom-gsap', 'czom-scrolltrigger' ),
				CZOM_VERSION,
				true
			);
		}

		if ( ! wp_style_is( 'czom-widget', 'registered' ) ) {
			wp_register_style( 'czom-widget', CZOM_URL . 'assets/css/widget.css', array(), CZOM_VERSION );
		}
	}

	public function register_widgets( $widgets_manager ) {
		require_once CZOM_PATH . 'includes/class-czom-widget.php';
		$widgets_manager->register( new \Codex_Zoom_Out_Mosaic_Widget() );
	}

	public function elementor_missing_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		echo esc_html__( 'Codex Zoom-Out Mosaic requires Elementor to be installed and active.', 'codex-zoom-out-mosaic' );
		echo '</p></div>';
	}
}

Codex_Zoom_Out_Mosaic_Plugin::instance();
