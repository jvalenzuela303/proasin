if ( ! function_exists( 'proasin_gal_urls' ) ) {

	/** URLs (separadas por "|") de las fotos del producto: principal + galería. Vacío si solo hay una. */
	function proasin_gal_urls( $product, $size = 'woocommerce_single', $max = 6 ) {
		if ( ! $product || ! is_object( $product ) ) {
			return '';
		}
		$ids = array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() );
		$ids = array_slice( array_values( array_unique( array_filter( array_map( 'intval', $ids ) ) ) ), 0, $max );
		if ( count( $ids ) < 2 ) {
			return '';
		}
		$urls = array();
		foreach ( $ids as $id ) {
			$u = wp_get_attachment_image_url( $id, $size );
			if ( $u ) {
				$urls[] = $u;
			}
		}
		return count( $urls ) > 1 ? implode( '|', $urls ) : '';
	}

	// Listas de WooCommerce (tienda, categorías, etiquetas, búsqueda): deja las fotos disponibles para el efecto.
	add_action( 'woocommerce_before_shop_loop_item_title', function () {
		global $product;
		$u = proasin_gal_urls( $product, 'woocommerce_thumbnail', 6 );
		if ( $u ) {
			echo '<span class="pa-gal" data-pa-imgs="' . esc_attr( $u ) . '" hidden></span>';
		}
	}, 20 );

	add_action( 'wp_footer', function () {
		?>
<style id="pa-gal-css">
.pa-gal-host{position:relative}
.pa-gal-host img{transition:opacity .18s ease}
.pa-gal-dots{position:absolute;left:0;right:0;bottom:8px;display:flex;justify-content:center;gap:5px;pointer-events:none;opacity:0;transition:opacity .2s}
.pa-gal-host:hover .pa-gal-dots{opacity:1}
.pa-gal-dots i{width:7px;height:7px;border-radius:50%;background:rgba(14,41,71,.28);box-shadow:0 0 0 1px rgba(255,255,255,.7)}
.pa-gal-dots i.on{background:#0062EE;width:18px;border-radius:5px}
</style>
<script id="pa-gal-js">
(function(){
if(!window.matchMedia||!window.matchMedia('(hover:hover)').matches||window.matchMedia('(prefers-reduced-motion: reduce)').matches){return;}
var INTERVALO=900;
function init(src){
  var host,img;
  if(src.classList.contains('pa-mv__img')){host=src;img=src.querySelector('img');}
  else{var li=src.closest('li.product');img=li&&li.querySelector('img');host=img&&(img.closest('.astra-shop-thumbnail-wrap')||img.parentElement);}
  if(!host||!img||host.dataset.paGal){return;}
  var urls=(src.getAttribute('data-pa-imgs')||'').split('|').filter(Boolean);
  if(urls.length<2){return;}
  host.dataset.paGal='1';host.classList.add('pa-gal-host');
  var dots=document.createElement('div');dots.className='pa-gal-dots';dots.setAttribute('aria-hidden','true');
  urls.forEach(function(){dots.appendChild(document.createElement('i'));});
  host.appendChild(dots);
  var orig={src:img.getAttribute('src'),srcset:img.getAttribute('srcset'),sizes:img.getAttribute('sizes')};
  var i=0,t=null,cargado=false;
  function marca(){[].forEach.call(dots.children,function(d,k){d.className=k===i?'on':'';});}
  function muestra(n){
    img.style.opacity='0';
    setTimeout(function(){
      img.removeAttribute('srcset');img.removeAttribute('sizes');img.src=urls[n];
      setTimeout(function(){img.style.opacity='1';},40);
    },170);
    marca();
  }
  function start(){
    if(!cargado){urls.forEach(function(u){var p=new Image();p.src=u;});cargado=true;}
    stop();i=0;marca();
    t=setInterval(function(){i=(i+1)%urls.length;muestra(i);},INTERVALO);
  }
  function stop(){
    if(t){clearInterval(t);t=null;}
    if(i!==0||img.getAttribute('src')!==orig.src){
      i=0;img.src=orig.src;
      if(orig.srcset){img.setAttribute('srcset',orig.srcset);}
      if(orig.sizes){img.setAttribute('sizes',orig.sizes);}
      img.style.opacity='1';
    }
    marca();
  }
  host.addEventListener('mouseenter',start);
  host.addEventListener('mouseleave',stop);
  marca();
}
function todo(){document.querySelectorAll('[data-pa-imgs]').forEach(init);}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',todo);}else{todo();}
})();
</script>
		<?php
	}, 50 );
}
