<?php
/**
 * Checkout billing information form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-billing.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 * @global WC_Checkout $checkout
 */

defined( 'ABSPATH' ) || exit;
?>

<h3><?php esc_html_e( 'Billing Address', 'woocommerce' ); ?></h3>
<ul class="radio-group rg-billing">
	<li class="radio-li radio-shipping active">
		<div class="radio-title-wrap">
			<label class="radio-label">
				<input type="radio" name="bill_to_different_address" id="billing_same_as_shipping_radio" value="same_as_shipping" class="" checked="checked">
				<span class="radio-title"><?php echo esc_html__( 'Use la misma que la dirección de envío', 'podologiamary' ); ?></span>
			</label>
		</div>
	</li>
	<li class="radio-li radio-billing">
		<!-- Remove option "Use a different billing address" -->
		<div class="radio-title-wrap">
			<label class="radio-label">
				<input type="radio" name="bill_to_different_address" id="shipping_dif_from_billing_radio" value="different_from_shipping" class="">
				<span class="radio-title"><?php echo esc_html__( 'Usa una dirección de facturación diferente', 'podologiamary' ); ?></span>
			</label>
		</div>

		<div id="billing-fields-container" class="radio-content woocommerce-billing-fields woocommerce-billing-fields__field-wrapper" style="display:none">
			<div class="woocommerce-billing-fields">
				
				<?php do_action( 'woocommerce_before_checkout_billing_form', $checkout ); ?>

				<div class="woocommerce-billing-fields__field-wrapper">
					<?php
					$fields = $checkout->get_checkout_fields( 'billing' );

					foreach ( $fields as $key => $field ) {
						woocommerce_form_field( $key, $field, $checkout->get_value( $key ) );
					}
					?>
				</div>

				<?php //do_action( 'woocommerce_after_checkout_billing_form', $checkout ); Removed - Moved to ?>
			</div>

			<?php //if ( ! is_user_logged_in() && $checkout->is_registration_enabled() ) : Removed - Moved to form-shipping.php ?>
			<?php //endif; ?>
		</div>
	</li>
</ul>

<script>
	jQuery(function($){
		//Billing Address
		$('input[type=radio][name=bill_to_different_address]').change(function() {
			if (this.value == 'same_as_shipping') {
				$('#billing-fields-container').slideUp('fast', function(){
					$('.radio-group li.radio-li').removeClass('active');
					$(this).parents('li.radio-li').addClass('active');
				});
			}else if (this.value == 'different_from_shipping') {
				$('#billing-fields-container').slideDown('fast', function(){
					$('.radio-group li.radio-li').removeClass('active');
					$(this).parents('li.radio-li').addClass('active');
				});
			}
		});
	});
</script>
