// Etiquetas claras para los datos de transferencia (pantalla "pedido recibido" y correo al cliente).
add_filter( 'woocommerce_bacs_account_fields', function ( $campos ) {
	if ( isset( $campos['bic'] ) ) {
		$campos['bic']['label'] = 'Correo para enviar el comprobante';
	}
	if ( isset( $campos['sort_code'] ) ) {
		$campos['sort_code']['label'] = 'RUT';
	}
	return $campos;
}, 20 );
