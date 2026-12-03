if ( ! function_exists( 'proasin_carrusel_assets' ) ) {

	function proasin_carrusel_assets() {
		$css = <<<'CSS'
<style id="proasin-carrusel-css">
.pa-car{--pa-n:2;--pa-gap:14px;background:#F7F7F7;padding:28px 0 32px;margin:0 0 24px;font-family:Cabin,sans-serif;color:#2B2B2B;position:relative}
.pa-car *{box-sizing:border-box}
.pa-car__title{margin:0 0 16px;padding:0 4px;font-size:22px;line-height:1.2;color:#0E2947;font-weight:700;display:flex;align-items:center;gap:10px}
.pa-car__title:before{content:"";width:28px;height:4px;border-radius:2px;background:#FFB93D;flex:none}
.pa-car__wrap{position:relative}
.pa-car__track{display:flex;gap:var(--pa-gap);overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;-webkit-overflow-scrolling:touch;scrollbar-width:none;padding:2px 2px 6px;margin:0;list-style:none;overscroll-behavior-x:contain}
.pa-car__track::-webkit-scrollbar{display:none}
.pa-car__item{flex:0 0 calc((100% - var(--pa-gap) * (var(--pa-n) - 1)) / var(--pa-n));scroll-snap-align:start;min-width:0;margin:0;padding:0;list-style:none}
.pa-car__card{background:#fff;border-radius:14px;box-shadow:0 2px 10px rgba(14,41,71,.10);overflow:hidden;height:100%;display:flex;flex-direction:column}
.pa-car__img{display:block;aspect-ratio:1/1;background:#EEF2F8}
.pa-car__img img{width:100%;height:100%;object-fit:contain;display:block;margin:0;padding:8px}
.pa-car__body{padding:12px 12px 14px;display:flex;flex-direction:column;gap:8px;flex:1}
.pa-car__name{margin:0;font-size:15px;line-height:1.3;font-weight:700;color:#0E2947;min-height:3.9em;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.pa-car__name a,.pa-car__name a:hover{color:inherit!important;text-decoration:none!important;box-shadow:none}
.pa-car__price{font-size:16px;font-weight:700;color:#2B2B2B;min-height:1.3em}
.pa-car__price del{opacity:.55;font-weight:400;margin-right:4px}
.pa-car__price ins{text-decoration:none}
.pa-car__btn{margin-top:auto;display:block;text-align:center;background:#0062EE;color:#fff!important;text-decoration:none!important;font-weight:700;font-size:15px;padding:10px 12px;border-radius:999px;transition:background .2s}
.pa-car__btn:hover,.pa-car__btn:focus-visible{background:#0E2947}
.pa-car__arrow{position:absolute;top:27%;margin-top:-22px;width:44px;height:44px;border-radius:50%;border:0;background:#0062EE;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0;box-shadow:0 2px 8px rgba(14,41,71,.3);z-index:2;transition:background .2s,opacity .2s}
.pa-car__arrow:hover,.pa-car__arrow:focus-visible{background:#0E2947}
.pa-car__arrow[disabled]{opacity:.4;cursor:default}
.pa-car__arrow svg{width:20px;height:20px;fill:none;stroke:#fff;stroke-width:3;stroke-linecap:round;stroke-linejoin:round}
.pa-car__prev{left:-8px}
.pa-car__next{right:-8px}
.pa-car a:focus-visible,.pa-car button:focus-visible{outline:3px solid #FFB93D;outline-offset:2px}
@media (min-width:600px){.pa-car{--pa-n:3;--pa-gap:16px}.pa-car__prev{left:-14px}.pa-car__next{right:-14px}}
@media (min-width:1024px){.pa-car{--pa-n:4;--pa-gap:20px}.pa-car__arrow{top:30%}.pa-car__name{font-size:16px}}
@media (prefers-reduced-motion:reduce){.pa-car__track{scroll-behavior:auto}}
</style>
CSS;
		$js = <<<'JS'
<script id="proasin-carrusel-js">
(function(){
var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
function init(root){
var track=root.querySelector('.pa-car__track');
var prev=root.querySelector('.pa-car__prev');
var next=root.querySelector('.pa-car__next');
if(!track)return;
var paused=false,timer=null,resume=null;
function step(){var it=track.querySelector('.pa-car__item');if(!it)return track.clientWidth;var g=parseFloat(getComputedStyle(track).columnGap)||0;return it.getBoundingClientRect().width+g;}
function atEnd(){return track.scrollLeft+track.clientWidth>=track.scrollWidth-4;}
function go(dir){
if(dir>0&&atEnd()){track.scrollTo({left:0,behavior:reduce?'auto':'smooth'});return;}
if(dir<0&&track.scrollLeft<=4){track.scrollTo({left:track.scrollWidth,behavior:reduce?'auto':'smooth'});return;}
track.scrollBy({left:dir*step(),behavior:reduce?'auto':'smooth'});
}
if(prev)prev.addEventListener('click',function(){go(-1);});
if(next)next.addEventListener('click',function(){go(1);});
function stop(){paused=true;if(resume){clearTimeout(resume);resume=null;}}
function later(ms){if(resume)clearTimeout(resume);resume=setTimeout(function(){paused=false;},ms||2500);}
root.addEventListener('mouseenter',stop);
root.addEventListener('mouseleave',function(){later(300);});
root.addEventListener('focusin',stop);
root.addEventListener('focusout',function(){later(300);});
root.addEventListener('touchstart',stop,{passive:true});
root.addEventListener('touchend',function(){later(4000);},{passive:true});
if(!reduce){
timer=setInterval(function(){if(paused||document.hidden)return;var r=root.getBoundingClientRect();if(r.bottom<0||r.top>window.innerHeight)return;go(1);},4000);
}
}
function boot(){var l=document.querySelectorAll('.pa-car');for(var i=0;i<l.length;i++){init(l[i]);}}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',boot);}else{boot();}
})();
</script>
JS;
		return $css . $js;
	}

	function proasin_carrusel_shortcode( $atts ) {
		static $printed = false;
		if ( ! function_exists( 'wc_get_products' ) ) {
			return '';
		}
		$atts   = shortcode_atts( array( 'limite' => 12 ), $atts, 'proasin_carrusel' );
		$limite = max( 1, min( 24, absint( $atts['limite'] ) ) );

		$collect = function ( $args, $exclude, $need ) {
			$out   = array();
			$args += array(
				'status'     => 'publish',
				'visibility' => 'visible',
				'limit'      => $need * 3,
				'orderby'    => 'date',
				'order'      => 'DESC',
				'exclude'    => $exclude,
			);
			foreach ( wc_get_products( $args ) as $p ) {
				if ( $p->get_image_id() && count( $out ) < $need ) {
					$out[ $p->get_id() ] = $p;
				}
			}
			return $out;
		};

		$products = $collect( array( 'featured' => true ), array(), $limite );
		if ( count( $products ) < 8 ) {
			$more     = $collect( array(), array_keys( $products ), $limite - count( $products ) );
			$products = $products + $more;
		}
		if ( ! $products ) {
			return '';
		}

		$html = '';
		if ( ! $printed ) {
			$printed = true;
			$html   .= proasin_carrusel_assets();
		}
		$arrow_l = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7"/></svg>';
		$arrow_r = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7"/></svg>';

		$html .= '<section class="pa-car" role="region" aria-label="' . esc_attr__( 'Carrusel de productos', 'proasin' ) . '">';
		$html .= '<h2 class="pa-car__title">' . esc_html__( 'Productos de aseo', 'proasin' ) . '</h2>';
		$html .= '<div class="pa-car__wrap">';
		$html .= '<button type="button" class="pa-car__arrow pa-car__prev" aria-label="Anterior">' . $arrow_l . '</button>';
		$html .= '<ul class="pa-car__track">';
		foreach ( $products as $p ) {
			$url   = get_permalink( $p->get_id() );
			$name  = $p->get_name();
			$img   = wp_get_attachment_image( $p->get_image_id(), 'woocommerce_thumbnail', false, array( 'alt' => $name, 'loading' => 'lazy', 'decoding' => 'async' ) );
			$price = $p->get_price() !== '' ? $p->get_price_html() : '';
			$html .= '<li class="pa-car__item"><div class="pa-car__card">';
			$html .= '<a class="pa-car__img" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . $img . '</a>';
			$html .= '<div class="pa-car__body">';
			$html .= '<h3 class="pa-car__name"><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></h3>';
			$html .= '<div class="pa-car__price">' . wp_kses_post( $price ) . '</div>';
			$html .= '<a class="pa-car__btn" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( 'Ver producto: ' . $name ) . '">' . esc_html__( 'Ver producto', 'proasin' ) . '</a>';
			$html .= '</div></div></li>';
		}
		$html .= '</ul>';
		$html .= '<button type="button" class="pa-car__arrow pa-car__next" aria-label="Siguiente">' . $arrow_r . '</button>';
		$html .= '</div></section>';
		return $html;
	}
	add_shortcode( 'proasin_carrusel', 'proasin_carrusel_shortcode' );
}
