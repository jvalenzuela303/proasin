add_action( 'template_redirect', function () {
	// "Cómo comprar y despachos" ahora vive dentro de Contacto.
	if ( is_page( 228 ) ) {
		wp_safe_redirect( home_url( '/contacto/#como-comprar' ), 301 );
		exit;
	}
	// Direcciones antiguas en inglés de las páginas de compra.
	if ( is_404() ) {
		$ruta  = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
		$mapa  = array(
			'cart'       => '/carrito/',
			'checkout'   => '/finalizar-compra/',
			'my-account' => '/mi-cuenta/',
			'shop'       => '/tienda/',
		);
		$base  = explode( '/', $ruta );
		// Productos que se separaron por formato (1 L / 5 L): la ficha antigua redirige a la nueva.
		if ( 'product' === $base[0] && ! empty( $base[1] ) ) {
			$formatos = array(
			'clorysol-algicida-piscinas' => 'clorysol-algicida-piscinas-1-l',
			'shampoo-de-alfombra' => 'shampoo-de-alfombra-1-l',
			'car-clean-shampoo-de-auto' => 'car-clean-shampoo-de-auto-1-l',
			'kensilk-renovador-de-gomas' => 'kensilk-renovador-de-gomas-5-l',
			'kensilk-silicona-crema' => 'kensilk-silicona-crema-1-l',
			'jet-clean-detergente-multiuso' => 'jet-clean-detergente-multiuso-1-l',
			'cristalux-limpiavidrios' => 'cristalux-limpiavidrios-1-l',
			'jet-clean-detergente-de-ropa' => 'jet-clean-detergente-de-ropa-1-l',
			'brizol-lavalozas-concentrado' => 'brizol-lavalozas-concentrado-1-l',
			'alcohol-gel' => 'alcohol-gel-1-l',
			'cloro-hogar' => 'cloro-hogar-1-l',
			'cera-piso-rojo' => 'cera-piso-rojo-1-l',
			'jabon-liquido' => 'jabon-liquido-1-l',
			'acido-muriatico' => 'acido-muriatico-1-l',
			'ld-100-liquido-desinfectante' => 'ld-100-liquido-desinfectante-1-l',
			'quita-sarro' => 'quita-sarro-1-l',
			'la-200-desengrasante-industrial' => 'la-200-desengrasante-industrial-1-l',
			'mantenedor-de-pisos-kenmop' => 'mantenedor-de-pisos-kenmop-1-l',
			'cera-liquida-pro-wax-brillo-intenso' => 'cera-liquida-pro-wax-brillo-intenso-1-l',
			);
			if ( isset( $formatos[ $base[1] ] ) ) {
				$nuevo = get_page_by_path( $formatos[ $base[1] ], OBJECT, 'product' );
				if ( $nuevo ) {
					wp_safe_redirect( get_permalink( $nuevo ), 301 );
					exit;
				}
			}
		}
		if ( isset( $mapa[ $base[0] ] ) ) {
			wp_safe_redirect( home_url( $mapa[ $base[0] ] ), 301 );
			exit;
		}
	}
} );
