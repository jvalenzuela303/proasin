if ( ! function_exists( 'proasin_mv_css' ) ) {

	function proasin_mv_css() {
		return <<<'CSS'
<style id="proasin-mv-css">
.pa-mv{background:#F7F7F7;padding:32px 16px 34px;margin:0 0 20px;font-family:Cabin,sans-serif;color:#2B2B2B}
.pa-mv *{box-sizing:border-box}
.pa-mv--alt{background:#fff;border-top:1px solid #E6ECF4;border-bottom:1px solid #E6ECF4}
.pa-mv__title{margin:0;font-family:Cabin,sans-serif;font-size:28px;line-height:1.2;color:#0E2947;font-weight:700;text-align:center}
.pa-mv__bar{display:block;width:56px;height:4px;border-radius:2px;background:#FFB93D;margin:10px auto 26px}
.pa-mv__rail{position:relative}
.pa-mv__grid{display:flex;gap:16px;margin:0;padding:6px 2px 16px;list-style:none;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;-webkit-overflow-scrolling:touch}
.pa-mv__grid::-webkit-scrollbar{display:none}
.pa-mv__nav{position:absolute;top:36%;transform:translateY(-50%);z-index:3;width:46px;height:46px;border:0;border-radius:50%;background:#fff;color:#0E2947;font-size:28px;line-height:1;box-shadow:0 3px 12px rgba(14,41,71,.32);cursor:pointer;display:none}
.pa-mv__nav:hover,.pa-mv__nav:focus-visible{background:#0062EE;color:#fff}
.pa-mv__prev{left:-18px}.pa-mv__next{right:-18px}
.pa-mv__item{margin:0;padding:0;list-style:none;min-width:0;flex:0 0 72%;scroll-snap-align:start}
.pa-mv__card{position:relative;background:#fff;border-radius:14px;box-shadow:0 2px 10px rgba(14,41,71,.10);overflow:hidden;height:100%;display:flex;flex-direction:column}
.pa-mv__badge{position:absolute;top:10px;left:10px;z-index:1;background:#DD1D1D;color:#fff;font-weight:700;font-size:15px;line-height:1;padding:7px 10px;border-radius:999px}
.pa-mv__img{display:block;aspect-ratio:1/1;background:#EEF2F8}
.pa-mv__img img{width:100%;height:100%;object-fit:contain;display:block;margin:0;padding:10px}
.pa-mv__body{padding:14px 14px 16px;display:flex;flex-direction:column;gap:10px;flex:1}
.pa-mv__name{margin:0;font-size:17px;line-height:1.3;font-weight:700;color:#0E2947}
.pa-mv__name a,.pa-mv__name a:hover{color:inherit!important;text-decoration:none!important;box-shadow:none}
.pa-mv__price{font-size:18px;font-weight:700;color:#2B2B2B}
.pa-mv__price del{opacity:.55;font-weight:400;margin-right:4px}
.pa-mv__price ins{text-decoration:none}
.pa-mv__rev{border-left:3px solid #FFB93D;padding-left:10px}
.pa-mv__rev-l{display:block;font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#0062EE;margin-bottom:2px}
.pa-mv__rev-t{font-size:14px;line-height:1.45;color:#2B2B2B;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.pa-mv__rev-t p{margin:0}
.pa-mv__stars{font-size:14px}
.pa-mv__btn{margin-top:auto;display:block;text-align:center;background:#0062EE;color:#fff!important;text-decoration:none!important;font-weight:700;font-size:16px;padding:11px 14px;border-radius:999px;transition:background .2s}
.pa-mv__btn:hover,.pa-mv__btn:focus-visible{background:#0E2947}
.pa-mv a:focus-visible{outline:3px solid #FFB93D;outline-offset:2px}
.pa-mv__more{text-align:center;margin:8px 0 0}
.pa-mv__all{display:inline-block;background:#fff;color:#0062EE!important;border:2px solid #0062EE;border-radius:999px;font-weight:700;font-size:17px;line-height:1.2;padding:12px 34px;text-decoration:none!important;transition:background .2s,color .2s}
.pa-mv__all:hover,.pa-mv__all:focus-visible{background:#0062EE;color:#fff!important}
@media (min-width:600px){.pa-mv__item{flex-basis:calc((100% - 32px)/3)}.pa-mv__rail.has-prev .pa-mv__prev,.pa-mv__rail.has-next .pa-mv__next{display:block}}
@media (min-width:1024px){.pa-mv{padding:36px 28px 38px}.pa-mv__title{font-size:32px}.pa-mv__bar{margin-bottom:20px}.pa-mv__item{flex-basis:calc((100% - 48px)/4)}}
@media (min-width:1200px){.pa-mv__item{flex-basis:calc((100% - 64px)/5)}.pa-mv__name{font-size:16px}.pa-mv__price{font-size:17px}}
</style>
CSS;
	}

	function proasin_mv_js() {
		return <<<'JS'
<script id="proasin-mv-js">
(function(){
function init(rail){
  var g=rail.querySelector('.pa-mv__grid'),p=rail.querySelector('.pa-mv__prev'),n=rail.querySelector('.pa-mv__next');
  if(!g||!p||!n){return;}
  function upd(){var max=g.scrollWidth-g.clientWidth-2;rail.classList.toggle('has-prev',g.scrollLeft>2);rail.classList.toggle('has-next',g.scrollLeft<max);}
  function paso(d){g.scrollBy({left:d*g.clientWidth*0.9,behavior:'smooth'});}
  p.addEventListener('click',function(){paso(-1);});
  n.addEventListener('click',function(){paso(1);});
  g.addEventListener('scroll',upd,{passive:true});
  window.addEventListener('resize',upd);
  upd();
}
document.querySelectorAll('.pa-mv__rail').forEach(init);
})();
</script>
JS;
	}

	add_action( 'wp_footer', function () {
		if ( ! empty( $GLOBALS['proasin_mv_css_done'] ) ) {
			echo proasin_mv_js(); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}, 60 );

	function proasin_mv_query_ids( $limit, $tag, $require_tag, $exclude ) {
		$ids  = array();
		$base = array(
			'status'  => 'publish',
			'limit'   => $limit,
			'return'  => 'ids',
		);
		$has_img = function ( $id ) {
			return (bool) get_post_thumbnail_id( $id );
		};
		$add = function ( $found ) use ( &$ids, $has_img, $limit, $exclude ) {
			foreach ( (array) $found as $id ) {
				if ( count( $ids ) >= $limit ) {
					break;
				}
				if ( ! in_array( $id, $ids, true ) && ! in_array( (int) $id, $exclude, true ) && $has_img( $id ) ) {
					$ids[] = (int) $id;
				}
			}
		};
		$add( wc_get_products( $base + array( 'tag' => array( $tag ), 'orderby' => 'title', 'order' => 'ASC' ) ) );
		if ( $require_tag && ! $ids ) {
			return array();
		}
		$min = min( 5, $limit );
		if ( count( $ids ) < $min ) {
			$add( wc_get_products( $base + array( 'include' => array_merge( array( 0 ), wc_get_product_ids_on_sale() ) ) ) );
		}
		if ( count( $ids ) < $min ) {
			$add( wc_get_products( $base + array( 'orderby' => 'popularity', 'order' => 'DESC' ) ) );
		}
		return $ids;
	}

	function proasin_mv_discount( $product ) {
		if ( $product->is_type( 'variable' ) ) {
			$reg  = (float) $product->get_variation_regular_price( 'min' );
			$sale = (float) $product->get_variation_sale_price( 'min' );
		} else {
			$reg  = (float) $product->get_regular_price();
			$sale = (float) $product->get_sale_price();
		}
		if ( $reg > 0 && $sale > 0 && $sale < $reg ) {
			return (int) round( ( 1 - $sale / $reg ) * 100 );
		}
		return 0;
	}

	function proasin_mv_more_link( $tag, $title ) {
		$url = '';
		if ( taxonomy_exists( 'product_tag' ) ) {
			$link = get_term_link( $tag, 'product_tag' );
			if ( ! is_wp_error( $link ) ) {
				$url = $link;
			}
		}
		if ( ! $url ) {
			$url = home_url( '/tienda/' );
		}
		$texto = trim( wp_strip_all_tags( preg_replace( '/[^\p{L}\p{N}\s¡!¿?]/u', '', $title ) ) );
		return '<p class="pa-mv__more"><a class="pa-mv__all" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( 'Ver todo: ' . $texto ) . '">Ver todo</a></p>';
	}

	function proasin_mv_render( $atts, $tag, $title, $alt, $shortcode, $require_tag = null ) {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return '';
		}
		$atts  = shortcode_atts( array( 'limite' => 6 ), $atts, $shortcode );
		$limit = max( 1, min( 24, (int) $atts['limite'] ) );
		$shown = isset( $GLOBALS['proasin_mv_shown'] ) ? $GLOBALS['proasin_mv_shown'] : array();
		$exclude = $shown;
		if ( 'favoritos' === $tag ) {
			$exclude = array();
		}
		$ids   = proasin_mv_query_ids( $limit, $tag, null === $require_tag ? $alt : (bool) $require_tag, $exclude );
		if ( ! $ids ) {
			return '';
		}
		// Orden manual por sección: los ID listados salen primero, en ese orden (el resto sigue alfabético).
		$primeros = array(
			'favoritos' => array( 333, 332 ), // Jet Clean Detergente de ropa 5 L y 1 L
		);
		if ( ! empty( $primeros[ $tag ] ) ) {
			$al_frente = array_values( array_intersect( $primeros[ $tag ], $ids ) );
			$ids       = array_merge( $al_frente, array_values( array_diff( $ids, $al_frente ) ) );
		}
		$GLOBALS['proasin_mv_shown'] = array_merge( $shown, $ids );
		static $n = 0;
		$n++;
		$sid  = 'pa-mv-' . sanitize_key( $tag ) . '-' . $n;
		$html = '';
		if ( empty( $GLOBALS['proasin_mv_css_done'] ) ) {
			$GLOBALS['proasin_mv_css_done'] = true;
			$html .= proasin_mv_css();
		}
		$html .= '<section class="pa-mv' . ( $alt ? ' pa-mv--alt' : '' ) . '" aria-labelledby="' . esc_attr( $sid ) . '-t">';
		$html .= '<h2 class="pa-mv__title" id="' . esc_attr( $sid ) . '-t">' . esc_html( $title ) . '</h2><span class="pa-mv__bar" aria-hidden="true"></span>';
		$html .= '<div class="pa-mv__rail"><button type="button" class="pa-mv__nav pa-mv__prev" aria-label="Anterior">&#8249;</button><ul class="pa-mv__grid">';
		foreach ( $ids as $id ) {
			$p = wc_get_product( $id );
			if ( ! $p ) {
				continue;
			}
			$name = $p->get_name();
			$url  = $p->get_permalink();
			$img  = wp_get_attachment_image( $p->get_image_id(), 'woocommerce_single', false, array(
				'alt'     => $name,
				'loading' => 'lazy',
				'class'   => '',
			) );
			$disc = proasin_mv_discount( $p );
			$rev  = $p->get_short_description();
			$html .= '<li class="pa-mv__item"><article class="pa-mv__card">';
			if ( $disc > 0 ) {
				$html .= '<span class="pa-mv__badge">' . esc_html( '-' . $disc . '%' ) . '</span>';
			}
			$gal   = function_exists( 'proasin_gal_urls' ) ? proasin_gal_urls( $p, 'woocommerce_single', 6 ) : '';
			$html .= '<a class="pa-mv__img" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true"' . ( $gal ? ' data-pa-imgs="' . esc_attr( $gal ) . '"' : '' ) . '>' . $img . '</a>';
			$html .= '<div class="pa-mv__body">';
			$html .= '<h3 class="pa-mv__name"><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></h3>';
			$html .= '<div class="pa-mv__price">' . wp_kses_post( $p->get_price_html() ) . '</div>';
			if ( function_exists( 'proasin_precio_litro_html' ) ) {
				$html .= proasin_precio_litro_html( $p );
			}
			if ( trim( wp_strip_all_tags( $rev ) ) !== '' ) {
				$html .= '<div class="pa-mv__rev"><span class="pa-mv__rev-l">' . esc_html__( 'Reseña', 'proasin' ) . '</span><div class="pa-mv__rev-t">' . wp_kses_post( $rev ) . '</div></div>';
			}
			if ( $p->get_review_count() > 0 ) {
				$html .= '<div class="pa-mv__stars">' . wp_kses_post( wc_get_rating_html( $p->get_average_rating() ) ) . '</div>';
			}
			$html .= '<a class="pa-mv__btn" href="' . esc_url( $url ) . '">' . esc_html__( 'Ver producto', 'proasin' ) . '<span class="screen-reader-text"> ' . esc_html( $name ) . '</span></a>';
			$html .= '</div></article></li>';
		}
		$html .= '</ul><button type="button" class="pa-mv__nav pa-mv__next" aria-label="Siguiente">&#8250;</button></div>' . proasin_mv_more_link( $tag, $title ) . '</section>';
		return $html;
	}
	function proasin_mas_vendidos_shortcode( $atts ) {
		return proasin_mv_render( $atts, 'mas-vendidos', '¡MÁS VENDIDOS! 🔥', false, 'proasin_mas_vendidos' );
	}
	function proasin_favoritos_shortcode( $atts ) {
		return proasin_mv_render( $atts, 'favoritos', '✨Los favoritos✨', true, 'proasin_favoritos' );
	}
	function proasin_detergentes_shortcode( $atts ) {
		return proasin_mv_render( $atts, 'detergentes-precio', '¡Tu detergente al mejor PRECIO! ❤️', false, 'proasin_detergentes', true );
	}
	function proasin_superficies_shortcode( $atts ) {
		return proasin_mv_render( $atts, 'superficies-impecables', '✨Para superficies impecables✨', true, 'proasin_superficies', true );
	}
	function proasin_bano_cocina_shortcode( $atts ) {
		return proasin_mv_render( $atts, 'bano-y-cocina', 'Baño y Cocina', false, 'proasin_bano_cocina', true );
	}
	add_shortcode( 'proasin_mas_vendidos', 'proasin_mas_vendidos_shortcode' );
	add_shortcode( 'proasin_favoritos', 'proasin_favoritos_shortcode' );
	add_shortcode( 'proasin_detergentes', 'proasin_detergentes_shortcode' );
	add_shortcode( 'proasin_superficies', 'proasin_superficies_shortcode' );
	add_shortcode( 'proasin_bano_cocina', 'proasin_bano_cocina_shortcode' );
}
