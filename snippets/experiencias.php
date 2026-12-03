if ( ! function_exists( 'proasin_experiencias_shortcode' ) ) {

	function proasin_experiencias_css() {
		return <<<'CSS'
<style id="proasin-ex-css">
.pa-ex{background:#fff;border-top:1px solid #E6ECF4;border-bottom:1px solid #E6ECF4;padding:44px 16px 48px;margin:0 0 24px;font-family:Cabin,sans-serif;color:#2B2B2B}
.pa-ex *{box-sizing:border-box}
.pa-ex__title{margin:0;font-family:Cabin,sans-serif;font-size:28px;line-height:1.2;color:#0E2947;font-weight:700;text-align:center}
.pa-ex__bar{display:block;width:56px;height:4px;border-radius:2px;background:#FFB93D;margin:10px auto 26px}
.pa-ex__grid{display:grid;grid-template-columns:1fr;gap:18px;margin:0;padding:0;list-style:none}
.pa-ex__item{margin:0;padding:0;list-style:none;min-width:0}
.pa-ex__card{margin:0;height:100%;background:#F7F9FC;border:1px solid #E1E8F2;border-radius:16px;padding:22px 22px 18px;display:flex;flex-direction:column;gap:12px}
.pa-ex__stars{font-size:22px;letter-spacing:2px;color:#F5A300;line-height:1}
.pa-ex__text{margin:0;padding:0;border:0;font-size:17px;line-height:1.55;color:#14263D;font-weight:500;quotes:none;font-style:normal}
.pa-ex__who{display:block;color:#0E2947;font-size:16px}
.pa-ex__tag{display:block;font-size:14px;color:#5A6B80}
.pa-ex__prod{display:inline-block;margin-top:4px;font-size:14px;font-weight:700;color:#0062EE;text-decoration:none}
.pa-ex__prod:hover{text-decoration:underline}
.pa-ex__demo{max-width:760px;margin:0 auto 22px;background:#FFF8E6;border:2px dashed #FFB93D;border-radius:12px;padding:12px 16px;text-align:center;font-size:15px;line-height:1.5;color:#14263D}
.pa-ex__flag{display:inline-block;background:#FFB93D;color:#0E2947;font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;border-radius:999px;padding:3px 10px;margin-bottom:2px;align-self:flex-start}
.pa-ex--vacio{background:#FFF8E6;border:2px dashed #FFB93D;border-radius:16px;margin:0 16px 24px;text-align:center}
.pa-ex--vacio p{margin:0 auto;max-width:640px;font-size:17px;line-height:1.55}
@media (min-width:700px){.pa-ex__grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}}
@media (min-width:1024px){.pa-ex{padding:52px 24px 56px}.pa-ex__title{font-size:34px}.pa-ex__grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}}
</style>
CSS;
	}

	function proasin_experiencias_ejemplos() {
		return array(
			array( 'n' => 'Carolina M.', 'p' => 24, 't' => 'Deja el piso con un brillo muy parejo y se nota la diferencia desde la primera aplicación. Muy conforme con la compra.' ),
			array( 'n' => 'Roberto S.', 'p' => 50, 't' => 'Lo uso en la cocina de mi local y saca la grasa sin tanto esfuerzo. Un bidón rinde bastante.' ),
			array( 'n' => 'Marcela P.', 'p' => 100, 't' => 'Rinde mucho porque se diluye. Lavo la loza de toda la familia y me dura harto tiempo.' ),
			array( 'n' => 'Jorge V.', 'p' => 142, 't' => 'Dejó los vidrios limpios y sin manchas. Buena relación entre precio y calidad.' ),
			array( 'n' => 'Daniela R.', 'p' => 38, 't' => 'Me encanta el aroma a lavanda: la casa queda con olor a limpio. Lo voy a volver a comprar.' ),
			array( 'n' => 'Minimarket Los Aromos', 'p' => 0, 't' => 'Pedimos por WhatsApp y nos atendieron directo y rápido. Compramos varios productos para el negocio.' ),
		);
	}

	function proasin_experiencias_shortcode( $atts ) {
		$atts  = shortcode_atts( array( 'limite' => 6 ), $atts, 'proasin_experiencias' );
		$limit = max( 1, min( 12, (int) $atts['limite'] ) );
		$rev   = get_comments( array(
			'type'       => 'review',
			'status'     => 'approve',
			'parent'     => 0,
			'number'     => $limit,
			'orderby'    => 'comment_date_gmt',
			'order'      => 'DESC',
			'meta_query' => array(
				array( 'key' => 'rating', 'value' => 4, 'compare' => '>=', 'type' => 'NUMERIC' ),
			),
		) );
		$html = '';
		if ( empty( $GLOBALS['proasin_ex_css_done'] ) ) {
			$GLOBALS['proasin_ex_css_done'] = true;
			$html .= proasin_experiencias_css();
		}
		if ( empty( $rev ) ) {
			if ( current_user_can( 'manage_options' ) ) {
				$html .= '<section class="pa-ex" aria-labelledby="pa-ex-t"><h2 class="pa-ex__title" id="pa-ex-t">✨ Experiencias PROASIN ✨</h2><span class="pa-ex__bar" aria-hidden="true"></span>';
				$html .= '<p class="pa-ex__demo"><strong>Vista de ejemplo, solo la ves tú.</strong> Estos comentarios son inventados para mostrar el diseño y <strong>no aparecen para el público</strong>. Se reemplazan por valoraciones reales de tus clientes.</p><ul class="pa-ex__grid">';
				foreach ( proasin_experiencias_ejemplos() as $e ) {
					$prod = $e['p'] ? get_post( $e['p'] ) : null;
					$html .= '<li class="pa-ex__item"><figure class="pa-ex__card"><span class="pa-ex__flag">Ejemplo</span><div class="pa-ex__stars" role="img" aria-label="5 de 5 estrellas">★★★★★</div>';
					$html .= '<blockquote class="pa-ex__text">' . esc_html( $e['t'] ) . '</blockquote><figcaption><strong class="pa-ex__who">' . esc_html( $e['n'] ) . '</strong><span class="pa-ex__tag">Cliente PROASIN</span>';
					if ( $prod && 'publish' === $prod->post_status ) {
						$html .= '<a class="pa-ex__prod" href="' . esc_url( get_permalink( $prod ) ) . '">' . esc_html( get_the_title( $prod ) ) . '</a>';
					}
					$html .= '</figcaption></figure></li>';
				}
				$html .= '</ul></section>';
				return $html;
			}
			return '';
		}
		$html .= '<section class="pa-ex" aria-labelledby="pa-ex-t"><h2 class="pa-ex__title" id="pa-ex-t">✨ Experiencias PROASIN ✨</h2><span class="pa-ex__bar" aria-hidden="true"></span><ul class="pa-ex__grid">';
		foreach ( $rev as $c ) {
			$rating = max( 1, min( 5, (int) get_comment_meta( $c->comment_ID, 'rating', true ) ) );
			$prod   = get_post( $c->comment_post_ID );
			$html  .= '<li class="pa-ex__item"><figure class="pa-ex__card">';
			$html  .= '<div class="pa-ex__stars" role="img" aria-label="' . esc_attr( $rating . ' de 5 estrellas' ) . '">' . str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating ) . '</div>';
			$html  .= '<blockquote class="pa-ex__text">' . esc_html( wp_trim_words( wp_strip_all_tags( $c->comment_content ), 45, '…' ) ) . '</blockquote>';
			$html  .= '<figcaption><strong class="pa-ex__who">' . esc_html( $c->comment_author ) . '</strong><span class="pa-ex__tag">Cliente PROASIN</span>';
			if ( $prod && 'publish' === $prod->post_status ) {
				$html .= '<a class="pa-ex__prod" href="' . esc_url( get_permalink( $prod ) ) . '">' . esc_html( get_the_title( $prod ) ) . '</a>';
			}
			$html .= '</figcaption></figure></li>';
		}
		$html .= '</ul></section>';
		return $html;
	}
	add_shortcode( 'proasin_experiencias', 'proasin_experiencias_shortcode' );
}
