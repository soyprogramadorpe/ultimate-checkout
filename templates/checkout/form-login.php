<?php
/**
 * Checkout login form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( is_user_logged_in() ) {
	return;
}

$spinner_svg = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="animation: spin 1s linear infinite;"><path d="M12 2V6M12 18V22M6 12H2M22 12H18M19.0711 4.92893L16.2426 7.75736M7.75736 16.2426L4.92893 19.0711M4.92893 4.92893L7.75736 7.75736M16.2426 16.2426L19.0711 19.0711" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>
<div class="woocommerce-form woocommerce-form-login login">

	<?php do_action( 'woocommerce_login_form_start' ); ?>

    <h3><?php esc_html_e( 'Información de Contacto', 'ultimate-checkout' ); ?></h3>
	<?php //echo ( $message ) ? wpautop( wptexturize( $message ) ) : ''; // @codingStandardsIgnoreLine ?>
	<span>
	<?php echo esc_html__( '¿Ya te encuentras registrado?', 'ultimate-checkout' ); ?>
	<a id="open-login-slide" href="#"><?php echo esc_html__( 'Inicie sesión ahora.', 'ultimate-checkout' ); ?></a>
	</span>

	<p class="form-row form-row-first form-row-email validate-required validate-email">
		<label for="username"><?php esc_html_e( 'Email address', 'woocommerce' ); ?>&nbsp;<span class="required">*</span></label>
		<input type="email" class="input-text" name="username" id="username" autocomplete="email" />
		<span class="spinner" style="display:none;"><?php echo $spinner_svg; ?></span>
	</p>

	<div id="slide-login" style="display:none;">
		<p class="form-row form-row-last form-row-passowrd">
			<label for="password"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required">*</span></label>
			<input class="input-text" type="password" name="password" id="password" autocomplete="current-password" />
		</p>
		<div class="clear"></div>

		<?php //do_action( 'woocommerce_login_form' ); ?>

		<p class="form-row form-row-button">
			<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
			<input type="hidden" name="redirect" value="" />
			<button type="button" class="woocommerce-button button woocommerce-form-login__submit" name="login" value="<?php esc_attr_e( 'Login', 'woocommerce' ); ?>"><?php esc_html_e( 'Login', 'woocommerce' ); ?></button>
			<span class="spinner" style="display:none;"><?php echo $spinner_svg; ?></span>
			<span class="message-login"></span>
		</p>
        <p class="forgot">
			<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( '¿Olvidaste tu contraseña?', 'ultimate-checkout' ); ?></a>
		</p>
	</div>
	<div class="clear"></div>
	<span class="msg_create"><?php echo esc_html__( 'Si no tiene una cuenta, crearemos una para usted.', 'ultimate-checkout' ); ?></span>

	<?php do_action( 'woocommerce_login_form_end' ); ?>

</div>
