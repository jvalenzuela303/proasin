add_action( 'astra_footer_before', function () {
	$logo = wp_get_attachment_image_url( (int) get_option( 'site_logo' ), 'full' );
	$u    = function ( $id, $ancla = '' ) {
		$l = get_permalink( $id );
		return $l ? $l . $ancla : home_url( '/' );
	};
	$orden = array( 'Ceras y mantenedores de pisos', 'Desengrasantes y limpieza industrial', 'Cloros y desinfectantes', 'Cocina y lavalozas', 'Ropa: detergentes y suavizantes', 'Vidrios, muebles y multiuso', 'Automotriz', 'Piscinas', 'Insecticidas y ambientadores' );
	$cats  = array();
	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $orden as $n ) {
				foreach ( $terms as $t ) {
					if ( $t->name === $n ) {
						$l = get_term_link( $t );
						if ( ! is_wp_error( $l ) ) {
							$cats[] = '<li><a href="' . esc_url( $l ) . '">' . esc_html( $t->name ) . '</a></li>';
						}
					}
				}
			}
		}
	}
	$wa1 = 'https://wa.me/56940557677';
	$wa2 = 'https://wa.me/56982819204';
	$ig  = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg>';
	$fb  = '<svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true" focusable="false"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H8v3h2.4V21h3.1z"/></svg>';
	?>
<style id="pa-pie-css">
.site-footer,#colophon{display:none!important}
.pa-pie{background:#0E2947;color:#E4EDFB;font-family:Cabin,sans-serif;border-top:4px solid #FFB93D;margin-top:30px}
.pa-pie *{box-sizing:border-box}
.pa-pie a{color:#E4EDFB;text-decoration:none}
.pa-pie a:hover,.pa-pie a:focus-visible{color:#FFB93D;text-decoration:underline}
.pa-pie__in{max-width:1240px;margin:0 auto;padding:44px 20px 26px;display:grid;grid-template-columns:1.3fr 1fr 1fr 1.3fr;gap:34px}
.pa-pie .pa-pie__logo{height:70px!important;width:auto!important;max-width:none;display:block;margin:0 0 12px}
.pa-pie__lema{margin:0 0 16px;font-size:16px;line-height:1.5;max-width:300px}
.pa-pie h2{margin:0 0 14px;font-family:Cabin,sans-serif;font-size:17px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;color:#FFB93D}
.pa-pie ul{list-style:none;margin:0;padding:0}
.pa-pie li{margin:0 0 9px;font-size:15.5px;line-height:1.35}
.pa-pie__soc{display:flex;gap:10px}
.pa-pie__soc a{display:flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:50%;border:2px solid #FFB93D;color:#FFB93D}
.pa-pie__soc a:hover,.pa-pie__soc a:focus-visible{background:#FFB93D;color:#0E2947;text-decoration:none}
.pa-pie__ret{margin:14px 0 0;font-size:15px;line-height:1.5;background:rgba(255,255,255,.07);border-radius:12px;padding:12px 14px}
.pa-pie__bar{border-top:1px solid rgba(255,255,255,.14);max-width:1240px;margin:0 auto;padding:16px 20px 22px;display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px 20px;font-size:14px;color:#BBD0F2}
@media (max-width:1023px){.pa-pie__in{grid-template-columns:1fr 1fr;gap:28px}}
@media (max-width:599px){.pa-pie__in{grid-template-columns:1fr;padding:34px 18px 18px}.pa-pie__bar{justify-content:center;text-align:center}}
</style>
<footer class="pa-pie" aria-label="Pie de página">
  <div class="pa-pie__in">
    <section aria-label="PROASIN">
      <?php if ( $logo ) : ?><img class="pa-pie__logo" src="<?php echo esc_url( $logo ); ?>" alt="PROASIN" loading="lazy"><?php endif; ?>
      <p class="pa-pie__lema">Soluciones de aseo para hogar y empresa: calidad, buen rendimiento y precios convenientes.</p>
      <div class="pa-pie__soc">
        <a href="https://www.instagram.com/proasinredes/" target="_blank" rel="noopener noreferrer" aria-label="PROASIN en Instagram" title="Instagram"><?php echo $ig; // phpcs:ignore ?></a>
        <a href="https://www.facebook.com/profile.php?id=100092008603842" target="_blank" rel="noopener noreferrer" aria-label="PROASIN en Facebook" title="Facebook"><?php echo $fb; // phpcs:ignore ?></a>
      </div>
    </section>
    <nav aria-label="Categorías"><h2>Tienda</h2><ul><?php echo implode( '', $cats ); // phpcs:ignore ?></ul></nav>
    <nav aria-label="Ayuda"><h2>Ayuda</h2><ul>
      <li><a href="<?php echo esc_url( $u( 227, '#como-comprar' ) ); ?>">Cómo comprar</a></li>
      <li><a href="<?php echo esc_url( $u( 227, '#politica-despacho' ) ); ?>">Políticas de despacho</a></li>
      <li><a href="<?php echo esc_url( $u( 291 ) ); ?>">Cambios y devoluciones</a></li>
      <li><a href="<?php echo esc_url( $u( 227, '#preguntas-frecuentes' ) ); ?>">Preguntas frecuentes</a></li>
      <li><a href="<?php echo esc_url( $u( 226 ) ); ?>">Quiénes somos</a></li>
      <li><a href="<?php echo esc_url( $u( 271 ) ); ?>">Para empresas</a></li>
      <li><a href="<?php echo esc_url( $u( 229 ) ); ?>">Términos y privacidad</a></li>
      <li><a href="<?php echo esc_url( $u( 11 ) ); ?>">Mi cuenta</a></li>
    </ul></nav>
    <section aria-label="Contacto"><h2>Contacto</h2><ul>
      <li><a href="<?php echo esc_url( $wa1 ); ?>" target="_blank" rel="noopener">WhatsApp +56 9 4055 7677</a></li>
      <li><a href="<?php echo esc_url( $wa2 ); ?>" target="_blank" rel="noopener">WhatsApp +56 9 8281 9204</a></li>
      <li><a href="mailto:ventas@puntoproasin.cl">ventas@puntoproasin.cl</a></li>
    </ul>
    <p class="pa-pie__ret"><strong>Retiro de pedidos</strong><br>Tome 0764, La Granja<br>Lunes a viernes, 8:00 a 18:30 hrs</p></section>
  </div>
  <div class="pa-pie__bar"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> PROASIN · Soluciones de aseo para hogar y empresa</span><span>Despacho gratis desde $30.000 · Pago por transferencia bancaria</span></div>
</footer>
	<?php
}, 5 );
