<?php
/**
 * Checkout coupon form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-coupon.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.8.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! wc_coupons_enabled() ) { // @codingStandardsIgnoreLine.
	return;
}
?>
<tr class="coupon_checkout">
	<td colspan="2">
		<a href="#" class="showcoupon"><?php echo esc_html__( 'Usa un cupón de descuento', 'woocommerce' ); ?></a>
		<div class="clear"></div>

		<div class="checkout_coupon woocommerce-form-coupon" style="display:none">
			<input type="text" name="coupon_code" class="input-text" placeholder="<?php esc_attr_e( 'Código de cupón', 'ultimate-checkout' ); ?>" id="coupon_code" value="" />
			<button type="button" id="apply_coupon_btn" class="button" name="apply_coupon" value="<?php esc_attr_e( 'Aplicar cupón', 'ultimate-checkout' ); ?>"><?php esc_html_e( 'Aplicar cupón', 'ultimate-checkout' ); ?></button>
		</div>
	</td>
</tr>
