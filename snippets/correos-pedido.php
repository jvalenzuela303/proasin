/** Mensajes claros en los correos al cliente según el estado del pedido. */
add_action( 'woocommerce_email_before_order_table', function ( $order, $sent_to_admin, $plain_text, $email ) {
	if ( $sent_to_admin || $plain_text || ! is_object( $email ) ) {
		return;
	}
	$retiro = false;
	foreach ( $order->get_shipping_methods() as $m ) {
		if ( false !== strpos( (string) $m->get_method_id(), 'pickup' ) ) {
			$retiro = true;
		}
	}
	$n = $order->get_order_number();
	switch ( $email->id ) {
		case 'customer_on_hold_order':
			$msg = 'Recibimos tu pedido N° ' . $n . '. Se confirma cuando recibimos tu transferencia: envía el comprobante a <a href="mailto:comprobante@puntoproasin.cl">comprobante@puntoproasin.cl</a> indicando tu número de pedido, o por WhatsApp al +56 9 4055 7677.';
			break;
		case 'customer_processing_order':
			$msg = '¡Confirmamos tu pago! Estamos preparando tu pedido N° ' . $n . '. ' . ( $retiro
				? 'Retíralo en Tome 0764, La Granja, de lunes a viernes de 8:00 a 18:30 hrs, indicando tu número de pedido.'
				: 'El despacho a domicilio (Región Metropolitana) se realiza dentro de 48 horas desde la confirmación del pago. Si no hay nadie para recibir, se reintenta la entrega.' );
			break;
		case 'customer_completed_order':
			$msg = 'Tu pedido N° ' . $n . ' está completado. ¡Gracias por comprar en PROASIN! Si algo no está bien, escríbenos por WhatsApp al +56 9 4055 7677. Cambios y devoluciones: <a href="' . esc_url( home_url( '/cambios-y-devoluciones/' ) ) . '">ver política</a>.';
			break;
		default:
			return;
	}
	echo '<p style="margin:0 0 16px">' . wp_kses_post( $msg ) . '</p>';
}, 10, 4 );

add_filter( 'woocommerce_email_footer_text', function () {
	return 'PROASIN · Tome 0764, La Granja · ventas@puntoproasin.cl · WhatsApp +56 9 4055 7677 · L–V 8:00–18:30';
} );
