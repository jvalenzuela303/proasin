// Rol "Revisor": ve el sitio como un cliente aunque esté cerrado al público, sin poder editar nada.
add_action( 'init', function () {
	if ( ! get_role( 'revisor' ) ) {
		add_role( 'revisor', 'Revisor', array( 'read' => true, 'ver_sitio_cerrado' => true ) );
	}
} );

// WooCommerce: el modo "Próximamente" no se aplica a los revisores.
add_filter( 'woocommerce_coming_soon_exclude', function ( $excluir ) {
	return $excluir || current_user_can( 'ver_sitio_cerrado' );
} );

// Los revisores no entran al panel (solo a su perfil, para cambiar su contraseña).
add_action( 'admin_init', function () {
	if ( ! current_user_can( 'ver_sitio_cerrado' ) || current_user_can( 'edit_posts' ) || wp_doing_ajax() ) {
		return;
	}
	global $pagenow;
	if ( in_array( $pagenow, array( 'profile.php', 'admin-post.php', 'async-upload.php' ), true ) ) {
		return;
	}
	wp_safe_redirect( home_url( '/' ) );
	exit;
} );
add_filter( 'show_admin_bar', function ( $mostrar ) {
	return current_user_can( 'ver_sitio_cerrado' ) && ! current_user_can( 'edit_posts' ) ? false : $mostrar;
} );
