add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}
	$sitio = 'PROASIN';
	$desc  = '';
	$url   = '';
	$img   = '';
	$tipo  = 'website';

	if ( is_front_page() ) {
		$desc = 'Soluciones de aseo para hogar y empresa: detergentes, desengrasantes, cloros, ceras y más. Envíos rápidos en la Región Metropolitana.';
		$url  = home_url( '/' );
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$p = wc_get_product( get_queried_object_id() );
		if ( $p ) {
			$desc = wp_strip_all_tags( $p->get_short_description() );
			$img  = wp_get_attachment_image_url( $p->get_image_id(), 'large' );
			$tipo = 'product';
		}
		$url = get_permalink();
	} elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$t    = get_queried_object();
		$desc = $t && $t->description ? wp_strip_all_tags( $t->description ) : ( $t ? $t->name . ': productos de aseo PROASIN con envíos rápidos en la Región Metropolitana.' : '' );
		$url  = $t ? get_term_link( $t ) : '';
	} elseif ( is_singular() ) {
		$id   = get_queried_object_id();
		$desc = has_excerpt( $id ) ? get_the_excerpt( $id ) : wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $id ) ) );
		$url  = get_permalink( $id );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', (string) $desc ) );
	if ( '' === $desc ) {
		$desc = 'PROASIN: soluciones de aseo para hogar y empresa, con envíos rápidos en la Región Metropolitana.';
	}
	$desc = wp_html_excerpt( $desc, 158, '…' );
	if ( ! $img ) {
		$img = wp_get_attachment_image_url( (int) get_option( 'site_logo' ), 'full' );
	}
	$titulo = wp_get_document_title();
	if ( is_wp_error( $url ) ) {
		$url = '';
	}

	echo "\n" . '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:locale" content="es_CL">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $tipo ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $sitio ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $titulo ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	if ( $url ) {
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}
	if ( $img ) {
		echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . ( $img ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $titulo ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";

	if ( is_front_page() ) {
		$logo = wp_get_attachment_image_url( (int) get_option( 'site_logo' ), 'full' );
		$org  = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'Organization',
			'name'         => $sitio,
			'url'          => home_url( '/' ),
			'logo'         => $logo ? $logo : null,
			'email'        => 'ventas@puntoproasin.cl',
			'description'  => 'Soluciones de aseo para hogar y empresa.',
			'areaServed'   => array( '@type' => 'AdministrativeArea', 'name' => 'Región Metropolitana de Santiago, Chile' ),
			'address'      => array( '@type' => 'PostalAddress', 'streetAddress' => 'Tome 0764', 'addressLocality' => 'La Granja', 'addressRegion' => 'Región Metropolitana de Santiago', 'addressCountry' => 'CL' ),
			'sameAs'       => array( 'https://www.facebook.com/profile.php?id=100092008603842', 'https://www.instagram.com/proasinredes/' ),
			'contactPoint' => array(
				array( '@type' => 'ContactPoint', 'contactType' => 'ventas', 'telephone' => '+56940557677', 'availableLanguage' => 'es' ),
				array( '@type' => 'ContactPoint', 'contactType' => 'ventas', 'telephone' => '+56982819204', 'availableLanguage' => 'es' ),
			),
		);
		$org = array_filter( $org, function ( $v ) { return null !== $v; } );
		echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}

	// Preguntas frecuentes de Contacto como datos estructurados (se leen de la propia página para que no se desactualicen).
	if ( is_page( 227 ) ) {
		$contenido = (string) get_post_field( 'post_content', 227 );
		if ( preg_match_all( '#<details><summary>(.*?)</summary><p>(.*?)</p></details>#s', $contenido, $m, PREG_SET_ORDER ) ) {
			$preguntas = array();
			foreach ( $m as $x ) {
				$preguntas[] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $x[1] ),
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $x[2] ) ),
				);
			}
			if ( $preguntas ) {
				echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $preguntas ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
			}
		}
	}
}, 1 );

// Las listas por etiqueta repiten contenido de la portada: no las indexamos (siguen siendo navegables).
add_filter( 'wp_robots', function ( $robots ) {
	if ( function_exists( 'is_product_tag' ) && is_product_tag() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
} );
