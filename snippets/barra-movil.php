add_action( 'wp_footer', function () {
	if ( is_admin() || is_feed() ) {
		return;
	}
	$n    = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	$cart = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
	$orden = array( 'Ceras y mantenedores de pisos', 'Desengrasantes y limpieza industrial', 'Cloros y desinfectantes', 'Cocina y lavalozas', 'Ropa: detergentes y suavizantes', 'Vidrios, muebles y multiuso', 'Automotriz', 'Piscinas', 'Insecticidas y ambientadores' );
	$lista = '';
	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $orden as $nombre ) {
				foreach ( $terms as $t ) {
					$l = ( $t->name === $nombre ) ? get_term_link( $t ) : null;
					if ( $l && ! is_wp_error( $l ) ) {
						$lista .= '<li><a href="' . esc_url( $l ) . '">' . esc_html( $t->name ) . '<small>' . (int) $t->count . '</small></a></li>';
					}
				}
			}
		}
	}
	$ic = function ( $d ) {
		return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
	};
	$wa = 'https://wa.me/56940557677?text=' . rawurlencode( 'Hola, quiero consultar por sus productos' );
	?>
<style id="pa-bnav-css">
.pa-bnav,.pa-sheet,.pa-sticky{display:none}
@media (max-width:767px){
body{padding-bottom:74px}
.proasin-wa-float{display:none!important}
.pa-bnav{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:9990;background:#fff;border-top:1px solid #E1E8F2;box-shadow:0 -4px 18px rgba(14,41,71,.14);padding:6px 4px calc(6px + env(safe-area-inset-bottom));font-family:Cabin,sans-serif}
.pa-bnav a,.pa-bnav button{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;min-height:52px;background:none;border:0;color:#0E2947;font:700 11.5px/1.1 Cabin,sans-serif;text-decoration:none;cursor:pointer;position:relative}
.pa-bnav a:active,.pa-bnav button:active{background:#EEF2F8;border-radius:10px}
.pa-bnav .pa-bnav__wa{color:#128C4A}
.pa-bnav__n{position:absolute;top:2px;left:calc(50% + 4px);min-width:18px;height:18px;line-height:18px;padding:0 5px;border-radius:999px;background:#FFB93D;color:#0E2947;font-size:11px;font-weight:800;text-align:center}
.pa-sheet{position:fixed;inset:0;z-index:9995;background:rgba(14,41,71,.55);align-items:flex-end}
.pa-sheet.open{display:flex}
.pa-sheet__box{background:#fff;width:100%;max-height:78vh;overflow:auto;border-radius:20px 20px 0 0;padding:16px 16px calc(20px + env(safe-area-inset-bottom));font-family:Cabin,sans-serif;animation:paSube .22s ease}
@keyframes paSube{from{transform:translateY(40px);opacity:.4}to{transform:none;opacity:1}}
.pa-sheet__top{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
.pa-sheet__top strong{font-size:20px;color:#0E2947}
.pa-sheet .pa-sheet__x{border:0;background:#EEF2F8!important;border-radius:50%;width:38px;height:38px;padding:0;font-size:26px;line-height:1;color:#0E2947!important;cursor:pointer;box-shadow:none}
.pa-sticky button,.pa-bnav button{box-shadow:none}
.pa-sheet ul{list-style:none;margin:0;padding:0}
.pa-sheet li{margin:0;border-bottom:1px solid #EEF2F8}
.pa-sheet li a{display:flex;justify-content:space-between;align-items:center;padding:14px 4px;font-size:17px;font-weight:700;color:#0E2947;text-decoration:none}
.pa-sheet li small{font-size:13px;color:#5A6B80;font-weight:500}
.pa-sheet__all{display:block;margin-top:14px;text-align:center;background:#0062EE;color:#fff!important;border-radius:999px;padding:13px;font-weight:800;text-decoration:none}
.pa-sticky{position:fixed;left:0;right:0;bottom:calc(66px + env(safe-area-inset-bottom));z-index:9980;background:#fff;border-top:1px solid #E1E8F2;box-shadow:0 -3px 14px rgba(14,41,71,.12);padding:8px 12px;gap:10px;align-items:center;font-family:Cabin,sans-serif;transform:translateY(130%);transition:transform .25s ease}
.pa-sticky.show{display:flex;transform:none}
.pa-sticky__t{flex:1;min-width:0;line-height:1.2}
.pa-sticky__t b{display:block;font-size:14px;color:#0E2947;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pa-sticky__t span{font-size:15px;font-weight:800;color:#0062EE}
.pa-sticky button{flex:0 0 auto;border:0;background:#0062EE;color:#fff;font:800 15px/1 Cabin,sans-serif;border-radius:999px;padding:13px 18px;cursor:pointer}
}
</style>
<nav class="pa-bnav" aria-label="Navegación rápida">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo $ic( '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>' ); // phpcs:ignore ?><span>Inicio</span></a>
  <button type="button" id="pa-bnav-cats" aria-haspopup="dialog" aria-expanded="false"><?php echo $ic( '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>' ); // phpcs:ignore ?><span>Categorías</span></button>
  <a class="pa-bnav__wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo $ic( '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>' ); // phpcs:ignore ?><span>WhatsApp</span></a>
  <a href="<?php echo esc_url( $cart ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Carrito, %d productos', $n ) ); ?>"><?php echo $ic( '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.2a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L21 7H6"/>' ); // phpcs:ignore ?><span>Carrito</span><?php if ( $n > 0 ) : ?><i class="pa-bnav__n"><?php echo (int) $n; ?></i><?php endif; ?></a>
</nav>
<div class="pa-sheet" id="pa-sheet" role="dialog" aria-modal="true" aria-label="Categorías" hidden>
  <div class="pa-sheet__box">
    <div class="pa-sheet__top"><strong>Categorías</strong><button type="button" class="pa-sheet__x" aria-label="Cerrar">&times;</button></div>
    <ul><?php echo $lista; // phpcs:ignore ?></ul>
    <a class="pa-sheet__all" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>">Ver toda la tienda</a>
  </div>
</div>
<?php if ( function_exists( 'is_product' ) && is_product() ) : ?>
<div class="pa-sticky" id="pa-sticky" aria-hidden="true"><div class="pa-sticky__t"><b></b><span></span></div><button type="button">Agregar al carrito</button></div>
<?php endif; ?>
<script id="pa-bnav-js">
(function(){
if(!window.matchMedia('(max-width:767px)').matches){return;}
var sheet=document.getElementById('pa-sheet'),btn=document.getElementById('pa-bnav-cats');
function abre(){sheet.hidden=false;sheet.classList.add('open');btn.setAttribute('aria-expanded','true');sheet.querySelector('.pa-sheet__x').focus();}
function cierra(){sheet.classList.remove('open');sheet.hidden=true;btn.setAttribute('aria-expanded','false');btn.focus();}
btn.addEventListener('click',abre);
sheet.querySelector('.pa-sheet__x').addEventListener('click',cierra);
sheet.addEventListener('click',function(e){if(e.target===sheet){cierra();}});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&sheet.classList.contains('open')){cierra();}});
var bar=document.getElementById('pa-sticky');
if(!bar){return;}
var form=document.querySelector('form.cart'),titulo=document.querySelector('.product_title,.entry-title'),precio=document.querySelector('.summary .price');
if(!form){return;}
bar.querySelector('b').textContent=titulo?titulo.textContent.trim():'';
function txt(el){var c=el.cloneNode(true);c.querySelectorAll('.screen-reader-text').forEach(function(x){x.remove();});return c.textContent.replace(/\s+/g,' ').trim();}
function pon(){var p=document.querySelector('.woocommerce-variation-price .price')||precio;bar.querySelector('span').textContent=p?txt(p):'';}
pon();
if(window.jQuery){jQuery(document).on('found_variation reset_data',function(){setTimeout(pon,50);});}
var real=function(){return form.querySelector('.single_add_to_cart_button');};
bar.querySelector('button').addEventListener('click',function(){
  var b=real();
  if(!b||b.disabled||b.classList.contains('disabled')||b.classList.contains('wc-variation-selection-needed')){
    form.scrollIntoView({behavior:'smooth',block:'center'});
    var s=form.querySelector('select');if(s){setTimeout(function(){s.focus();},450);}
  }else{b.click();}
});
if('IntersectionObserver' in window){
  new IntersectionObserver(function(en){var ver=!en[0].isIntersecting;bar.classList.toggle('show',ver);bar.setAttribute('aria-hidden',ver?'false':'true');},{threshold:0}).observe(form);
}
})();
</script>
	<?php
}, 40 );
