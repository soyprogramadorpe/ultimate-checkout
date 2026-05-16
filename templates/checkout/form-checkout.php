<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}
?>

<?php if( is_user_logged_in() ){ 
    $current_user = wp_get_current_user(); ?>
    <input type="hidden" id="user_email_logged" value="<?php echo esc_attr( $current_user->user_email ); ?>">
<?php } ?>

<form name="checkout" method="post" class="checkout checkoutCols woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">
	<div class="col-flex">
		<?php if ( $checkout->get_checkout_fields() ) : ?>

			<div class="colCheckout firstCol" id="customer_details">
				<div class="col-1">
					<div class="step-1">
						<?php do_action( 'woocommerce_checkout_before_customer_details' ); //24/05/21 ?>
						<?php do_action( 'woocommerce_checkout_shipping' ); ?>
						<a id="return-cart" class="wooReturn" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Volver', 'ultimate-checkout' ); ?></a>
						<button type="button" class="go-step-2 woocommerce-button button"><?php esc_html_e( 'Continuar', 'ultimate-checkout' ); ?></button>
						<span style="display:none;" class="validate_continue"><?php esc_html_e( 'Por favor complete todos los campos obligatorios', 'ultimate-checkout' ); ?></span>
					</div>
				</div>

                <div class="col-2">
					<div class="step-2" style="display:none;">
						<?php //Payment ?>

						<div class="info-step info-contact">
                            <div class="row-info">
                                <div class="col-info"><?php esc_html_e( 'Contacto', 'ultimate-checkout' ); ?></div>
                                <div class="col-info col-contact"></div>
                                <div class="col-info"><a class="change-contact" href="#"><?php esc_html_e( 'Cambiar', 'ultimate-checkout' ); ?></a></div>
                            </div>
                            <div class="row-info">
                                <div class="col-info col-info-method"><?php esc_html_e( 'Envío a', 'ultimate-checkout' ); ?></div>
                                <div class="col-info col-ship-to"></div>
                                <div class="col-info"><a class="change-ship" href="#"><?php esc_html_e( 'Cambiar', 'ultimate-checkout' ); ?></a></div>
                            </div>
                        </div>

                        <h3><?php esc_html_e( 'Método de Envío', 'ultimate-checkout' ); ?></h3>
                        <?php wc_get_template( 'checkout/shipping-order-review.php' ); ?>
						
                        <a class="go-step-1 wooReturn" href="#"><?php esc_html_e( 'Volver atrás', 'ultimate-checkout' ); ?></a>
						<button type="button" class="go-step-3 woocommerce-button button"><?php esc_html_e( 'Continuar', 'ultimate-checkout' ); ?></button>
					</div>
				</div>

				<div class="col-3">
					<div class="step-3" style="display:none;">
						<?php //Payment ?>

						<div class="info-step info-contact">
                            <div class="row-info">
                                <div class="col-info"><?php esc_html_e( 'Contacto', 'ultimate-checkout' ); ?></div>
                                <div class="col-info col-contact"></div>
                                <div class="col-info"><a class="change-contact" href="#"><?php esc_html_e( 'Cambiar', 'ultimate-checkout' ); ?></a></div>
                            </div>
                            <div class="row-info row-ship-to">
                                <div class="col-info col-info-method"><?php esc_html_e( 'Envío a', 'ultimate-checkout' ); ?></div>
                                <div class="col-info col-ship-to"></div>
                                <div class="col-info"><a class="change-ship" href="#"><?php esc_html_e( 'Cambiar', 'ultimate-checkout' ); ?></a></div>
                            </div>
                            <div class="row-info row-method">
                                <div class="col-info col-info-method"><?php esc_html_e( 'Método', 'ultimate-checkout' ); ?></div>
                                <div class="col-info col-method"></div>
                                <div class="col-info"><a class="change-method" href="#"><?php esc_html_e( 'Cambiar', 'ultimate-checkout' ); ?></a></div>
                            </div>
                        </div>

						<?php 
						//27/09/21
						//Billing
						do_action( 'woocommerce_checkout_billing' ); //Added ?>
						<div class="woo_after_billing_form"><?php do_action( 'woocommerce_after_checkout_billing_form', $checkout ); //Code from form-billing.php ?></div>

						<div class="clear"></div>

						<?php do_action( 'woocommerce_checkout_after_customer_details' ); //24/05/21 ?>

						<div class="clear"></div>

						<?php do_action( 'cultura_woocommerce_after_checkout_shipping' ); //Added ?>
					</div>
				</div>
			</div>

		<?php endif; ?>
		

		<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
		
			<div class="colCheckout secondCol">
				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

				<div class="order_review_mobile">
					<a id="or_expand"><?php esc_html_e( 'Ver pedido.', 'ultimate-checkout' ); ?></a>
					<span class="total_order_review"><?php wc_cart_totals_order_total_html(); ?></span>
				</div>
				
				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php do_action( 'woocommerce_checkout_order_review' ); ?>
				</div>
			</div>

		<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
	</div>
</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
