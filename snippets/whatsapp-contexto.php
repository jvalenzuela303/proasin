/** Horario de atención por WhatsApp (lunes a viernes). Cambiar aquí si varía. */
function proasin_horario() {
	return array( 'dias' => array( 1, 2, 3, 4, 5 ), 'desde' => '08:00', 'hasta' => '18:30', 'texto' => 'L–V 8:00–18:30' );
}

/** true si ahora (hora de Chile) estamos dentro del horario. No considera feriados. */
function proasin_atendiendo() {
	$h   = proasin_horario();
	$now = new DateTime( 'now', new DateTimeZone( 'America/Santiago' ) );
	return in_array( (int) $now->format( 'N' ), $h['dias'], true ) && $now->format( 'H:i' ) >= $h['desde'] && $now->format( 'H:i' ) < $h['hasta'];
}

function proasin_wa_url( $text ) {
	return 'https://wa.me/56940557677?text=' . rawurlencode( $text );
}

/** Mensaje de WhatsApp según la página donde está el cliente. */
function proasin_wa_mensaje() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		$p = wc_get_product( get_queried_object_id() );
		if ( $p ) {
			return 'Hola, quiero consultar por: ' . $p->get_name() . ' ' . get_permalink( $p->get_id() );
		}
	}
	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$t = get_queried_object();
		if ( $t && ! empty( $t->name ) ) {
			return 'Hola, quiero consultar por productos de la categoría ' . $t->name;
		}
	}
	if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) {
		$id = absint( get_query_var( 'order-received' ) );
		if ( $id ) {
			return 'Hola, hice el pedido N° ' . $id . ' en puntoproasin.cl y quiero consultar';
		}
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return 'Hola, necesito ayuda con mi carrito en puntoproasin.cl';
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return 'Hola, necesito ayuda para finalizar mi compra en puntoproasin.cl';
	}
	return 'Hola, quiero consultar por sus productos';
}

function proasin_wa_url_contexto() {
	return proasin_wa_url( proasin_wa_mensaje() );
}

add_action('woocommerce_after_add_to_cart_button', function () {
    global $product;
    $url = proasin_wa_url('Hola, quiero pedir: ' . $product->get_name() . ' ' . get_permalink($product->get_id()));
    echo '<a class="proasin-wa" target="_blank" rel="noopener" href="' . esc_url($url) . '">Pedir por WhatsApp</a>';
});

/** Horario y estado bajo el botón de la ficha. */
add_action( 'woocommerce_single_product_summary', function () {
	$h  = proasin_horario();
	$ok = proasin_atendiendo();
	echo '<p class="pa-atencion" style="margin:10px 0 0;font-size:13px;color:#51607A"><span aria-hidden="true" style="display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:6px;background:' . ( $ok ? '#128C4A' : '#B7791F' ) . '"></span>'
		. ( $ok ? 'Atendemos ahora por WhatsApp' : 'Fuera de horario: te respondemos el próximo día hábil' )
		. ' &middot; ' . esc_html( $h['texto'] ) . '</p>';
}, 35 );

add_action('woocommerce_proceed_to_checkout', function () {
    echo '<a class="proasin-wa" target="_blank" rel="noopener" href="' . esc_url(proasin_wa_url('Hola, quiero hacer un pedido desde puntoproasin.cl')) . '">Pedir por WhatsApp</a>';
});
add_action('wp_footer', function () {
	$h = proasin_horario();
	echo '<a class="proasin-wa-float" target="_blank" rel="noopener" title="Atención ' . esc_attr( $h['texto'] ) . '" href="' . esc_url( proasin_wa_url_contexto() ) . '">WhatsApp</a>';
});
