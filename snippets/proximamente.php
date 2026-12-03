if ( ! function_exists( 'proasin_proximamente_html' ) ) {

	function proasin_proximamente_html() {
		$logo   = wp_get_attachment_image_url( (int) get_option( 'site_logo' ), 'full' );
		$icono  = get_site_icon_url( 192 );
		$wa1    = 'https://wa.me/56940557677?text=' . rawurlencode( 'Hola, quiero hacer un pedido' );
		$wa2    = 'https://wa.me/56982819204?text=' . rawurlencode( 'Hola, quiero hacer un pedido' );
		$art    = array();
		foreach ( array( 257, 249, 250, 251 ) as $id ) {
			$u = wp_get_attachment_image_url( $id, 'full' );
			if ( $u ) {
				$art[] = $u;
			}
		}
		$og     = $art ? $art[0] : $logo;
		$titulo = 'PROASIN – Muy pronto, nuestra tienda online';
		$desc   = 'Soluciones de aseo para hogar y empresa: productos de alta calidad, buen rendimiento y precios convenientes. Pedidos por WhatsApp y envíos en la Región Metropolitana.';
		ob_start();
		?>
<!doctype html>
<html lang="es-CL">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo esc_html( $titulo ); ?></title>
<meta name="robots" content="noindex,nofollow">
<meta name="description" content="<?php echo esc_attr( $desc ); ?>">
<meta property="og:type" content="website"><meta property="og:locale" content="es_CL">
<meta property="og:title" content="<?php echo esc_attr( $titulo ); ?>"><meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
<?php if ( $og ) : ?><meta property="og:image" content="<?php echo esc_url( $og ); ?>"><?php endif; ?>
<?php if ( $icono ) : ?><link rel="icon" href="<?php echo esc_url( $icono ); ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}html,body{margin:0;min-height:100%}
body{font-family:Cabin,system-ui,sans-serif;color:#fff;background:#0E2947;overflow-x:hidden}
.pa-soon{position:relative;min-height:100vh;display:flex;flex-direction:column;background:radial-gradient(1200px 700px at 80% 20%,#1a7cff 0%,rgba(26,124,255,0) 60%),linear-gradient(135deg,#0E2947 0%,#0A4BB0 55%,#0062EE 100%);overflow:hidden}
.pa-bub{position:absolute;inset:0;pointer-events:none;overflow:hidden}
.pa-bub i{position:absolute;bottom:-80px;border-radius:50%;background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.75),rgba(255,255,255,.12) 55%,rgba(255,255,255,.05));border:1px solid rgba(255,255,255,.35);animation:sube linear infinite}
@keyframes sube{0%{transform:translateY(0) translateX(0);opacity:0}10%{opacity:.9}100%{transform:translateY(-115vh) translateX(40px);opacity:0}}
.pa-bub i:nth-child(1){left:6%;width:34px;height:34px;animation-duration:14s}
.pa-bub i:nth-child(2){left:15%;width:70px;height:70px;animation-duration:20s;animation-delay:2s}
.pa-bub i:nth-child(3){left:27%;width:22px;height:22px;animation-duration:11s;animation-delay:5s}
.pa-bub i:nth-child(4){left:38%;width:52px;height:52px;animation-duration:17s;animation-delay:1s}
.pa-bub i:nth-child(5){left:52%;width:28px;height:28px;animation-duration:13s;animation-delay:7s}
.pa-bub i:nth-child(6){left:63%;width:90px;height:90px;animation-duration:24s;animation-delay:3s}
.pa-bub i:nth-child(7){left:74%;width:40px;height:40px;animation-duration:15s;animation-delay:9s}
.pa-bub i:nth-child(8){left:84%;width:60px;height:60px;animation-duration:19s;animation-delay:4s}
.pa-bub i:nth-child(9){left:92%;width:26px;height:26px;animation-duration:12s;animation-delay:6s}
.pa-bub i:nth-child(10){left:45%;width:18px;height:18px;animation-duration:10s;animation-delay:8s}
.pa-main{position:relative;z-index:1;flex:1;display:grid;grid-template-columns:1.05fr .95fr;gap:24px;align-items:center;max-width:1180px;width:100%;margin:0 auto;padding:36px 24px}
.pa-logo{height:84px;width:auto;display:block;margin:0 0 18px;filter:drop-shadow(0 6px 14px rgba(0,0,0,.35))}
.pa-badge{display:inline-block;background:#FFB93D;color:#0E2947;font-weight:800;font-size:14px;letter-spacing:.08em;text-transform:uppercase;border-radius:999px;padding:7px 16px;margin:0 0 16px}
h1{margin:0 0 16px;font-size:clamp(34px,5.4vw,62px);line-height:1.04;font-weight:800}
h1 span{color:#FFB93D}
.pa-lead{margin:0 0 26px;font-size:clamp(17px,2vw,21px);line-height:1.55;max-width:560px;color:#EAF2FF}
.pa-cta{display:flex;flex-wrap:wrap;gap:12px;margin:0 0 22px}
.pa-btn{display:inline-flex;align-items:center;gap:8px;border-radius:999px;font-weight:800;font-size:18px;line-height:1;padding:16px 26px;text-decoration:none;color:#fff;background:#25D366;box-shadow:0 8px 20px rgba(0,0,0,.28);transition:transform .15s,filter .15s}
.pa-btn:hover,.pa-btn:focus-visible{transform:translateY(-2px);filter:brightness(1.07)}
.pa-btn--2{background:rgba(255,255,255,.14);border:2px solid rgba(255,255,255,.75);box-shadow:none}
.pa-soc{display:flex;gap:12px;align-items:center;margin:0 0 6px}
.pa-soc a{display:flex;align-items:center;justify-content:center;width:46px;height:46px;border-radius:50%;border:2px solid #FFB93D;color:#FFB93D;transition:background .2s,color .2s}
.pa-soc a:hover,.pa-soc a:focus-visible{background:#FFB93D;color:#0E2947}
.pa-soc span{font-size:15px;color:#CFE0FF;margin-right:4px}
.pa-show{position:relative;aspect-ratio:1000/560;width:100%;max-width:560px;justify-self:center}
.pa-show::before{content:"";position:absolute;inset:6% 4%;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.42),rgba(255,255,255,0) 68%);filter:blur(6px)}
.pa-show img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;opacity:0;animation:rota 16s infinite;filter:drop-shadow(0 14px 22px rgba(0,0,0,.35))}
.pa-show img:nth-child(1){animation-delay:0s}.pa-show img:nth-child(2){animation-delay:4s}.pa-show img:nth-child(3){animation-delay:8s}.pa-show img:nth-child(4){animation-delay:12s}
@keyframes rota{0%{opacity:0;transform:translateY(14px) scale(.97)}6%{opacity:1;transform:none}25%{opacity:1;transform:none}31%{opacity:0;transform:translateY(-10px) scale(1.02)}100%{opacity:0}}
.pa-foot{position:relative;z-index:1;text-align:center;font-size:14px;color:#BBD0F2;padding:14px 16px 20px}
.pa-foot a{color:#FFB93D;text-decoration:none}
@media (max-width:860px){
.pa-main{grid-template-columns:1fr;text-align:center;padding:28px 18px 8px;gap:8px}
.pa-logo{margin-left:auto;margin-right:auto;height:72px}
.pa-lead{margin-left:auto;margin-right:auto}
.pa-cta,.pa-soc{justify-content:center}
.pa-btn{font-size:17px;padding:15px 22px}
.pa-show{max-width:440px;order:2}
}
@media (prefers-reduced-motion:reduce){.pa-bub i,.pa-show img{animation:none}.pa-show img:first-child{opacity:1}}
</style>
</head>
<body>
<div class="pa-soon">
  <div class="pa-bub" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
  <main class="pa-main">
    <div>
      <?php if ( $logo ) : ?><img class="pa-logo" src="<?php echo esc_url( $logo ); ?>" alt="PROASIN"><?php endif; ?>
      <span class="pa-badge">Nueva tienda online · Muy pronto</span>
      <h1>Tu hogar y tu negocio, <span>más limpios</span> que nunca</h1>
      <p class="pa-lead">Estamos preparando la nueva tienda de <strong>PROASIN</strong>: soluciones de aseo de alta calidad, buen rendimiento y precios convenientes. Mientras tanto, haz tu pedido por WhatsApp. Envíos rápidos en la Región Metropolitana.</p>
      <div class="pa-cta">
        <a class="pa-btn" href="<?php echo esc_url( $wa1 ); ?>" target="_blank" rel="noopener">💬 +56 9 4055 7677</a>
        <a class="pa-btn pa-btn--2" href="<?php echo esc_url( $wa2 ); ?>" target="_blank" rel="noopener">💬 +56 9 8281 9204</a>
      </div>
      <div class="pa-soc">
        <span>Síguenos</span>
        <a href="https://www.instagram.com/proasinredes/" target="_blank" rel="noopener noreferrer" aria-label="PROASIN en Instagram" title="Instagram"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg></a>
        <a href="https://www.facebook.com/profile.php?id=100092008603842" target="_blank" rel="noopener noreferrer" aria-label="PROASIN en Facebook" title="Facebook"><svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H8v3h2.4V21h3.1z"/></svg></a>
      </div>
    </div>
    <div class="pa-show" aria-hidden="true">
      <?php foreach ( $art as $u ) : ?><img src="<?php echo esc_url( $u ); ?>" alt=""><?php endforeach; ?>
    </div>
  </main>
  <footer class="pa-foot">© <?php echo esc_html( gmdate( 'Y' ) ); ?> PROASIN · <a href="mailto:ventas@puntoproasin.cl">ventas@puntoproasin.cl</a></footer>
</div>
</body>
</html>
		<?php
		return ob_get_clean();
	}

	add_action( 'template_redirect', function () {
		if ( is_feed() || is_robots() || is_embed() || ( function_exists( 'is_favicon' ) && is_favicon() ) ) {
			return;
		}
		$admin  = current_user_can( 'manage_options' ) || current_user_can( 'manage_woocommerce' );
		$vista  = $admin && isset( $_GET['vista'] ) && 'proximamente' === $_GET['vista']; // phpcs:ignore WordPress.Security.NonceVerification
		$cerrado = 'yes' === get_option( 'woocommerce_coming_soon' ) && 'yes' !== get_option( 'woocommerce_store_pages_only' );
		if ( ! $vista && ( ! $cerrado || $admin ) ) {
			return;
		}
		nocache_headers();
		status_header( 200 );
		header( 'Content-Type: text/html; charset=utf-8' );
		header( 'X-Robots-Tag: noindex, nofollow' );
		echo proasin_proximamente_html(); // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}, 1 );
}
