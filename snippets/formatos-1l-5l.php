if ( ! function_exists( 'proasin_otro_formato' ) ) {

	/** Producto hermano en el otro formato (SKU ...-1L <-> ...-5L), solo si está publicado y con precio. */
	function proasin_otro_formato( $product ) {
		if ( ! preg_match( '/^(.+)-(1|5)L$/', (string) $product->get_sku(), $m ) ) {
			return null;
		}
		$otro = '1' === $m[2] ? 5 : 1;
		$id   = wc_get_product_id_by_sku( $m[1] . '-' . $otro . 'L' );
		$p    = $id ? wc_get_product( $id ) : null;
		if ( ! $p || 'publish' !== $p->get_status() || '' === $p->get_price() ) {
			return null;
		}
		return array( $p, (int) $m[2], $otro );
	}
}

add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( ! $product ) {
		return;
	}
	$o = proasin_otro_formato( $product );
	if ( ! $o ) {
		return;
	}
	list( $otro, $mio, $tam ) = $o;
	$mi_litro   = (float) $product->get_price() / $mio;
	$otro_litro = (float) $otro->get_price() / $tam;
	$ahorro     = 5 === $tam && $mi_litro > 0 ? round( ( 1 - $otro_litro / $mi_litro ) * 100 ) : 0;
	$texto      = 5 === $tam
		? '¿Compras seguido? Formato 5 L'
		: '¿Necesitas menos? Formato 1 L';
	echo '<div class="pa-formato" style="margin:12px 0;padding:12px 14px;border:1px solid #E1E8F2;border-radius:8px;background:#F6F8FC;font-size:14px">'
		. '<strong>' . esc_html( $texto ) . '</strong><br>'
		. '<a href="' . esc_url( get_permalink( $otro->get_id() ) ) . '">' . esc_html( $otro->get_name() ) . ' &middot; ' . wp_kses_post( wc_price( $otro->get_price() ) ) . '</a>'
		. ( $ahorro >= 3 ? ' <span style="color:#128C4A;font-weight:700">ahorras ' . (int) $ahorro . '% por litro</span>' : '' )
		. '</div>';
}, 11 );
