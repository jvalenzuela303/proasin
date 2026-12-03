add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
	if ( ! function_exists( 'wc_get_cart_url' ) || ! isset( $args->theme_location ) || ! in_array( $args->theme_location, array( 'primary', 'mobile_menu' ), true ) ) {
		return $items;
	}
	$n    = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	$link = '<li class="menu-item pa-cart-item"><a href="' . esc_url( wc_get_cart_url() ) . '" class="menu-link pa-cart-link" aria-label="' . esc_attr( sprintf( 'Carrito, %d productos', $n ) ) . '">';
	$link .= '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.2a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L21 7H6"/></svg>';
	$link .= '<span class="pa-cart-count">' . $n . '</span></a></li>';
	return $items . $link;
}, 10, 2 );

add_action( 'wp_head', function () {
	echo '<style id="pa-cart-css">.pa-cart-link{display:inline-flex!important;align-items:center;gap:6px;position:relative}.pa-cart-count{display:inline-block;min-width:22px;height:22px;line-height:22px;padding:0 6px;border-radius:999px;background:#FFB93D;color:#0E2947;font-size:13px;font-weight:800;text-align:center}</style>';
} );
