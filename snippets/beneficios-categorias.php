if ( ! function_exists( 'proasin_beneficios_shortcode' ) ) {

	function proasin_bc_css() {
		return <<<'CSS'
<style id="proasin-bc-css">
.home .content-area.primary{margin-top:0!important}
.pa-ben,.pa-cat{max-width:1240px;margin:0 auto;padding:0 16px;font-family:Cabin,sans-serif;color:#2B2B2B}
.pa-ben *,.pa-cat *{box-sizing:border-box}
.pa-ben{margin-top:18px;margin-bottom:6px}
.pa-ben__list{list-style:none;margin:0;padding:14px 10px;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:6px;background:#fff;border:1px solid #E1E8F2;border-radius:18px;box-shadow:0 4px 16px rgba(14,41,71,.06)}
.pa-ben__item{margin:0;padding:6px 12px;display:flex;align-items:center;gap:12px;min-width:0}
.pa-ben__item+.pa-ben__item{border-left:1px solid #E6ECF4}
.pa-ben__ico{flex:0 0 46px;width:46px;height:46px;border-radius:50%;background:#EEF2F8;color:#0062EE;display:flex;align-items:center;justify-content:center}
.pa-ben__t{display:block;font-size:15.5px;font-weight:800;line-height:1.2;color:#0E2947}
.pa-ben__d{display:block;font-size:13.5px;line-height:1.3;color:#5A6B80;margin-top:2px}
.pa-cat{margin-top:26px;margin-bottom:10px;text-align:center}
.pa-bc__title{margin:0;font-family:Cabin,sans-serif;font-size:30px;line-height:1.2;color:#0E2947;font-weight:700}
.pa-bc__bar{display:block;width:56px;height:4px;border-radius:2px;background:#FFB93D;margin:10px auto 22px}
.pa-cat__grid{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;justify-content:center;gap:22px 14px}
.pa-cat__item{margin:0;padding:0;min-width:0;flex:0 0 calc((100% - 56px)/5)}
@media (min-width:1100px){.pa-cat__item{flex-basis:calc((100% - 112px)/9)}}
.pa-cat__link{display:flex;flex-direction:column;align-items:center;gap:8px;text-decoration:none!important;color:#0E2947!important}
.pa-cat__img{display:block;width:112px;height:112px;border-radius:50%;background:#EEF2F8;border:3px solid #fff;box-shadow:0 0 0 2px #E1E8F2;overflow:hidden;transition:box-shadow .2s,transform .2s}
.pa-cat__img img{width:100%;height:100%;object-fit:contain;display:block;margin:0;padding:8px}
.pa-cat__link:hover .pa-cat__img,.pa-cat__link:focus-visible .pa-cat__img{box-shadow:0 0 0 3px #FFB93D;transform:translateY(-3px)}
.pa-cat__name{font-size:16px;font-weight:700;line-height:1.2;overflow-wrap:anywhere;text-align:center}
.pa-cat__n{font-size:13px;color:#5A6B80;font-weight:500;margin-top:-4px}
@media (max-width:1023px){.pa-ben__list{grid-template-columns:repeat(3,minmax(0,1fr))}.pa-ben__item+.pa-ben__item{border-left:0}}
@media (max-width:767px){
.pa-ben__list{display:flex;gap:8px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:8px;border-radius:16px}
.pa-ben__list::-webkit-scrollbar{display:none}
.pa-ben__item{flex:0 0 80%;scroll-snap-align:start;padding:10px 12px;gap:10px;border:1px solid #E6ECF4;border-radius:12px}
.pa-ben__item+.pa-ben__item{border-left:1px solid #E6ECF4}
.pa-ben__ico{flex-basis:40px;width:40px;height:40px}
.pa-ben__t{font-size:14px}.pa-ben__d{font-size:12.5px}
.pa-bc__title{font-size:25px}
.pa-cat__grid{gap:18px 8px}.pa-cat__item{flex-basis:calc((100% - 16px)/3)}
.pa-cat__img{width:88px;height:88px}
.pa-cat__name{font-size:13px}.pa-cat__img{width:84px;height:84px}
}
</style>
CSS;
	}

	function proasin_icono( $nombre ) {
		$p = array(
			'truck' => '<path d="M1 6h13v10H1z"/><path d="M14 9h4l3 3v4h-7z"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
			'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
			'bank'  => '<path d="M3 10l9-6 9 6"/><path d="M5 10v8M9.5 10v8M14.5 10v8M19 10v8"/><path d="M3 20h18"/>',
			'pin'   => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
			'chat'  => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
		);
		return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ( isset( $p[ $nombre ] ) ? $p[ $nombre ] : '' ) . '</svg>';
	}

	function proasin_beneficios_shortcode() {
		$items = array(
			array( 'truck', 'Despacho gratis', 'En compras desde $30.000' ),
			array( 'clock', 'Entrega en 48 horas', 'Desde la confirmación del pago' ),
			array( 'bank', 'Paga por transferencia', 'Te enviamos los datos al confirmar' ),
			array( 'pin', 'Retiro en La Granja', 'Lunes a viernes, 8:00 a 18:30' ),
			array( 'chat', 'Atención por WhatsApp', 'Directa y personalizada' ),
		);
		$html = '';
		if ( empty( $GLOBALS['proasin_bc_css_done'] ) ) {
			$GLOBALS['proasin_bc_css_done'] = true;
			$html .= proasin_bc_css();
		}
		$html .= '<section class="pa-ben" aria-label="Beneficios de comprar en PROASIN"><ul class="pa-ben__list">';
		foreach ( $items as $it ) {
			$html .= '<li class="pa-ben__item"><span class="pa-ben__ico">' . proasin_icono( $it[0] ) . '</span><span><strong class="pa-ben__t">' . esc_html( $it[1] ) . '</strong><span class="pa-ben__d">' . esc_html( $it[2] ) . '</span></span></li>';
		}
		return $html . '</ul></section>';
	}

	function proasin_categorias_shortcode() {
		if ( ! taxonomy_exists( 'product_cat' ) || ! function_exists( 'wc_get_products' ) ) {
			return '';
		}
		$orden = array( 'Ceras y mantenedores de pisos', 'Desengrasantes y limpieza industrial', 'Cloros y desinfectantes', 'Cocina y lavalozas', 'Ropa: detergentes y suavizantes', 'Vidrios, muebles y multiuso', 'Automotriz', 'Piscinas', 'Insecticidas y ambientadores' );
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return '';
		}
		usort( $terms, function ( $a, $b ) use ( $orden ) {
			$ia = array_search( $a->name, $orden, true );
			$ib = array_search( $b->name, $orden, true );
			$ia = false === $ia ? 99 : $ia;
			$ib = false === $ib ? 99 : $ib;
			return $ia === $ib ? strcmp( $a->name, $b->name ) : $ia - $ib;
		} );
		$html = '';
		if ( empty( $GLOBALS['proasin_bc_css_done'] ) ) {
			$GLOBALS['proasin_bc_css_done'] = true;
			$html .= proasin_bc_css();
		}
		$html .= '<section class="pa-cat" aria-labelledby="pa-cat-t"><h2 class="pa-bc__title" id="pa-cat-t">Compra por categoría</h2><span class="pa-bc__bar" aria-hidden="true"></span><ul class="pa-cat__grid">';
		foreach ( $terms as $t ) {
			$link = get_term_link( $t );
			if ( is_wp_error( $link ) ) {
				continue;
			}
			$prods = wc_get_products( array( 'status' => 'publish', 'limit' => 1, 'category' => array( $t->slug ), 'featured' => true ) );
			if ( empty( $prods ) ) {
				$prods = wc_get_products( array( 'status' => 'publish', 'limit' => 1, 'category' => array( $t->slug ), 'orderby' => 'menu_order', 'order' => 'ASC' ) );
			}
			$img = '';
			if ( ! empty( $prods ) && $prods[0]->get_image_id() ) {
				$img = wp_get_attachment_image( $prods[0]->get_image_id(), 'woocommerce_thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) );
			}
			$n     = (int) $t->count;
			$html .= '<li class="pa-cat__item"><a class="pa-cat__link" href="' . esc_url( $link ) . '"><span class="pa-cat__img">' . $img . '</span><span class="pa-cat__name">' . esc_html( $t->name ) . '</span><span class="pa-cat__n">' . esc_html( $n . ( 1 === $n ? ' producto' : ' productos' ) ) . '</span></a></li>';
		}
		return $html . '</ul></section>';
	}

	add_shortcode( 'proasin_beneficios', 'proasin_beneficios_shortcode' );
	add_shortcode( 'proasin_categorias', 'proasin_categorias_shortcode' );
}
