<?php
/**
 * Plugin Name: Ultimate Checkout
 * Plugin URI: https://soyprogramador.pe/
 * Description: Sistema avanzado y modular de Checkout en 3 pasos para WooCommerce. Incluye autocompletado con Google Maps, consulta en tiempo real de DNI Perú (PeruDevs), gestión completa de distritos en Perú, login AJAX y personalización visual dinámica.
 * Version: 1.0.0
 * Author: soyprogramador.pe
 * Author URI: https://soyprogramador.pe/
 * Text Domain: ultimate-checkout
 * Requires at least: 5.8
 * Requires PHP: 7.4
 *
 * @package Ultimate_Checkout
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define Plugin Constants.
define( 'ULTIMATE_CHECKOUT_VERSION', '1.0.0' );
define( 'ULTIMATE_CHECKOUT_FILE', __FILE__ );
define( 'ULTIMATE_CHECKOUT_PATH', plugin_dir_path( __FILE__ ) );
define( 'ULTIMATE_CHECKOUT_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main initialization class for Ultimate Checkout.
 */
class Ultimate_Checkout {

	/**
	 * Single instance of the class.
	 *
	 * @var Ultimate_Checkout
	 */
	private static $instance = null;

	/**
	 * Main instance.
	 *
	 * @return Ultimate_Checkout
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __constructor() {}

	/**
	 * Initialize the plugin.
	 */
	public function init() {
		$this->includes();
		$this->init_classes();
	}

	/**
	 * Include core files.
	 */
	private function includes() {
		require_once ULTIMATE_CHECKOUT_PATH . 'includes/class-ultimate-checkout-settings.php';
		require_once ULTIMATE_CHECKOUT_PATH . 'includes/class-ultimate-checkout-assets.php';
		require_once ULTIMATE_CHECKOUT_PATH . 'includes/class-ultimate-checkout-core.php';
	}

	/**
	 * Initialize loaded classes.
	 */
	private function init_classes() {
		Ultimate_Checkout_Settings::init();
		Ultimate_Checkout_Assets::init();
		Ultimate_Checkout_Core::init();
	}
}

// Initialize Plugin on plugins_loaded.
add_action( 'plugins_loaded', function() {
	Ultimate_Checkout::get_instance()->init();
} );
