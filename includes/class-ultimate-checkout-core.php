<?php
/**
 * Core Checkout Logic for Ultimate Checkout.
 *
 * @package Ultimate_Checkout\Includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Core class.
 */
class Ultimate_Checkout_Core {

	/**
	 * Init core functionality.
	 */
	public static function init() {
		// Template Override.
		add_filter( 'woocommerce_locate_template', array( __CLASS__, 'locate_template' ), 20, 3 );

		// Checkout field hooks.
		add_action( 'wp', array( __CLASS__, 'setup_checkout_hooks' ) );

		// Reorder & override fields.
		add_filter( 'woocommerce_default_address_fields', array( __CLASS__, 'reorder_checkout_fields' ) );
		add_filter( 'woocommerce_checkout_fields', array( __CLASS__, 'custom_override_checkout_fields' ) );
		add_filter( 'woocommerce_default_address_fields', array( __CLASS__, 'custom_override_address_fields' ) );

		// District field integration.
		add_filter( 'woocommerce_checkout_fields', array( __CLASS__, 'add_district_checkout_field' ) );
		add_action( 'woocommerce_checkout_update_user_meta', array( __CLASS__, 'save_district_user_meta' ), 10, 2 );
		add_action( 'woocommerce_checkout_update_order_meta', array( __CLASS__, 'save_district_order_meta' ) );
		add_filter( 'woocommerce_order_formatted_billing_address', array( __CLASS__, 'add_billing_district_to_address' ), 10, 2 );
		add_filter( 'woocommerce_order_formatted_shipping_address', array( __CLASS__, 'add_shipping_district_to_address' ), 10, 2 );
		add_filter( 'woocommerce_localisation_address_formats', array( __CLASS__, 'custom_pe_address_format' ) );
		add_filter( 'woocommerce_formatted_address_replacements', array( __CLASS__, 'custom_address_replacements' ), 10, 2 );
		add_action( 'woocommerce_admin_order_data_after_billing_address', array( __CLASS__, 'admin_billing_district_display' ), 10, 1 );
		add_action( 'woocommerce_admin_order_data_after_shipping_address', array( __CLASS__, 'admin_shipping_district_display' ), 10, 1 );
		add_filter( 'woocommerce_checkout_get_value', array( __CLASS__, 'checkout_district_field_value' ), 10, 2 );
		add_filter( 'woocommerce_customer_meta_fields', array( __CLASS__, 'add_district_myaccount_fields' ) );
		add_filter( 'woocommerce_customer_meta_fields', array( __CLASS__, 'add_district_admin_user_fields' ) );
		add_filter( 'woocommerce_my_account_my_address_formatted_address', array( __CLASS__, 'my_account_district_display' ), 10, 3 );

		// Field persistence.
		add_action( 'woocommerce_after_checkout_form', array( __CLASS__, 'persist_district_fields_js' ) );
		add_filter( 'woocommerce_checkout_get_value', array( __CLASS__, 'persist_district_fields_php' ), 10, 2 );

		// Custom billing & shipping fields.
		add_filter( 'woocommerce_checkout_fields', array( __CLASS__, 'checkout_not_required_fields' ), 9999 );
		add_filter( 'woocommerce_checkout_fields', array( __CLASS__, 'add_shipping_phone_field' ) );
		add_filter( 'default_checkout_shipping_country', array( __CLASS__, 'change_default_checkout_country' ) );

		// My Account address edit fields (these hooks apply to both checkout AND My Account).
		add_filter( 'woocommerce_billing_fields', array( __CLASS__, 'add_myaccount_billing_fields' ), 20 );
		add_filter( 'woocommerce_shipping_fields', array( __CLASS__, 'add_myaccount_shipping_fields' ), 20 );
		add_action( 'woocommerce_customer_save_address', array( __CLASS__, 'save_myaccount_address_fields' ), 10, 2 );

		// Order review & totals.
		add_filter( 'woocommerce_update_order_review_fragments', array( __CLASS__, 'filter_wc_update_order_review_fragments' ), 10, 1 );
		add_filter( 'woocommerce_update_order_review_fragments', array( __CLASS__, 'depot_order_fragments_split_shipping' ), 10, 1 );

		// Product thumbnail in checkout.
		add_filter( 'woocommerce_cart_item_name', array( __CLASS__, 'product_thumbnail_in_checkout' ), 20, 3 );

		// Local pickup handling.
		add_filter( 'woocommerce_checkout_fields', array( __CLASS__, 'hide_local_pickup_method' ), 99999 );
		add_action( 'wp_head', array( __CLASS__, 'local_pickup_fields' ), 999 );

		// Custom behavior & spinners.
		add_action( 'wp_footer', array( __CLASS__, 'checkout_custom_behavior' ), 999 );

		// DNI Peru integration (conditional on checkout).
		if ( '1' === get_option( 'ultimate_checkout_dni_enabled' ) ) {
			add_filter( 'woocommerce_checkout_fields', array( __CLASS__, 'add_dni_checkout_fields' ), 5 );
			add_action( 'woocommerce_checkout_update_order_meta', array( __CLASS__, 'save_dni_order_meta' ) );
			add_action( 'woocommerce_checkout_update_user_meta', array( __CLASS__, 'save_dni_user_meta' ), 10, 2 );
			add_filter( 'woocommerce_checkout_get_value', array( __CLASS__, 'checkout_dni_field_value' ), 10, 2 );
			add_action( 'woocommerce_after_checkout_form', array( __CLASS__, 'persist_dni_fields_js' ) );
		}

		// DNI Admin display (always active to show data from past orders).
		add_action( 'woocommerce_admin_order_data_after_billing_address', array( __CLASS__, 'admin_billing_dni_display' ), 10, 1 );
		add_action( 'woocommerce_admin_order_data_after_shipping_address', array( __CLASS__, 'admin_shipping_dni_display' ), 10, 1 );
		add_filter( 'woocommerce_customer_meta_fields', array( __CLASS__, 'add_dni_admin_user_fields' ) );

		// AJAX handlers (always register, they check internally).
		add_action( 'wp_ajax_ultimate_checkout_dni_lookup', array( __CLASS__, 'ajax_dni_lookup' ) );
		add_action( 'wp_ajax_nopriv_ultimate_checkout_dni_lookup', array( __CLASS__, 'ajax_dni_lookup' ) );

		// AJAX Login.
		add_action( 'wp_ajax_wc_checkout_login', array( __CLASS__, 'wc_checkout_login' ) );
		add_action( 'wp_ajax_nopriv_wc_checkout_login', array( __CLASS__, 'wc_checkout_login' ) );
		add_action( 'wp_ajax_wc_checkout_validate_email_login', array( __CLASS__, 'wc_checkout_validate_email_login' ) );
		add_action( 'wp_ajax_nopriv_wc_checkout_validate_email_login', array( __CLASS__, 'wc_checkout_validate_email_login' ) );
	}

	/**
	 * Override WooCommerce template search to look inside the plugin.
	 *
	 * @param string $template Template path.
	 * @param string $template_name Template name.
	 * @param string $template_path Template path.
	 * @return string
	 */
	public static function locate_template( $template, $template_name, $template_path ) {
		// Only intercept checkout templates.
		if ( strpos( $template_name, 'checkout/' ) === 0 ) {
			$plugin_template = ULTIMATE_CHECKOUT_PATH . 'templates/' . $template_name;
			if ( file_exists( $plugin_template ) ) {
				return $plugin_template;
			}
		}
		return $template;
	}

	/**
	 * Setup hooks when on checkout page.
	 */
	public static function setup_checkout_hooks() {
		if ( ! function_exists( 'WC' ) || ! function_exists( 'is_checkout' ) ) {
			return;
		}

		if ( is_checkout() || wp_doing_ajax() ) {
			add_filter( 'woocommerce_checkout_fields', function( $fields ) {
				unset( $fields['billing']['billing_company'] );
				unset( $fields['shipping']['shipping_company'] );
				return $fields;
			} );

			// Open Shipping Address by Default.
			add_filter( 'woocommerce_ship_to_different_address_checked', '__return_true' );

			// Login form reposition.
			remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );

			// Coupon reposition.
			remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
			add_action( 'woocommerce_review_order_after_cart_contents', 'woocommerce_checkout_coupon_form', 10 );

			// Payment reposition.
			remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
			add_action( 'cultura_woocommerce_after_checkout_shipping', 'woocommerce_checkout_payment', 20 );

			// Before Pay Submit.
			add_action( 'woocommerce_review_order_before_submit', array( __CLASS__, 'checkout_before_order_submit' ), 20 );

			// Address 2 hide/show JS.
			add_action( 'woocommerce_after_checkout_form', array( __CLASS__, 'conditionally_hide_show_address2_field' ), 9999 );
		}
	}

	/**
	 * JS for Address 2.
	 */
	public static function conditionally_hide_show_address2_field() {
		wc_enqueue_js( "
			jQuery('input#checkbox_address_2').change(function(){
				if (! this.checked) {
					jQuery('#shipping_address_2_field').fadeOut();
					jQuery('#shipping_address_2_field input').val('');         
				} else {
					jQuery('#shipping_address_2_field').fadeIn();
				}
			}).change();
		" );
	}

	/**
	 * Reorder fields.
	 *
	 * @param array $address_fields Address fields.
	 * @return array
	 */
	public static function reorder_checkout_fields( $address_fields ) {
		if ( isset( $address_fields['address_1'] ) ) { $address_fields['address_1']['priority'] = 40; }
		if ( isset( $address_fields['country'] ) ) { $address_fields['country']['priority'] = 60; }
		if ( isset( $address_fields['state'] ) ) { $address_fields['state']['priority'] = 80; }
		if ( isset( $address_fields['city'] ) ) { $address_fields['city']['priority'] = 90; }
		return $address_fields;
	}

	/**
	 * Custom override checkout fields.
	 *
	 * @param array $fields Checkout fields.
	 * @return array
	 */
	public static function custom_override_checkout_fields( $fields ) {
		unset( $fields['billing']['billing_address_2'] );
		unset( $fields['billing']['billing_postcode'] );
		unset( $fields['shipping']['shipping_address_2'] );
		unset( $fields['shipping']['shipping_postcode'] );
		return $fields;
	}

	/**
	 * Custom override address labels.
	 *
	 * @param array $address_fields Address fields.
	 * @return array
	 */
	public static function custom_override_address_fields( $address_fields ) {
		if ( isset( $address_fields['state'] ) ) { $address_fields['state']['label'] = 'Departamento'; }
		if ( isset( $address_fields['city'] ) ) { $address_fields['city']['label'] = 'Provincia'; }
		return $address_fields;
	}

	/**
	 * Add District field.
	 *
	 * @param array $fields Checkout fields.
	 * @return array
	 */
	public static function add_district_checkout_field( $fields ) {
		$fields['billing']['billing_district'] = array(
			'label'        => __( 'Distrito', 'ultimate-checkout' ),
			'required'     => true,
			'class'        => array( 'form-row-wide' ),
			'priority'     => 95,
			'autocomplete' => 'address-level2',
		);

		$fields['shipping']['shipping_district'] = array(
			'label'        => __( 'Distrito', 'ultimate-checkout' ),
			'required'     => true,
			'class'        => array( 'form-row-wide' ),
			'priority'     => 95,
			'autocomplete' => 'address-level2',
		);
		return $fields;
	}

	/**
	 * Save district user meta.
	 *
	 * @param int   $customer_id Customer ID.
	 * @param array $posted Posted data.
	 */
	public static function save_district_user_meta( $customer_id, $posted ) {
		if ( isset( $_POST['billing_district'] ) ) {
			update_user_meta( $customer_id, 'billing_district', sanitize_text_field( $_POST['billing_district'] ) );
		}
		if ( isset( $_POST['shipping_district'] ) ) {
			update_user_meta( $customer_id, 'shipping_district', sanitize_text_field( $_POST['shipping_district'] ) );
		}
	}

	/**
	 * Save district order meta.
	 *
	 * @param int $order_id Order ID.
	 */
	public static function save_district_order_meta( $order_id ) {
		if ( isset( $_POST['billing_district'] ) ) {
			update_post_meta( $order_id, '_billing_district', sanitize_text_field( $_POST['billing_district'] ) );
		}
		if ( isset( $_POST['shipping_district'] ) ) {
			update_post_meta( $order_id, '_shipping_district', sanitize_text_field( $_POST['shipping_district'] ) );
		}
	}

	/**
	 * Add billing district to address.
	 *
	 * @param array    $address Formatted address.
	 * @param WC_Order $order Order instance.
	 * @return array
	 */
	public static function add_billing_district_to_address( $address, $order ) {
		$address['district'] = get_post_meta( $order->get_id(), '_billing_district', true );
		return $address;
	}

	/**
	 * Add shipping district to address.
	 *
	 * @param array    $address Formatted address.
	 * @param WC_Order $order Order instance.
	 * @return array
	 */
	public static function add_shipping_district_to_address( $address, $order ) {
		$address['district'] = get_post_meta( $order->get_id(), '_shipping_district', true );
		return $address;
	}

	/**
	 * PE address format.
	 *
	 * @param array $formats Address formats.
	 * @return array
	 */
	public static function custom_pe_address_format( $formats ) {
		$formats['PE'] = "{name}\n{company}\n{address_1}\n{address_2}\n{district}\n{city}\n{state}\n{country}\n{postcode}";
		return $formats;
	}

	/**
	 * Address replacements.
	 *
	 * @param array $replacements Replacements.
	 * @param array $args Arguments.
	 * @return array
	 */
	public static function custom_address_replacements( $replacements, $args ) {
		$replacements['{district}'] = isset( $args['district'] ) ? $args['district'] : '';
		return $replacements;
	}

	/**
	 * Display district in admin billing.
	 *
	 * @param WC_Order $order Order.
	 */
	public static function admin_billing_district_display( $order ) {
		$district = get_post_meta( $order->get_id(), '_billing_district', true );
		if ( $district ) {
			echo '<p><strong>' . esc_html__( 'Distrito', 'ultimate-checkout' ) . ':</strong> ' . esc_html( $district ) . '</p>';
		}
	}

	/**
	 * Display district in admin shipping.
	 *
	 * @param WC_Order $order Order.
	 */
	public static function admin_shipping_district_display( $order ) {
		$district = get_post_meta( $order->get_id(), '_shipping_district', true );
		if ( $district ) {
			echo '<p><strong>' . esc_html__( 'Distrito', 'ultimate-checkout' ) . ':</strong> ' . esc_html( $district ) . '</p>';
		}
	}

	/**
	 * Autocomplete get value.
	 *
	 * @param mixed  $input Input value.
	 * @param string $key Field key.
	 * @return mixed
	 */
	public static function checkout_district_field_value( $input, $key ) {
		if ( is_user_logged_in() ) {
			$user_id = get_current_user_id();
			if ( 'billing_district' === $key ) {
				return get_user_meta( $user_id, 'billing_district', true );
			}
			if ( 'shipping_district' === $key ) {
				return get_user_meta( $user_id, 'shipping_district', true );
			}
		}
		return $input;
	}

	/**
	 * Add district to My Account.
	 *
	 * @param array $fields Fields.
	 * @return array
	 */
	public static function add_district_myaccount_fields( $fields ) {
		$fields['billing']['billing_district'] = array(
			'label'    => __( 'Distrito', 'ultimate-checkout' ),
			'required' => true,
			'class'    => array( 'form-row-wide' ),
		);
		$fields['shipping']['shipping_district'] = array(
			'label'    => __( 'Distrito', 'ultimate-checkout' ),
			'required' => true,
			'class'    => array( 'form-row-wide' ),
		);
		return $fields;
	}

	/**
	 * Add district to admin user fields.
	 *
	 * @param array $fields Fields.
	 * @return array
	 */
	public static function add_district_admin_user_fields( $fields ) {
		$fields['billing']['fields']['billing_district'] = array(
			'label'       => __( 'Distrito', 'ultimate-checkout' ),
			'description' => '',
		);
		$fields['shipping']['fields']['shipping_district'] = array(
			'label'       => __( 'Distrito', 'ultimate-checkout' ),
			'description' => '',
		);
		return $fields;
	}

	/**
	 * Display district in customer my account.
	 *
	 * @param array  $address Address.
	 * @param int    $customer_id Customer ID.
	 * @param string $name Type.
	 * @return array
	 */
	public static function my_account_district_display( $address, $customer_id, $name ) {
		$district = get_user_meta( $customer_id, $name . '_district', true );
		if ( $district ) {
			$address['district'] = $district;
		}
		return $address;
	}

	/**
	 * Persist district fields PHP.
	 *
	 * @param mixed  $value Value.
	 * @param string $input Input key.
	 * @return mixed
	 */
	public static function persist_district_fields_php( $value, $input ) {
		$district_fields = array( 'billing_district', 'shipping_district' );
		if ( in_array( $input, $district_fields, true ) ) {
			if ( isset( $_POST[ $input ] ) ) {
				return sanitize_text_field( wp_unslash( $_POST[ $input ] ) );
			}
			if ( is_user_logged_in() && empty( $_POST ) ) {
				$user_id = get_current_user_id();
				return get_user_meta( $user_id, $input, true );
			}
		}
		return $value;
	}

	/**
	 * Persist district fields JS.
	 */
	public static function persist_district_fields_js() {
		?>
		<script type="text/javascript">
		jQuery(document).ready(function($) {
			function saveDistrictFields() {
				sessionStorage.setItem('billing_district', $('#billing_district').val());
				sessionStorage.setItem('shipping_district', $('#shipping_district').val());
			}
			if (sessionStorage.getItem('billing_district')) {
				$('#billing_district').val(sessionStorage.getItem('billing_district'));
			}
			if (sessionStorage.getItem('shipping_district')) {
				$('#shipping_district').val(sessionStorage.getItem('shipping_district'));
			}
			$('#billing_district, #shipping_district').on('change input', saveDistrictFields);
			window.addEventListener('beforeunload', saveDistrictFields);
		});
		</script>
		<?php
	}

	/**
	 * Custom billing & shipping required fields.
	 *
	 * @param array $fields Fields.
	 * @return array
	 */
	public static function checkout_not_required_fields( $fields ) {
		$fields['billing']['billing_email'] = array(
			'type'     => 'hidden',
			'required' => false,
		);
		$fields['billing']['billing_phone']['required'] = true;
		$fields['billing']['billing_phone']['label']    = __( 'Teléfono', 'ultimate-checkout' );
		return $fields;
	}

	/**
	 * Add shipping phone.
	 *
	 * @param array $fields Fields.
	 * @return array
	 */
	public static function add_shipping_phone_field( $fields ) {
		$fields['shipping']['shipping_phone'] = array(
			'label'       => __( 'Teléfono', 'ultimate-checkout' ),
			'placeholder' => _x( 'Escribe tu teléfono', 'placeholder', 'ultimate-checkout' ),
			'required'    => true,
			'class'       => array( 'form-row-wide' ),
			'clear'       => true,
			'priority'    => 100,
		);
		return $fields;
	}

	/**
	 * Change default country.
	 *
	 * @return string
	 */
	public static function change_default_checkout_country() {
		return 'PE';
	}

	/**
	 * Update order review fragments total.
	 *
	 * @param array $fragments Fragments.
	 * @return array
	 */
	public static function filter_wc_update_order_review_fragments( $fragments ) {
		ob_start();
		?>
		<span class="total_order_review"><?php wc_cart_totals_order_total_html(); ?></span>
		<?php
		$fragments['span.total_order_review'] = ob_get_clean();
		return $fragments;
	}

	/**
	 * Shipping split fragment.
	 *
	 * @param array $order_fragments Fragments.
	 * @return array
	 */
	public static function depot_order_fragments_split_shipping( $order_fragments ) {
		ob_start();
		self::depot_woocommerce_order_review_shipping_split();
		$order_fragments['.cultura-depot-checkout-review-shipping-table'] = ob_get_clean();
		return $order_fragments;
	}

	/**
	 * Helper for split shipping.
	 */
	public static function depot_woocommerce_order_review_shipping_split() {
		wc_get_template( 'checkout/shipping-order-review.php', array( 'checkout' => WC()->checkout() ) );
	}

	/**
	 * Hide local pickup method in fields.
	 *
	 * @param array $fields Fields.
	 * @return array
	 */
	public static function hide_local_pickup_method( $fields ) {
		$shipping_method_pickup      = 'local_pickup:10';
		$hide_shipping_fields_pickup = array( 'shipping_first_name', 'shipping_last_name', 'shipping_address_1', 'shipping_city', 'shipping_state', 'shipping_country', 'shipping_phone', 'shipping_district', 'shipping_dni' );

		if ( WC()->session && WC()->session->get( 'chosen_shipping_methods' ) ) {
			$chosen_methods_pickup  = WC()->session->get( 'chosen_shipping_methods' );
			$chosen_shipping_pickup = $chosen_methods_pickup[0];

			foreach ( $hide_shipping_fields_pickup as $field ) {
				if ( $chosen_shipping_pickup === $shipping_method_pickup ) {
					$fields['shipping'][ $field ]['required'] = false;
				}
			}
		}
		return $fields;
	}

	/**
	 * Local pickup JS in head.
	 */
	public static function local_pickup_fields() {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
			return;
		}
		?>
		<style>
			.hide_pickup {display: none!important;}
		</style>
		<script>
		jQuery( function( $ ) {
			function toggleLocalPickupOptions() {
				var isDelivery = $('#delivery-ship').is(':checked');
				$('li:has(input[value*="local_pickup"])').toggle(!isDelivery);
				if (isDelivery) {
					$('input[value*="local_pickup"]').prop('checked', false).trigger('change');
				}
			}
			if ( typeof woocommerce_params === 'undefined' ) {
				return false;
			}
			$(document).on( 'change', '#shipping_method input[type="radio"]', function() {
				$('.billing-dynamic_pickup').toggleClass('hide_pickup', this.value == 'local_pickup:10');
			});
			$(document).on('change', 'input[name="delivery-option"]', function() {
				if ($('#delivery-ship').is(':checked')) {
					$('input[name^="shipping_method"]').not('[value*="local_pickup"]').first().prop('checked', true).trigger('change');
					toggleLocalPickupOptions();
				} else if ($('#delivery-pickup').is(':checked')) {
					$('input[value*="local_pickup"]').first().prop('checked', true).trigger('change');
				}
			});
			toggleLocalPickupOptions();
		});
		</script>
		<?php
	}

	/**
	 * Before order submit button.
	 */
	public static function checkout_before_order_submit() {
		?>
		<a id="" class="return-step-1-2 wooReturn" href="#"><?php esc_html_e( 'Volver atrás', 'ultimate-checkout' ); ?></a>
		<script>
			jQuery(function($){
				$('.return-step-1-2').click(function(e){
					e.preventDefault();
					if( $('#delivery-pickup').is(':checked') ){
						$('.step-1').css('display', 'block');
						$('.step-2').css('display', 'none');
						$('.step-3').css('display', 'none');  
					}else{
						$('.step-1').css('display', 'none');
						$('.step-2').css('display', 'block');
						$('.step-3').css('display', 'none');
					}
				});
			});
		</script>
		<?php
	}

	/**
	 * Product thumbnail in checkout.
	 *
	 * @param string $product_name Product name.
	 * @param array  $cart_item Cart item.
	 * @param string $cart_item_key Key.
	 * @return string
	 */
	public static function product_thumbnail_in_checkout( $product_name, $cart_item, $cart_item_key ) {
		if ( function_exists( 'is_checkout' ) && is_checkout() ) {
			$thumbnail    = $cart_item['data']->get_image( array( 60, 60 ) );
			$image_html   = '<div class="product-item-thumbnail"><span class="item-count">' . esc_html( $cart_item['quantity'] ) . '</span>' . $thumbnail . '</div> ';
			$product_name = $image_html . $product_name;
		}
		return $product_name;
	}

	/**
	 * Custom behavior & spinner on submit.
	 */
	public static function checkout_custom_behavior() {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
			return;
		}
		?>
		<script type="text/javascript">
		jQuery(document).ready(function($) {
			function handleCheckoutUpdate() {
				var scrollPos = $(window).scrollTop();
				$(document).trigger('checkout_update');
				$(document).one('updated_checkout', function() {
					$('html, body').stop(true).scrollTop(scrollPos);
				});
			}
			$('body').on('change', 'input[name^="shipping_address_"], input[name^="billing_address_"], #ship-to-different-address input, #shipping_state, #billing_state, #shipping_city, #billing_city, #shipping_district, #billing_district', function() {
				handleCheckoutUpdate();
			});
			const addressFields = [
				'shipping_address_1', 'billing_address_1',
				'shipping_state', 'billing_state',
				'shipping_city', 'billing_city',
				'shipping_district', 'billing_district'
			];
			addressFields.forEach(function(field) {
				const element = document.getElementById(field);
				if (element) {
					let observer = new MutationObserver(function(mutations) {
						handleCheckoutUpdate();
					});
					observer.observe(element, {
						attributes: true,
						attributeFilter: ['value']
					});
				}
			});
			$('form.woocommerce-checkout').on('submit', function() {
				$('#place_order').addClass('processing');
			});
			$(document).ajaxComplete(function(event, xhr, settings) {
				if (settings.url.indexOf('checkout') !== -1 && $('.woocommerce-error').length) {
					$('#place_order').removeClass('processing');
				}
			});
			$(document).on('checkout_error', function() {
				$('#place_order').removeClass('processing');
			});
			$.fn.scrollView = function() { return this; };
		});
		</script>
		<style>
		#place_order.processing {
			opacity: 0.7;
			cursor: not-allowed !important;
			position: relative;
		}
		#place_order.processing:after {
			content: "";
			display: inline-block;
			width: 18px;
			height: 18px;
			margin-left: 10px;
			vertical-align: middle;
			border: 2px solid #fff;
			border-top-color: transparent;
			border-radius: 50%;
			animation: spin 0.75s linear infinite;
		}
		@keyframes spin {
			to { transform: rotate(360deg); }
		}
		</style>
		<?php
	}

	/**
	 * AJAX Login handler.
	 */
	public static function wc_checkout_login() {
		$info     = array();
		$username = isset( $_POST['email'] ) ? sanitize_text_field( wp_unslash( $_POST['email'] ) ) : '';
		if ( is_email( $username ) ) {
			$user = get_user_by( 'email', $username );
			if ( ! $user ) {
				echo wp_json_encode( array( 'loggedin' => false, 'message' => __( 'Wrong email or password.', 'ultimate-checkout' ) ) );
				wp_die();
			}
			$username = $user->user_login;
		}

		$info['user_login']    = $username;
		$info['user_password'] = isset( $_POST['password'] ) ? wp_unslash( $_POST['password'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$info['remember']      = true;

		$user_signon = wp_signon( $info, false );
		if ( is_wp_error( $user_signon ) ) {
			echo wp_json_encode( array( 'loggedin' => false, 'redirect' => false, 'message' => __( 'Wrong email or password.', 'ultimate-checkout' ) ) );
		} else {
			echo wp_json_encode( array( 'loggedin' => true, 'redirect' => wc_get_checkout_url(), 'message' => __( 'Login successful, redirecting...', 'ultimate-checkout' ) ) );
		}
		wp_die();
	}

	/**
	 * AJAX validate email handler.
	 */
	public static function wc_checkout_validate_email_login() {
		$username = isset( $_POST['email'] ) ? sanitize_text_field( wp_unslash( $_POST['email'] ) ) : '';
		if ( is_email( $username ) ) {
			$user = get_user_by( 'email', $username );
		} else {
			$user = get_user_by( 'login', $username );
		}
		if ( $user ) {
			echo wp_json_encode( array( 'user_exists' => true ) );
		} else {
			echo wp_json_encode( array( 'user_exists' => false ) );
		}
		exit;
	}

	// =========================================================================
	// MY ACCOUNT ADDRESS EDIT FIELDS
	// =========================================================================

	/**
	 * Add custom billing fields for My Account address edit.
	 *
	 * @param array $fields Billing fields.
	 * @return array
	 */
	public static function add_myaccount_billing_fields( $fields ) {
		$fields['billing_district'] = array(
			'label'        => __( 'Distrito', 'ultimate-checkout' ),
			'required'     => true,
			'class'        => array( 'form-row-wide' ),
			'priority'     => 95,
			'autocomplete' => 'address-level2',
		);

		if ( '1' === get_option( 'ultimate_checkout_dni_enabled' ) ) {
			$fields['billing_dni'] = array(
				'label'       => __( 'DNI', 'ultimate-checkout' ),
				'placeholder' => __( 'Número de DNI', 'ultimate-checkout' ),
				'required'    => true,
				'class'       => array( 'form-row-wide' ),
				'priority'    => 1,
				'maxlength'   => 8,
				'custom_attributes' => array(
					'pattern'     => '[0-9]{8}',
					'inputmode'   => 'numeric',
					'maxlength'   => '8',
				),
			);
		}

		// Ocultar País (solo se vende en Perú) y Código Postal.
		$selling_countries = WC()->countries->get_allowed_countries();
		if ( count( $selling_countries ) <= 1 ) {
			unset( $fields['billing_country'] );
		}
		unset( $fields['billing_postcode'] );

		return $fields;
	}

	/**
	 * Add custom shipping fields for My Account address edit.
	 *
	 * @param array $fields Shipping fields.
	 * @return array
	 */
	public static function add_myaccount_shipping_fields( $fields ) {
		$fields['shipping_district'] = array(
			'label'        => __( 'Distrito', 'ultimate-checkout' ),
			'required'     => true,
			'class'        => array( 'form-row-wide' ),
			'priority'     => 95,
			'autocomplete' => 'address-level2',
		);

		$fields['shipping_phone'] = array(
			'label'       => __( 'Teléfono', 'ultimate-checkout' ),
			'placeholder' => _x( 'Escribe tu teléfono', 'placeholder', 'ultimate-checkout' ),
			'required'    => true,
			'class'       => array( 'form-row-wide' ),
			'priority'    => 100,
		);

		if ( '1' === get_option( 'ultimate_checkout_dni_enabled' ) ) {
			$fields['shipping_dni'] = array(
				'label'       => __( 'DNI', 'ultimate-checkout' ),
				'placeholder' => __( 'Número de DNI', 'ultimate-checkout' ),
				'required'    => true,
				'class'       => array( 'form-row-wide' ),
				'priority'    => 1,
				'maxlength'   => 8,
				'custom_attributes' => array(
					'pattern'     => '[0-9]{8}',
					'inputmode'   => 'numeric',
					'maxlength'   => '8',
				),
			);
		}

		// Ocultar País (solo se vende en Perú) y Código Postal.
		$selling_countries = WC()->countries->get_allowed_countries();
		if ( count( $selling_countries ) <= 1 ) {
			unset( $fields['shipping_country'] );
		}
		unset( $fields['shipping_postcode'] );

		return $fields;
	}

	/**
	 * Save custom fields when user updates address in My Account.
	 *
	 * @param int    $user_id User ID.
	 * @param string $address_type 'billing' or 'shipping'.
	 */
	public static function save_myaccount_address_fields( $user_id, $address_type ) {
		$custom_fields = array( 'district', 'dni', 'fecha_nacimiento', 'genero' );

		if ( 'shipping' === $address_type ) {
			$custom_fields[] = 'phone';
		}

		foreach ( $custom_fields as $field ) {
			$key = $address_type . '_' . $field;
			if ( isset( $_POST[ $key ] ) ) {
				update_user_meta( $user_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
			}
		}
	}

	// =========================================================================
	// DNI PERU INTEGRATION
	// =========================================================================

	/**
	 * Add DNI fields to checkout.
	 *
	 * @param array $fields Checkout fields.
	 * @return array
	 */
	public static function add_dni_checkout_fields( $fields ) {
		$fields['shipping']['shipping_dni'] = array(
			'label'       => __( 'DNI', 'ultimate-checkout' ),
			'placeholder' => __( 'Número de DNI', 'ultimate-checkout' ),
			'required'    => true,
			'class'       => array( 'form-row-wide', 'dni-field' ),
			'priority'    => 1,
			'maxlength'   => 8,
			'custom_attributes' => array(
				'pattern'     => '[0-9]{8}',
				'inputmode'   => 'numeric',
				'maxlength'   => '8',
			),
		);
		$fields['shipping']['shipping_fecha_nacimiento'] = array(
			'type'     => 'hidden',
			'label'    => '',
			'required' => false,
			'class'    => array( 'form-row-wide', 'hidden-field' ),
			'priority' => 2,
		);
		$fields['shipping']['shipping_genero'] = array(
			'type'     => 'hidden',
			'label'    => '',
			'required' => false,
			'class'    => array( 'form-row-wide', 'hidden-field' ),
			'priority' => 3,
		);

		$fields['billing']['billing_dni'] = array(
			'label'       => __( 'DNI', 'ultimate-checkout' ),
			'placeholder' => __( 'Número de DNI', 'ultimate-checkout' ),
			'required'    => true,
			'class'       => array( 'form-row-wide', 'dni-field' ),
			'priority'    => 1,
			'maxlength'   => 8,
			'custom_attributes' => array(
				'pattern'     => '[0-9]{8}',
				'inputmode'   => 'numeric',
				'maxlength'   => '8',
			),
		);
		$fields['billing']['billing_fecha_nacimiento'] = array(
			'type'     => 'hidden',
			'label'    => '',
			'required' => false,
			'class'    => array( 'form-row-wide', 'hidden-field' ),
			'priority' => 2,
		);
		$fields['billing']['billing_genero'] = array(
			'type'     => 'hidden',
			'label'    => '',
			'required' => false,
			'class'    => array( 'form-row-wide', 'hidden-field' ),
			'priority' => 3,
		);

		return $fields;
	}

	/**
	 * AJAX proxy for DNI lookup via PeruDevs API.
	 */
	public static function ajax_dni_lookup() {
		$dni = isset( $_POST['dni'] ) ? sanitize_text_field( wp_unslash( $_POST['dni'] ) ) : '';

		if ( strlen( $dni ) !== 8 || ! ctype_digit( $dni ) ) {
			wp_send_json_error( array( 'message' => __( 'DNI inválido. Debe tener 8 dígitos.', 'ultimate-checkout' ) ) );
		}

		$api_key = Ultimate_Checkout_Settings::get_option( 'ultimate_checkout_perudevs_api_key' );
		if ( empty( $api_key ) ) {
			wp_send_json_error( array( 'message' => __( 'API Key de PeruDevs no configurada.', 'ultimate-checkout' ) ) );
		}

		$url = add_query_arg( array(
			'document' => $dni,
			'key'      => $api_key,
		), 'https://api.perudevs.com/api/v1/dni/complete' );

		$response = wp_remote_get( $url, array( 'timeout' => 10 ) );

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( array( 'message' => __( 'Error de conexión con el servicio de DNI.', 'ultimate-checkout' ) ) );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( ! empty( $body['estado'] ) && true === $body['estado'] && ! empty( $body['resultado'] ) ) {
			wp_send_json_success( $body['resultado'] );
		} else {
			$msg = ! empty( $body['mensaje'] ) ? $body['mensaje'] : __( 'No se encontraron datos para este DNI.', 'ultimate-checkout' );
			wp_send_json_error( array( 'message' => $msg ) );
		}
	}

	/**
	 * Save DNI fields to order meta.
	 *
	 * @param int $order_id Order ID.
	 */
	public static function save_dni_order_meta( $order_id ) {
		$dni_fields = array(
			'shipping_dni', 'shipping_fecha_nacimiento', 'shipping_genero',
			'billing_dni', 'billing_fecha_nacimiento', 'billing_genero',
		);
		foreach ( $dni_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_post_meta( $order_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
			}
		}
	}

	/**
	 * Save DNI fields to user meta.
	 *
	 * @param int   $customer_id Customer ID.
	 * @param array $posted Posted data.
	 */
	public static function save_dni_user_meta( $customer_id, $posted ) {
		$dni_fields = array(
			'shipping_dni', 'shipping_fecha_nacimiento', 'shipping_genero',
			'billing_dni', 'billing_fecha_nacimiento', 'billing_genero',
		);
		foreach ( $dni_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_user_meta( $customer_id, $field, sanitize_text_field( $_POST[ $field ] ) );
			}
		}
	}

	/**
	 * Pre-fill DNI fields from user meta for logged-in users.
	 *
	 * @param mixed  $input Input value.
	 * @param string $key Field key.
	 * @return mixed
	 */
	public static function checkout_dni_field_value( $input, $key ) {
		$dni_fields = array(
			'shipping_dni', 'shipping_fecha_nacimiento', 'shipping_genero',
			'billing_dni', 'billing_fecha_nacimiento', 'billing_genero',
		);
		if ( in_array( $key, $dni_fields, true ) && is_user_logged_in() ) {
			$val = get_user_meta( get_current_user_id(), $key, true );
			if ( ! empty( $val ) ) {
				return $val;
			}
		}
		return $input;
	}

	/**
	 * Persist DNI fields via sessionStorage JS.
	 */
	public static function persist_dni_fields_js() {
		?>
		<script type="text/javascript">
		jQuery(document).ready(function($) {
			var dniFields = [
				'shipping_dni', 'shipping_fecha_nacimiento', 'shipping_genero',
				'billing_dni', 'billing_fecha_nacimiento', 'billing_genero'
			];
			function saveDniFields() {
				dniFields.forEach(function(f) {
					var el = document.getElementById(f);
					if (el && el.value) {
						sessionStorage.setItem(f, el.value);
					}
				});
			}
			// Restore on load.
			dniFields.forEach(function(f) {
				var stored = sessionStorage.getItem(f);
				if (stored) {
					var el = document.getElementById(f);
					if (el && !el.value) {
						el.value = stored;
					}
				}
			});
			// Save on change.
			dniFields.forEach(function(f) {
				$('#' + f).on('change input', saveDniFields);
			});
			window.addEventListener('beforeunload', saveDniFields);
		});
		</script>
		<?php
	}

	/**
	 * Display DNI in admin billing.
	 *
	 * @param WC_Order $order Order.
	 */
	public static function admin_billing_dni_display( $order ) {
		$dni    = get_post_meta( $order->get_id(), '_billing_dni', true );
		$fecha  = get_post_meta( $order->get_id(), '_billing_fecha_nacimiento', true );
		$genero = get_post_meta( $order->get_id(), '_billing_genero', true );
		if ( $dni ) {
			echo '<p><strong>' . esc_html__( 'DNI', 'ultimate-checkout' ) . ':</strong> ' . esc_html( $dni ) . '</p>';
		}
		if ( $fecha ) {
			echo '<p><strong>' . esc_html__( 'Fecha de Nacimiento', 'ultimate-checkout' ) . ':</strong> ' . esc_html( $fecha ) . '</p>';
		}
		if ( $genero ) {
			$genero_label = ( 'M' === strtoupper( $genero ) ) ? __( 'Mujer', 'ultimate-checkout' ) : __( 'Hombre', 'ultimate-checkout' );
			echo '<p><strong>' . esc_html__( 'Género', 'ultimate-checkout' ) . ':</strong> ' . esc_html( $genero_label ) . '</p>';
		}
	}

	/**
	 * Display DNI in admin shipping.
	 *
	 * @param WC_Order $order Order.
	 */
	public static function admin_shipping_dni_display( $order ) {
		$dni    = get_post_meta( $order->get_id(), '_shipping_dni', true );
		$fecha  = get_post_meta( $order->get_id(), '_shipping_fecha_nacimiento', true );
		$genero = get_post_meta( $order->get_id(), '_shipping_genero', true );
		if ( $dni ) {
			echo '<p><strong>' . esc_html__( 'DNI', 'ultimate-checkout' ) . ':</strong> ' . esc_html( $dni ) . '</p>';
		}
		if ( $fecha ) {
			echo '<p><strong>' . esc_html__( 'Fecha de Nacimiento', 'ultimate-checkout' ) . ':</strong> ' . esc_html( $fecha ) . '</p>';
		}
		if ( $genero ) {
			$genero_label = ( 'M' === strtoupper( $genero ) ) ? __( 'Mujer', 'ultimate-checkout' ) : __( 'Hombre', 'ultimate-checkout' );
			echo '<p><strong>' . esc_html__( 'Género', 'ultimate-checkout' ) . ':</strong> ' . esc_html( $genero_label ) . '</p>';
		}
	}

	/**
	 * Add DNI fields to WP Admin user profile.
	 *
	 * @param array $fields Customer meta fields.
	 * @return array
	 */
	public static function add_dni_admin_user_fields( $fields ) {
		$fields['billing']['fields']['billing_dni'] = array(
			'label'       => __( 'DNI', 'ultimate-checkout' ),
			'description' => '',
		);
		$fields['billing']['fields']['billing_fecha_nacimiento'] = array(
			'label'       => __( 'Fecha de Nacimiento', 'ultimate-checkout' ),
			'description' => '',
		);
		$fields['billing']['fields']['billing_genero'] = array(
			'label'       => __( 'Género', 'ultimate-checkout' ),
			'description' => '',
		);
		$fields['shipping']['fields']['shipping_dni'] = array(
			'label'       => __( 'DNI', 'ultimate-checkout' ),
			'description' => '',
		);
		$fields['shipping']['fields']['shipping_fecha_nacimiento'] = array(
			'label'       => __( 'Fecha de Nacimiento', 'ultimate-checkout' ),
			'description' => '',
		);
		$fields['shipping']['fields']['shipping_genero'] = array(
			'label'       => __( 'Género', 'ultimate-checkout' ),
			'description' => '',
		);
		return $fields;
	}
}
