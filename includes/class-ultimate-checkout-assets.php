<?php
/**
 * Assets Management for Ultimate Checkout.
 *
 * @package Ultimate_Checkout\Includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Assets class.
 */
class Ultimate_Checkout_Assets {

	/**
	 * Init assets.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_checkout_scripts' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_thankyou_scripts' ) );
		add_action( 'wp_head', array( __CLASS__, 'render_dynamic_css_vars' ) );
	}

	/**
	 * Enqueue checkout scripts & styles.
	 */
	public static function enqueue_checkout_scripts() {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url( 'order-received' ) ) {
			return;
		}

		// Mask plugin.
		wp_register_script( 'jquery.maskedinput', ULTIMATE_CHECKOUT_URL . 'assets/js/jquery.mask.min.js', array( 'jquery' ), ULTIMATE_CHECKOUT_VERSION, true );
		wp_enqueue_script( 'jquery.maskedinput' );

		// Checkout JS.
		wp_register_script( 'ultimate-checkout-js', ULTIMATE_CHECKOUT_URL . 'assets/js/checkout.js', array( 'jquery' ), time(), false );
		wp_enqueue_script( 'ultimate-checkout-js' );
		wp_localize_script( 'ultimate-checkout-js', 'ajax_login_object', array(
			'ajaxurl'        => admin_url( 'admin-ajax.php' ),
			'redirecturl'    => home_url(),
			'loadingmessage' => esc_html__( 'Enviando información del usuario, por favor espere...', 'ultimate-checkout' ),
			'dni_enabled'    => ( '1' === get_option( 'ultimate_checkout_dni_enabled' ) ) ? '1' : '0',
		) );

		// Shipping cost calculator inline script.
		$calc_script = '
			jQuery(function($) {
				function updateShippingCost() {
					var totalShippingCost = 0;
					if ($("input[name^=\'shipping_method[\']:checked").length > 0) {
						$("input[name^=\'shipping_method[\']:checked").each(function() {
							var shipping_cost_text = $(this).closest("li").find(".woocommerce-Price-amount.amount bdi").text();
							if (shipping_cost_text) {
								var shipping_cost = parseFloat(shipping_cost_text.replace(/[^0-9.]+/g, ""));
								if (isNaN(shipping_cost)) {
									shipping_cost = 0;
								}
								totalShippingCost += shipping_cost;
							}
						});
					} else {
						var single_shipping_cost_text = $(".woocommerce-Price-amount.amount bdi").text();
						if (single_shipping_cost_text) {
							var single_shipping_cost = parseFloat(single_shipping_cost_text.replace(/[^0-9.]+/g, ""));
							if (isNaN(single_shipping_cost)) {
								single_shipping_cost = 0;
							}
							totalShippingCost = single_shipping_cost;
						}
					}
					if (totalShippingCost === 0) {
						$("#amount_ship").text("S/ 0.00");
					} else {
						$("#amount_ship").text("S/ " + totalShippingCost.toFixed(2));
					}
				}
				$(document.body).on("updated_checkout", updateShippingCost);
				updateShippingCost();
			});
		';
		wp_add_inline_script( 'ultimate-checkout-js', $calc_script );

		// Checkout CSS.
		wp_enqueue_style( 'ultimate-checkout-css', ULTIMATE_CHECKOUT_URL . 'assets/css/checkout.css', array(), time() );

		// Autocomplete.
		$api_key = Ultimate_Checkout_Settings::get_option( 'ultimate_checkout_gmaps_api_key' );
		if ( ! empty( $api_key ) ) {
			wp_enqueue_script( 'ultimate-autocomplete-js', ULTIMATE_CHECKOUT_URL . 'assets/js/autocomplete.js', array( 'jquery' ), time(), true );
			wp_enqueue_script(
				'checkout-google-autocomplete',
				'https://maps.googleapis.com/maps/api/js?key=' . esc_attr( $api_key ) . '&callback=initAutocomplete&libraries=places&v=weekly&loading=async',
				array( 'ultimate-autocomplete-js' ),
				null,
				true
			);
		}
	}

	/**
	 * Enqueue thankyou scripts & styles.
	 */
	public static function enqueue_thankyou_scripts() {
		if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) {
			wp_enqueue_style( 'ultimate-thankyou-css', ULTIMATE_CHECKOUT_URL . 'assets/css/thankyou.css', array(), ULTIMATE_CHECKOUT_VERSION );
		}
	}

	/**
	 * Render dynamic CSS variables based on settings.
	 */
	public static function render_dynamic_css_vars() {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
			return;
		}

		$primary_color    = Ultimate_Checkout_Settings::get_option( 'ultimate_checkout_primary_color', '#6e3d82' );
		$primary_hover    = Ultimate_Checkout_Settings::get_option( 'ultimate_checkout_primary_hover', '#5c2a70' );
		$error_color      = Ultimate_Checkout_Settings::get_option( 'ultimate_checkout_error_color', '#e2401c' );
		$secondary_bg     = Ultimate_Checkout_Settings::get_option( 'ultimate_checkout_secondary_btn_bg', '#ffffff' );
		$secondary_color  = Ultimate_Checkout_Settings::get_option( 'ultimate_checkout_secondary_btn_color', '#3e3e3e' );
		$secondary_border = Ultimate_Checkout_Settings::get_option( 'ultimate_checkout_secondary_btn_border', '#222222' );

		?>
		<style id="ultimate-checkout-dynamic-colors">
		:root {
			--color_link: <?php echo esc_attr( $primary_color ); ?>;
			--color_error: <?php echo esc_attr( $error_color ); ?>;
			--bg_color_button: <?php echo esc_attr( $secondary_bg ); ?>;
			--bg_color_button_hover: <?php echo esc_attr( $secondary_bg ); ?>;
			--color_button: <?php echo esc_attr( $secondary_color ); ?>;
			--color_button_hover: <?php echo esc_attr( $secondary_color ); ?>;
			--border_color_button: <?php echo esc_attr( $secondary_border ); ?>;
			--border_color_button_hover: <?php echo esc_attr( $primary_color ); ?>;
			--bg_select2: <?php echo esc_attr( $primary_color ); ?>;
			--bg_place_order: <?php echo esc_attr( $primary_color ); ?>;
			--color_place_order: #fff;
			--border_color_place_order: <?php echo esc_attr( $primary_color ); ?>;
			--bg_place_order_hover: <?php echo esc_attr( $primary_hover ); ?>;
			--color_place_order_hover: #fff;
			--border_color_place_order_hover: <?php echo esc_attr( $primary_hover ); ?>;
		}

		button.woocommerce-button.button,
		button.go-step-2,
		button.go-step-3,
		.woocommerce-page #payment #place_order {
			background-color: var(--bg_place_order) !important;
			border-color: var(--border_color_place_order) !important;
			color: #fff !important;
		}
		button.woocommerce-button.button:hover,
		button.go-step-2:hover,
		button.go-step-3:hover,
		.woocommerce-page #payment #place_order:hover {
			background-color: var(--bg_place_order_hover) !important;
			border-color: var(--border_color_place_order_hover) !important;
		}
		</style>
		<?php
	}
}
