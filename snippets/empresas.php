if ( ! function_exists( 'proasin_form_empresas_shortcode' ) ) {

	function proasin_comunas_rm() {
		return array(
			'Alhué', 'Buin', 'Calera de Tango', 'Cerrillos', 'Cerro Navia', 'Colina', 'Conchalí', 'Curacaví', 'El Bosque', 'El Monte',
			'Estación Central', 'Huechuraba', 'Independencia', 'Isla de Maipo', 'La Cisterna', 'La Florida', 'La Granja', 'La Pintana',
			'La Reina', 'Lampa', 'Las Condes', 'Lo Barnechea', 'Lo Espejo', 'Lo Prado', 'Macul', 'Maipú', 'María Pinto', 'Melipilla',
			'Ñuñoa', 'Padre Hurtado', 'Paine', 'Pedro Aguirre Cerda', 'Peñaflor', 'Peñalolén', 'Pirque', 'Providencia', 'Pudahuel',
			'Puente Alto', 'Quilicura', 'Quinta Normal', 'Recoleta', 'Renca', 'San Bernardo', 'San Joaquín', 'San José de Maipo',
			'San Miguel', 'San Pedro', 'San Ramón', 'Santiago', 'Talagante', 'Tiltil', 'Vitacura',
		);
	}

	function proasin_emp_css() {
		if ( ! empty( $GLOBALS['proasin_emp_css_done'] ) ) {
			return '';
		}
		$GLOBALS['proasin_emp_css_done'] = true;
		return <<<'CSS'
<style id="proasin-emp-css">
.pa-form{max-width:820px;margin:0 auto;background:#fff;border:1px solid #E1E8F2;border-radius:18px;padding:26px 24px;box-shadow:0 4px 16px rgba(14,41,71,.07);font-family:Cabin,sans-serif;color:#14263D}
.pa-form *{box-sizing:border-box}
.pa-form__grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.pa-form__f{display:flex;flex-direction:column;gap:6px}
.pa-form__f--full{grid-column:1/-1}
.pa-form label{font-size:15px;font-weight:700;color:#0E2947}
.pa-form label small{font-weight:500;color:#5A6B80}
.pa-form input,.pa-form select,.pa-form textarea{width:100%;font:500 17px/1.3 Cabin,sans-serif;color:#14263D;background:#fff;border:2px solid #CBD6E5;border-radius:12px;padding:12px 14px;min-height:50px}
.pa-form textarea{min-height:130px;resize:vertical}
.pa-form input:focus,.pa-form select:focus,.pa-form textarea:focus{outline:none;border-color:#0062EE;box-shadow:0 0 0 3px rgba(0,98,238,.18)}
.pa-form__trampa{position:absolute!important;left:-9999px!important;width:1px;height:1px;overflow:hidden}
.pa-form__go{margin-top:18px;display:flex;flex-wrap:wrap;gap:12px;align-items:center}
.pa-form button[type=submit]{background:#0062EE!important;color:#fff!important;border:0;border-radius:999px;font:800 18px/1 Cabin,sans-serif;padding:16px 34px;cursor:pointer;box-shadow:0 6px 16px rgba(0,98,238,.3)}
.pa-form button[type=submit]:hover{filter:brightness(1.08)}
.pa-form__wa{display:inline-block;background:#25D366;color:#fff!important;border-radius:999px;font:800 17px/1 Cabin,sans-serif;padding:16px 26px;text-decoration:none!important}
.pa-form__nota{margin:12px 0 0;font-size:14px;color:#5A6B80}
.pa-form-msg{max-width:820px;margin:0 auto 18px;border-radius:12px;padding:14px 18px;font:600 17px/1.45 Cabin,sans-serif}
.pa-form-msg.ok{background:#E3F6EA;border:2px solid #25D366;color:#14532D}
.pa-form-msg.err{background:#FDECEA;border:2px solid #DD1D1D;color:#7A1111}
.pa-banda{max-width:1240px;margin:8px auto 28px;padding:0 16px;font-family:Cabin,sans-serif}
.pa-banda__in{display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;background:linear-gradient(120deg,#0E2947,#0A4BB0);color:#fff;border-radius:20px;padding:28px 32px}
.pa-banda h2{margin:0 0 6px;font-family:Cabin,sans-serif;font-size:28px;line-height:1.2;color:#fff}
.pa-banda p{margin:0;font-size:18px;line-height:1.45;color:#E4EDFB;max-width:640px}
.pa-banda a{display:inline-block;background:#FFB93D;color:#0E2947!important;font-weight:800;font-size:18px;border-radius:999px;padding:15px 30px;text-decoration:none!important;box-shadow:0 6px 16px rgba(0,0,0,.25)}
.pa-banda a:hover{filter:brightness(1.07)}
@media (max-width:700px){.pa-form{padding:20px 16px}.pa-form__grid{grid-template-columns:1fr}.pa-banda__in{padding:22px 20px;text-align:center;justify-content:center}.pa-banda h2{font-size:23px}.pa-banda p{font-size:16px}}
</style>
CSS;
	}

	function proasin_form_empresas_shortcode() {
		$estado = isset( $_GET['cotizacion'] ) ? sanitize_key( wp_unslash( $_GET['cotizacion'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$motivo = isset( $_GET['motivo'] ) ? sanitize_key( wp_unslash( $_GET['motivo'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$textos = array(
			'nonce'  => 'Tu sesión expiró. Vuelve a enviar el formulario.',
			'tiempo' => 'No pudimos validar el envío. Intenta nuevamente.',
			'limite' => 'Enviaste varias solicitudes seguidas. Escríbenos por WhatsApp y te atendemos.',
			'datos'  => 'Revisa que todos los campos estén completos y correctos.',
			'envio'  => 'No pudimos enviar tu solicitud. Escríbenos por WhatsApp o a ventas@puntoproasin.cl.',
		);
		$html = proasin_emp_css();
		if ( 'ok' === $estado ) {
			$html .= '<div class="pa-form-msg ok" role="status" id="cotizar-msg">¡Gracias! Recibimos tu solicitud. Te responderemos pronto por WhatsApp o correo.</div>';
		} elseif ( 'error' === $estado ) {
			$html .= '<div class="pa-form-msg err" role="alert" id="cotizar-msg">' . esc_html( isset( $textos[ $motivo ] ) ? $textos[ $motivo ] : $textos['datos'] ) . '</div>';
		}
		$ts   = time();
		$sig  = wp_hash( 'pa_emp|' . $ts );
		$wa   = 'https://wa.me/56940557677?text=' . rawurlencode( 'Hola, quiero cotizar productos para mi empresa o negocio' );
		$opts = '<option value="">Selecciona tu comuna</option>';
		foreach ( proasin_comunas_rm() as $c ) {
			$opts .= '<option value="' . esc_attr( $c ) . '">' . esc_html( $c ) . '</option>';
		}
		ob_start();
		?>
<form class="pa-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="cotizar-form">
  <input type="hidden" name="action" value="proasin_empresas">
  <?php wp_nonce_field( 'proasin_empresas' ); ?>
  <input type="hidden" name="t" value="<?php echo esc_attr( $ts . '|' . $sig ); ?>">
  <input type="hidden" name="volver" value="<?php echo esc_url( get_permalink() ); ?>">
  <div class="pa-form__trampa" aria-hidden="true"><label>No completar este campo<input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label></div>
  <div class="pa-form__grid">
    <div class="pa-form__f"><label for="pe-empresa">Empresa o negocio</label><input id="pe-empresa" name="empresa" type="text" required maxlength="120" autocomplete="organization"></div>
    <div class="pa-form__f"><label for="pe-nombre">Tu nombre</label><input id="pe-nombre" name="nombre" type="text" required maxlength="100" autocomplete="name"></div>
    <div class="pa-form__f"><label for="pe-tel">WhatsApp o teléfono</label><input id="pe-tel" name="telefono" type="tel" required maxlength="25" autocomplete="tel" placeholder="+56 9 1234 5678"></div>
    <div class="pa-form__f"><label for="pe-correo">Correo</label><input id="pe-correo" name="correo" type="email" required maxlength="120" autocomplete="email"></div>
    <div class="pa-form__f pa-form__f--full"><label for="pe-comuna">Comuna <small>(opcional)</small></label><select id="pe-comuna" name="comuna"><?php echo $opts; // phpcs:ignore ?></select></div>
    <div class="pa-form__f pa-form__f--full"><label for="pe-msg">¿Qué necesitas?</label><textarea id="pe-msg" name="mensaje" required minlength="10" maxlength="1500" placeholder="Cuéntanos qué productos necesitas y en qué cantidades aproximadas."></textarea></div>
  </div>
  <div class="pa-form__go"><button type="submit">Solicitar cotización</button><a class="pa-form__wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">Prefiero WhatsApp</a></div>
  <p class="pa-form__nota">Usamos tus datos solo para responder tu solicitud.</p>
</form>
		<?php
		return $html . ob_get_clean();
	}

	function proasin_banda_empresas_shortcode() {
		$url = home_url( '/empresas/#cotizar' );
		return proasin_emp_css() . '<section class="pa-banda" aria-label="Para empresas y negocios"><div class="pa-banda__in"><div><h2>¿Compras para tu empresa o negocio?</h2><p>Cuéntanos qué necesitas y te atendemos de forma directa y personalizada.</p></div><a href="' . esc_url( $url ) . '">Solicitar cotización</a></div></section>';
	}

	function proasin_empresas_enviar() {
		$destino = home_url( '/empresas/' );
		$volver  = isset( $_POST['volver'] ) ? esc_url_raw( wp_unslash( $_POST['volver'] ) ) : $destino; // phpcs:ignore WordPress.Security.NonceVerification
		$volver  = wp_validate_redirect( $volver, $destino );
		$fin     = function ( $estado, $motivo = '' ) use ( $volver ) {
			$url = add_query_arg( array_filter( array( 'cotizacion' => $estado, 'motivo' => $motivo ) ), remove_query_arg( array( 'cotizacion', 'motivo' ), $volver ) ) . '#cotizar';
			wp_safe_redirect( $url );
			exit;
		};
		if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'proasin_empresas' ) ) {
			$fin( 'error', 'nonce' );
		}
		if ( ! empty( $_POST['sitio_web'] ) ) {
			$fin( 'ok' ); // robots: se simula éxito sin enviar nada
		}
		$t = isset( $_POST['t'] ) ? explode( '|', sanitize_text_field( wp_unslash( $_POST['t'] ) ) ) : array();
		if ( 2 !== count( $t ) || ! hash_equals( wp_hash( 'pa_emp|' . (int) $t[0] ), (string) $t[1] ) || time() - (int) $t[0] < 4 || time() - (int) $t[0] > 2 * HOUR_IN_SECONDS ) {
			$fin( 'error', 'tiempo' );
		}
		$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x';
		$clave = 'pa_emp_' . md5( $ip );
		$veces = (int) get_transient( $clave );
		if ( $veces >= 3 ) {
			$fin( 'error', 'limite' );
		}
		set_transient( $clave, $veces + 1, HOUR_IN_SECONDS );

		$empresa = sanitize_text_field( wp_unslash( isset( $_POST['empresa'] ) ? $_POST['empresa'] : '' ) );
		$nombre  = sanitize_text_field( wp_unslash( isset( $_POST['nombre'] ) ? $_POST['nombre'] : '' ) );
		$tel     = preg_replace( '/[^0-9+\s\-()]/', '', sanitize_text_field( wp_unslash( isset( $_POST['telefono'] ) ? $_POST['telefono'] : '' ) ) );
		$correo  = sanitize_email( wp_unslash( isset( $_POST['correo'] ) ? $_POST['correo'] : '' ) );
		$comuna  = sanitize_text_field( wp_unslash( isset( $_POST['comuna'] ) ? $_POST['comuna'] : '' ) );
		$msg     = sanitize_textarea_field( wp_unslash( isset( $_POST['mensaje'] ) ? $_POST['mensaje'] : '' ) );
		if ( ! in_array( $comuna, proasin_comunas_rm(), true ) ) {
			$comuna = '';
		}
		if ( strlen( $empresa ) < 2 || strlen( $nombre ) < 2 || strlen( preg_replace( '/\D/', '', $tel ) ) < 8 || ! is_email( $correo ) || strlen( $msg ) < 10 ) {
			$fin( 'error', 'datos' );
		}
		$cuerpo  = "Nueva solicitud de cotización desde puntoproasin.cl (Para empresas)\n\n";
		$cuerpo .= "Empresa o negocio: $empresa\nNombre: $nombre\nWhatsApp / teléfono: $tel\nCorreo: $correo\nComuna: " . ( $comuna ? $comuna : '(no indicada)' ) . "\n\nQué necesita:\n$msg\n\n--\nEnviado el " . wp_date( 'd-m-Y H:i' ) . "\n";
		$cab     = array(
			'Content-Type: text/plain; charset=UTF-8',
			'From: PROASIN <ventas@puntoproasin.cl>',
			'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>', ',' ), '', $nombre ) . ' <' . $correo . '>',
		);
		$ok = wp_mail( 'ventas@puntoproasin.cl', 'Cotización empresas: ' . $empresa, $cuerpo, $cab );
		$fin( $ok ? 'ok' : 'error', $ok ? '' : 'envio' );
	}

	add_action( 'admin_post_nopriv_proasin_empresas', 'proasin_empresas_enviar' );
	add_action( 'admin_post_proasin_empresas', 'proasin_empresas_enviar' );
	add_shortcode( 'proasin_form_empresas', 'proasin_form_empresas_shortcode' );
	add_shortcode( 'proasin_banda_empresas', 'proasin_banda_empresas_shortcode' );
}
