if ( ! function_exists( 'proasin_precio_litro_html' ) ) {

	/** Litros de un texto como "5 L", "1,8 L", "750 ml" (null si no hay). */
	function proasin_litros( $texto ) {
		if ( preg_match( '/(\d+(?:[.,]\d+)?)\s*(ml|cc|lt|lts|litros?|l)\b/iu', (string) $texto, $m ) ) {
			$n = (float) str_replace( ',', '.', $m[1] );
			$u = strtolower( $m[2] );
			$l = in_array( $u, array( 'ml', 'cc' ), true ) ? $n / 1000 : $n;
			return $l > 0 ? $l : null;
		}
		return null;
	}

	/** "$1.398 por litro" (o "Desde $… por litro") calculado con el precio vigente. Vacío si no se puede calcular. */
	function proasin_precio_litro_html( $product ) {
		if ( ! $product || ! is_object( $product ) || ! function_exists( 'wc_price' ) ) {
			return '';
		}
		$por_litro = array();
		if ( $product->is_type( 'variable' ) ) {
			foreach ( $product->get_children() as $id ) {
				$v = wc_get_product( $id );
				if ( ! $v || ! $v->is_purchasable() || '' === $v->get_price() ) {
					continue;
				}
				$lit = proasin_litros( implode( ' ', array_values( $v->get_attributes() ) ) );
				$lit = $lit ? $lit : proasin_litros( $product->get_name() );
				if ( $lit ) {
					$por_litro[] = (float) $v->get_price() / $lit;
				}
			}
		} elseif ( '' !== $product->get_price() ) {
			$lit = proasin_litros( $product->get_name() );
			if ( $lit ) {
				$por_litro[] = (float) $product->get_price() / $lit;
			}
		}
		if ( ! $por_litro ) {
			return '';
		}
		$min    = min( $por_litro );
		$varios = ( max( $por_litro ) - $min ) > 1;
		return '<span class="pa-ppl">' . ( $varios ? 'Desde ' : '' ) . wp_kses_post( wc_price( round( $min ) ) ) . ' por litro</span>';
	}

	add_action( 'woocommerce_after_shop_loop_item_title', function () {
		global $product;
		echo proasin_precio_litro_html( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
	}, 11 );

	add_action( 'woocommerce_single_product_summary', function () {
		global $product;
		echo proasin_precio_litro_html( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
	}, 11 );

	add_action( 'wp_head', function () {
		echo '<style id="pa-ppl-css">.pa-ppl{display:block;font-size:13.5px;font-weight:600;color:#5A6B80;line-height:1.3;margin:2px 0 6px}.pa-ppl .woocommerce-Price-amount{font-weight:700;color:#0E2947}.single-product .pa-ppl{font-size:15px;margin:0 0 12px}</style>';
	} );
}
