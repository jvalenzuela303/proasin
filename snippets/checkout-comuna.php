/**
 * Checkout (bloques): comuna como lista de la Región Metropolitana y datos opcionales para factura.
 * Despachamos solo en la RM; la comuna reemplaza a la "Ciudad" libre.
 */
add_action( 'woocommerce_init', function () {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}
	$comunas = array(
		'Alhué', 'Buin', 'Calera de Tango', 'Cerrillos', 'Cerro Navia', 'Colina', 'Conchalí', 'Curacaví', 'El Bosque', 'El Monte',
		'Estación Central', 'Huechuraba', 'Independencia', 'Isla de Maipo', 'La Cisterna', 'La Florida', 'La Granja', 'La Pintana',
		'La Reina', 'Lampa', 'Las Condes', 'Lo Barnechea', 'Lo Espejo', 'Lo Prado', 'Macul', 'Maipú', 'María Pinto', 'Melipilla',
		'Ñuñoa', 'Padre Hurtado', 'Paine', 'Pedro Aguirre Cerda', 'Peñaflor', 'Peñalolén', 'Pirque', 'Providencia', 'Pudahuel',
		'Puente Alto', 'Quilicura', 'Quinta Normal', 'Recoleta', 'Renca', 'San Bernardo', 'San Joaquín', 'San José de Maipo',
		'San Miguel', 'San Pedro', 'San Ramón', 'Santiago', 'Talagante', 'Tiltil', 'Vitacura',
	);
	$opciones = array();
	foreach ( $comunas as $c ) {
		$opciones[] = array( 'value' => sanitize_title( $c ), 'label' => $c );
	}
	woocommerce_register_additional_checkout_field( array(
		'id'          => 'proasin/comuna',
		'label'       => 'Comuna',
		'optionalLabel' => 'Comuna',
		'location'    => 'address',
		'type'        => 'select',
		'required'    => true,
		'placeholder' => 'Selecciona tu comuna',
		'options'     => $opciones,
	) );
	woocommerce_register_additional_checkout_field( array(
		'id'            => 'proasin/rut',
		'label'         => 'RUT (solo si necesitas factura)',
		'optionalLabel' => 'RUT (solo si necesitas factura)',
		'location'      => 'order',
		'type'          => 'text',
		'required'      => false,
	) );
	woocommerce_register_additional_checkout_field( array(
		'id'            => 'proasin/razon_social',
		'label'         => 'Razón social (solo si necesitas factura)',
		'optionalLabel' => 'Razón social (solo si necesitas factura)',
		'location'      => 'order',
		'type'          => 'text',
		'required'      => false,
	) );
} );

// La "Ciudad" libre se reemplaza por la lista de comunas.
add_filter( 'woocommerce_get_country_locale', function ( $locale ) {
	$locale['CL']['city'] = array( 'required' => false, 'hidden' => true );
	$locale['CL']['phone'] = array( 'required' => true, 'label' => 'Teléfono (para coordinar la entrega)' );
	return $locale;
} );
