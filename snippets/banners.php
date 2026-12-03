if ( ! function_exists( 'proasin_banners_shortcode' ) ) {

	function proasin_banners_css() {
		return <<<'CSS'
<style id="proasin-bn-css">
.pa-bn{position:relative;max-width:1240px;margin:22px auto;padding:0 16px;font-family:Cabin,sans-serif}
.pa-bn *{box-sizing:border-box}
.pa-bn__track{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;border-radius:18px;scrollbar-width:none;-webkit-overflow-scrolling:touch}
.pa-bn__track::-webkit-scrollbar{display:none}
.pa-bn__slide{flex:0 0 100%;scroll-snap-align:start;display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:12px;min-height:380px;padding:34px 64px;color:#fff}
.pa-bn__slide--b1{background:linear-gradient(120deg,#0E2947 0%,#0A4BB0 55%,#0062EE 100%)}
.pa-bn__slide--b2{background:linear-gradient(120deg,#0062EE 0%,#2E8BFF 55%,#6CC2FF 100%)}
.pa-bn__slide--b3{background:linear-gradient(120deg,#0E2947 0%,#12365F 60%,#1B4B80 100%)}
.pa-bn__slide--b4{background:linear-gradient(120deg,#F3FAF1 0%,#E4F3FF 60%,#D3EBFF 100%);color:#0E2947}
.pa-bn__slide--b4 .pa-bn__kicker{color:#2E9E3F}
.pa-bn__slide--b4 .pa-bn__title{color:#0E2947;font-size:46px}
.pa-bn__slide--b4 .pa-bn__text{color:#14263D}
.pa-bn__slide--b4 .pa-bn__btn{background:#0062EE;color:#fff!important}
.pa-bn__slide--b4 .pa-bn__art img{filter:drop-shadow(0 10px 14px rgba(14,41,71,.22))}
.pa-bn__chips{list-style:none;display:flex;flex-wrap:wrap;gap:8px;margin:0 0 20px;padding:0}
.pa-bn__chips li{background:#fff;color:#0E2947;border:2px solid #CFE6D3;border-radius:999px;padding:7px 14px;font-size:15px;font-weight:700;line-height:1.2;margin:0}
.pa-bn__kicker{display:inline-block;margin:0 0 10px;font-size:14px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#FFB93D}
.pa-bn__title{margin:0 0 12px;font-family:Cabin,sans-serif;font-size:54px;line-height:1.05;font-weight:800;color:#fff}
.pa-bn__text{margin:0 0 22px;font-size:20px;line-height:1.45;color:#fff;max-width:480px}
.pa-bn__btn{display:inline-block;background:#FFB93D;color:#0E2947!important;font-weight:800;font-size:18px;line-height:1;padding:15px 28px;border-radius:999px;text-decoration:none!important;box-shadow:0 4px 14px rgba(0,0,0,.25);transition:transform .15s,background .15s}
.pa-bn__btn:hover,.pa-bn__btn:focus-visible{background:#ffc95e;transform:translateY(-2px)}
.pa-bn__btn--wa{background:#25D366;color:#fff!important}
.pa-bn__btn--wa:hover,.pa-bn__btn--wa:focus-visible{background:#38e07a}
.pa-bn__art{display:flex;justify-content:center;align-items:flex-end;min-width:0}
.pa-bn__art img{display:block;width:100%;max-width:520px;height:auto;max-height:330px;object-fit:contain;filter:drop-shadow(0 10px 18px rgba(0,0,0,.25))}
.pa-bn__nav{position:absolute;top:50%;transform:translateY(-50%);z-index:2;width:44px;height:44px;border:0;border-radius:50%;background:rgba(255,255,255,.92);color:#0E2947;font-size:24px;line-height:1;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,.3)}
.pa-bn__nav:hover,.pa-bn__nav:focus-visible{background:#fff;outline:3px solid #FFB93D;outline-offset:2px}
.pa-bn__prev{left:28px}
.pa-bn__next{right:28px}
.pa-bn__ctl{position:absolute;left:0;right:0;bottom:14px;z-index:2;display:flex;justify-content:center;align-items:center;gap:8px}
.pa-bn__dot{width:12px;height:12px;border:0;padding:0;border-radius:50%;background:rgba(255,255,255,.5);cursor:pointer}
.pa-bn__dot[aria-current="true"]{background:#FFB93D;width:28px;border-radius:8px}
.pa-bn__pause{border:0;background:rgba(255,255,255,.85);color:#0E2947;border-radius:999px;font-size:12px;font-weight:700;padding:5px 10px;margin-left:10px;cursor:pointer}
.pa-bn a:focus-visible,.pa-bn button:focus-visible{outline:3px solid #FFB93D;outline-offset:2px}
@media (max-width:767px){
.pa-bn{margin:14px auto;padding:0 10px}
.pa-bn__slide{grid-template-columns:1fr;gap:6px;min-height:0;padding:26px 20px 52px;text-align:center}
.pa-bn__title{font-size:34px}
.pa-bn__slide--b4 .pa-bn__title{font-size:30px}
.pa-bn__chips{justify-content:center}
.pa-bn__text{font-size:16px;margin:0 auto 16px}
.pa-bn__btn{font-size:16px;padding:13px 22px}
.pa-bn__art{order:2}
.pa-bn__art img{max-height:190px}
.pa-bn__nav{display:none}
}
@media (prefers-reduced-motion:reduce){.pa-bn__track{scroll-behavior:auto}}
</style>
CSS;
	}

	function proasin_banners_js() {
		return <<<'JS'
<script>
(function(){
document.querySelectorAll('.pa-bn').forEach(function(root){
  if(root.dataset.ready){return;} root.dataset.ready='1';
  var track=root.querySelector('.pa-bn__track'), slides=root.querySelectorAll('.pa-bn__slide'), dots=root.querySelectorAll('.pa-bn__dot'), pauseBtn=root.querySelector('.pa-bn__pause');
  var n=slides.length, timer=null, paused=window.matchMedia('(prefers-reduced-motion: reduce)').matches, hold=false;
  function idx(){return Math.round(track.scrollLeft/track.clientWidth);}
  function go(i){track.scrollTo({left:((i%n)+n)%n*track.clientWidth});}
  function mark(){var i=idx();dots.forEach(function(d,k){d.setAttribute('aria-current',k===i?'true':'false');});}
  function setLabel(){if(pauseBtn){pauseBtn.textContent=paused?'Reanudar':'Pausar';pauseBtn.setAttribute('aria-label',paused?'Reanudar carrusel':'Pausar carrusel');}}
  function start(){stop();if(paused||hold||n<2){return;}timer=setInterval(function(){go(idx()+1);},6000);}
  function stop(){if(timer){clearInterval(timer);timer=null;}}
  root.querySelector('.pa-bn__prev').addEventListener('click',function(){go(idx()-1);});
  root.querySelector('.pa-bn__next').addEventListener('click',function(){go(idx()+1);});
  dots.forEach(function(d,k){d.addEventListener('click',function(){go(k);});});
  if(pauseBtn){pauseBtn.addEventListener('click',function(){paused=!paused;setLabel();start();});}
  var t; track.addEventListener('scroll',function(){clearTimeout(t);t=setTimeout(mark,80);},{passive:true});
  ['mouseenter','focusin','touchstart'].forEach(function(e){root.addEventListener(e,function(){hold=true;stop();},{passive:true});});
  ['mouseleave','focusout','touchend'].forEach(function(e){root.addEventListener(e,function(){hold=false;start();},{passive:true});});
  document.addEventListener('visibilitychange',function(){if(document.hidden){stop();}else{start();}});
  window.addEventListener('resize',function(){track.style.scrollBehavior='auto';go(idx());track.style.scrollBehavior='';});
  setLabel();mark();start();
});
})();
</script>
JS;
	}

	function proasin_banners_shortcode() {
		$wa     = 'https://wa.me/56940557677?text=' . rawurlencode( 'Hola, quiero hacer un pedido' );
		$cat    = function_exists( 'get_term_link' ) ? get_term_link( 'piscinas', 'product_cat' ) : '';
		$shop   = home_url( '/tienda/' );
		$slides = array(
			array( 'id' => 257, 'bg' => 'b4', 'kicker' => 'Aromas que se sienten', 'title' => 'Limpieza, frescura y bienestar para tu hogar',
				'text' => 'Productos de alta calidad que dejan un aroma increíble y una limpieza profunda en cada rincón.', 'chips' => array( 'Calidad que se nota', 'Rico aroma', 'Alto rendimiento' ),
				'btn' => 'Ver productos', 'url' => $shop, 'wa' => false ),
			array( 'id' => 249, 'bg' => 'b1', 'kicker' => 'Rinde más, gasta menos', 'title' => 'Rinde el doble',
				'text' => 'Fórmulas pensadas para rendir el doble que un detergente común.', 'btn' => 'Ver productos', 'url' => $shop, 'wa' => false ),
			array( 'id' => 250, 'bg' => 'b2', 'kicker' => 'Línea Clorysol', 'title' => 'Todo para tu piscina',
				'text' => 'Cloro, algicida, decantador y regulador de pH.', 'btn' => 'Ver piscinas', 'url' => is_wp_error( $cat ) || ! $cat ? $shop : $cat, 'wa' => false ),
			array( 'id' => 251, 'bg' => 'b3', 'kicker' => 'Atención directa', 'title' => 'Pide por WhatsApp',
				'text' => 'Envíos rápidos en la Región Metropolitana y atención personalizada.', 'btn' => 'Escribir por WhatsApp', 'url' => $wa, 'wa' => true ),
		);
		$n    = count( $slides );
		$html = '';
		if ( empty( $GLOBALS['proasin_bn_done'] ) ) {
			$GLOBALS['proasin_bn_done'] = true;
			$html .= proasin_banners_css();
		}
		$html .= '<section class="pa-bn" role="region" aria-roledescription="carrusel" aria-label="Novedades de PROASIN">';
		$html .= '<div class="pa-bn__track" tabindex="0">';
		foreach ( $slides as $i => $s ) {
			$img   = wp_get_attachment_image( $s['id'], 'full', false, array( 'alt' => '', 'loading' => 0 === $i ? 'eager' : 'lazy', 'decoding' => 'async', 'fetchpriority' => 0 === $i ? 'high' : 'low' ) );
			$ext   = $s['wa'] ? ' target="_blank" rel="noopener"' : '';
			$html .= '<div class="pa-bn__slide pa-bn__slide--' . esc_attr( $s['bg'] ) . '" role="group" aria-roledescription="diapositiva" aria-label="' . esc_attr( ( $i + 1 ) . ' de ' . $n ) . '">';
			$html .= '<div class="pa-bn__copy"><span class="pa-bn__kicker">' . esc_html( $s['kicker'] ) . '</span>';
			$html .= '<h2 class="pa-bn__title">' . esc_html( $s['title'] ) . '</h2><p class="pa-bn__text">' . esc_html( $s['text'] ) . '</p>';
			if ( ! empty( $s['chips'] ) ) {
				$html .= '<ul class="pa-bn__chips">';
				foreach ( $s['chips'] as $chip ) {
					$html .= '<li>' . esc_html( $chip ) . '</li>';
				}
				$html .= '</ul>';
			}
			$html .= '<a class="pa-bn__btn' . ( $s['wa'] ? ' pa-bn__btn--wa' : '' ) . '" href="' . esc_url( $s['url'] ) . '"' . $ext . '>' . esc_html( $s['btn'] ) . '</a></div>';
			$html .= '<div class="pa-bn__art">' . $img . '</div></div>';
		}
		$html .= '</div>';
		$html .= '<button type="button" class="pa-bn__nav pa-bn__prev" aria-label="Anterior">&#8249;</button><button type="button" class="pa-bn__nav pa-bn__next" aria-label="Siguiente">&#8250;</button>';
		$html .= '<div class="pa-bn__ctl">';
		for ( $k = 0; $k < $n; $k++ ) {
			$html .= '<button type="button" class="pa-bn__dot" aria-label="' . esc_attr( 'Ir a la diapositiva ' . ( $k + 1 ) ) . '" aria-current="' . ( 0 === $k ? 'true' : 'false' ) . '"></button>';
		}
		$html .= '<button type="button" class="pa-bn__pause">Pausar</button></div></section>';
		$html .= proasin_banners_js();
		return $html;
	}
	add_shortcode( 'proasin_banners', 'proasin_banners_shortcode' );
}
