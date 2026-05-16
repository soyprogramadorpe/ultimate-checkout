<?php
/**
 * Thankyou page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="thank-you" class="woocommerce-order">

	<?php
	if ( $order ) :

		do_action( 'woocommerce_before_thankyou', $order->get_id() );
		?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>

			<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed"><?php esc_html_e( 'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce' ); ?></p>

			<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions">
				<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="button pay"><?php esc_html_e( 'Pay', 'woocommerce' ); ?></a>
				<?php if ( is_user_logged_in() ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="button pay"><?php esc_html_e( 'My account', 'woocommerce' ); ?></a>
				<?php endif; ?>
			</p>

		<?php else : ?>

            <h1 class="title-confirmation"><?php esc_html_e( 'Pedido Recibido', 'ultimate-checkout' ); ?></h1>
            <p><?php echo wp_kses_post( sprintf( __( '¡Muchas Gracias, <strong>%s</strong>!', 'ultimate-checkout' ), $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ) ); ?>
			<br>
            <?php echo wp_kses_post( sprintf( __( 'Tu orden <strong>#%1$s</strong> de <strong>%2$s</strong> ha sido recibida.', 'ultimate-checkout' ), $order->get_order_number(), wc_format_datetime( $order->get_date_created() ) ) ); ?></p>

		<?php endif; ?>
        <div class="content-order-thankyou">
            <div class="content-col1-ty">
                <div class="order-detail-ty">
                    <h2><?php esc_html_e( 'Detalles del pedido', 'ultimate-checkout' ); ?></h2>
                    <?php 
                    $order_items           = $order->get_items( apply_filters( 'woocommerce_purchase_order_item_types', 'line_item' ) );
                    $show_purchase_note    = $order->has_status( apply_filters( 'woocommerce_purchase_note_order_statuses', array( 'completed', 'processing' ) ) );
                    $show_customer_details = is_user_logged_in() && $order->get_user_id() === get_current_user_id();        
                    
                    
                    foreach ( $order_items as $item_id => $item ) {
                        $product = $item->get_product();

                        $is_visible        = $product && $product->is_visible();
                        $product_permalink = apply_filters( 'woocommerce_order_item_permalink', $is_visible ? $product->get_permalink( $item ) : '', $item, $order );
                
                        $qty          = $item->get_quantity();
                        $refunded_qty = $order->get_qty_refunded_for_item( $item_id );
                        if ( $refunded_qty ) {
                            $qty_display = '<del>' . esc_html( $qty ) . '</del> <ins>' . esc_html( $qty - ( $refunded_qty * -1 ) ) . '</ins>';
                        } else {
                            $qty_display = esc_html( $qty );
                        }
                        ?>
                        <div class="order-item-detail-ty">
                            <?php
                            if( $product->get_image_id() > 0 && $is_visible ){
                                $product_image = $product->get_image( array(120, 120) );
                                echo '<figure>'.$product_image;
                                echo '</figure>';
                            }
                            echo '<div class="content-detail">';
                            echo wp_kses_post( apply_filters( 'woocommerce_order_item_name', $product_permalink ? sprintf( '<a href="%s">%s</a>', $product_permalink, $item->get_name() ) : $item->get_name(), $item, $is_visible ) );

                            echo apply_filters( 'woocommerce_order_item_quantity_html', ' <strong class="product-quantity">' . sprintf( '&times;&nbsp;%s', $qty_display ) . '</strong>', $item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            echo "<br>";
                            $sku = $product ? $product->get_sku() : '';
							echo '#' . $order->get_order_number();
							echo "<br>";
                            echo "Total: " . $order->get_formatted_line_subtotal( $item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            echo '</div>';
                            ?>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <?php
                $show_shipping = ! wc_ship_to_billing_address_only() && $order->needs_shipping_address();

                //if ($show_customer_details) { ?>
                    <div class="order-shipping-billing-ty">
                        <?php if ( $show_shipping ) : ?>
                        <div class="shipping-ty">
                            <h2><?php esc_html_e( 'Detalles de Envío', 'ultimate-checkout' ); ?></h2>
                            <address>
                                <?php echo wp_kses_post( $order->get_formatted_shipping_address( esc_html__( 'N/A', 'woocommerce' ) ) ); ?>

                                <?php if ( $order->get_shipping_phone() ) : ?>
                                    <p class="woocommerce-customer-details--phone"><?php echo esc_html( $order->get_shipping_phone() ); ?></p>
                                <?php endif; ?>
                            </address>
                        </div>
                        <?php endif; ?>
                        <div class="billing-ty">
                            <h2><?php esc_html_e( 'Detalles de Facturación', 'ultimate-checkout' ); ?></h2>
							<?php
							foreach ( $order->get_order_item_totals() as $key => $total ) {
								if ( esc_html( $total['label'] ) == 'Payment method:' ) {
								?>	
								<div class="row-summary" style="font-weight: 700;">
									<span><?php echo esc_html( $total['label'] ); ?> <?php echo wp_kses_post( $total['value'] ); ?></span>
								</div>
								<?php
								}
							}
							?>
                            <address>
                                <?php echo wp_kses_post( $order->get_formatted_billing_address( esc_html__( 'N/A', 'woocommerce' ) ) ); ?>

                                <?php if ( $order->get_billing_phone() ) : ?>
                                    <p class="woocommerce-customer-details--phone"><?php echo esc_html( $order->get_billing_phone() ); ?></p>
                                <?php endif; ?>

                                <?php if ( $order->get_billing_email() ) : ?>
                                    <p class="woocommerce-customer-details--email"><?php echo esc_html( $order->get_billing_email() ); ?></p>
                                <?php endif; ?>
                            </address>
                        </div>
                    </div>
                <?php
                //}
                ?>
            </div>
            <div class="content-col2-ty">
                <div class="order-summary-ty">
                    <h2><?php esc_html_e( 'Resumen de Pedido', 'ultimate-checkout' ); ?></h2>
                    <div class="inner-order-summary-ty">
                    <?php
                    foreach ( $order->get_order_item_totals() as $key => $total ) {
						if ( esc_html( $total['label'] ) == 'Total:' ) {
                        ?>
                        <div class="row-summary strong-black">
                            <div class="row-col1"><?php esc_html_e( 'Total', 'ultimate-checkout' ); ?></div>
                            <div class="row-col2"><?php echo wp_kses_post( $total['value'] ); ?></div>
                        </div>
                        <?php
						} else if ( esc_html( $total['label'] ) != 'Payment method:' ) {
						?>	
						<div class="row-summary">
                            <div class="row-col1"><?php echo esc_html( $total['label'] ); ?></div>
                            <div class="row-col2"><?php echo wp_kses_post( $total['value'] ); ?></div>
                        </div>
						<?php
						}
                    }
                    ?>
                    <?php if ( $order->get_customer_note() ) : ?>
                        <div class="row-summary">
                            <div class="row-col1"><?php esc_html_e( 'Note:', 'woocommerce' ); ?></div>
                            <div class="row-col2"><?php echo wp_kses_post( nl2br( wptexturize( $order->get_customer_note() ) ) ); ?></div>
                        </div>
                    <?php endif; ?>
                    </div>
                </div>
                <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn"><?php esc_html_e( 'Seguir Comprando', 'ultimate-checkout' ); ?></a>
            </div>
        </div>
        
		<?php //do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
		<?php //do_action( 'woocommerce_thankyou', $order->get_id() ); ?>

	<?php else : ?>

		<p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received"><?php echo apply_filters( 'woocommerce_thankyou_order_received_text', esc_html__( 'Thank you. Your order has been received.', 'woocommerce' ), null ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		
	<?php endif; ?>

</div>
