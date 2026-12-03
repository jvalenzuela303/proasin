add_filter( 'the_content', function ( $content ) {
	if ( ! in_the_loop() || ! is_main_query() || ! function_exists( 'is_cart' ) ) {
		return $content;
	}
	if ( ! ( is_cart() || is_checkout() ) || is_wc_endpoint_url( 'order-received' ) ) {
		return $content;
	}
	$css  = '<style>.pa-ship-note{background:#EEF2F8;border-left:5px solid #FFB93D;border-radius:0 12px 12px 0;padding:16px 20px;margin:0 0 24px;font-size:17px;line-height:1.55;color:#14263D}';
	$css .= '.pa-envio{background:#fff;border:1px solid #E1E8F2;border-radius:14px;padding:14px 18px 16px;margin:0 0 14px;font-size:17px;color:#14263D}.pa-envio[hidden]{display:none}';
	$css .= '.pa-envio__bar{height:12px;border-radius:999px;background:#E6ECF4;overflow:hidden;margin-top:10px}.pa-envio__fill{display:block;height:100%;width:0;background:linear-gradient(90deg,#FFB93D,#FFD27A);border-radius:999px;transition:width .5s ease}.pa-envio.ok .pa-envio__fill{background:linear-gradient(90deg,#25D366,#6EE7A0)}</style>';
	$barra = '<div id="pa-envio-barra" class="pa-envio" role="status" aria-live="polite" hidden><span class="pa-envio__txt"></span><span class="pa-envio__bar" style="display:block"><span class="pa-envio__fill"></span></span></div>';
	$nota  = '<div class="pa-ship-note" role="note"><strong>Despacho gratis desde $30.000.</strong> En compras menores no hacemos despachos a domicilio: puedes elegir <strong>retiro en Tome 0764, La Granja</strong> (lunes a viernes, 8:00 a 18:30 hrs). El plazo de entrega es de 48 horas desde la confirmación del pago.</div>';
	return $css . $barra . $nota . $content;
}, 5 );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_cart' ) || ! ( is_cart() || is_checkout() ) || is_wc_endpoint_url( 'order-received' ) ) {
		return;
	}
	?>
<script id="pa-envio-js">
(function(){
var UMBRAL=30000;
function fmt(n){return '$'+Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g,'.');}
function render(total){
  var box=document.getElementById('pa-envio-barra');
  if(!box){return;}
  if(!(total>0)){box.hidden=true;return;}
  var falta=Math.max(0,UMBRAL-total),pct=Math.min(100,Math.round(total/UMBRAL*100));
  box.hidden=false;
  box.querySelector('.pa-envio__txt').innerHTML=falta>0?'¡Te faltan <strong>'+fmt(falta)+'</strong> para tener <strong>despacho gratis</strong>!':'¡Tu compra tiene <strong>despacho gratis</strong>!';
  box.querySelector('.pa-envio__fill').style.width=pct+'%';
  box.classList.toggle('ok',falta===0);
}
function leer(){
  try{
    var t=window.wp.data.select('wc/store/cart').getCartTotals();
    var u=Math.pow(10,t.currency_minor_unit||0);
    render(((parseInt(t.total_items,10)||0)-(parseInt(t.total_discount,10)||0))/u);
  }catch(e){}
}
var n=0,h=setInterval(function(){
  if(window.wp&&window.wp.data&&window.wp.data.select&&window.wp.data.select('wc/store/cart')){clearInterval(h);leer();window.wp.data.subscribe(leer);}
  else if(++n>80){clearInterval(h);}
},250);
})();
</script>
	<?php
}, 60 );
