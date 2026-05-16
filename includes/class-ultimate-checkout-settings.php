<?php
/**
 * Settings Management for Ultimate Checkout.
 *
 * @package Ultimate_Checkout\Includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Settings class.
 */
class Ultimate_Checkout_Settings {

	/**
	 * Init settings.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_settings_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
	}

	/**
	 * Add menu page under Settings.
	 */
	public static function add_settings_page() {
		add_options_page(
			__( 'Ajustes de Ultimate Checkout', 'ultimate-checkout' ),
			__( 'Ultimate Checkout', 'ultimate-checkout' ),
			'manage_options',
			'ultimate-checkout',
			array( __CLASS__, 'render_settings_page' )
		);
	}

	/**
	 * Register plugin settings.
	 */
	public static function register_settings() {
		$options = array(
			'ultimate_checkout_gmaps_api_key'       => '',
			'ultimate_checkout_primary_color'       => '#6e3d82', // Acento y botones principales.
			'ultimate_checkout_primary_hover'       => '#5c2a70',
			'ultimate_checkout_error_color'         => '#e2401c',
			'ultimate_checkout_secondary_btn_bg'    => '#ffffff',
			'ultimate_checkout_secondary_btn_color' => '#3e3e3e',
			'ultimate_checkout_secondary_btn_border'=> '#222222',
		);

		add_settings_section(
			'ultimate_checkout_section_general',
			__( 'Configuración General', 'ultimate-checkout' ),
			array( __CLASS__, 'section_general_callback' ),
			'ultimate-checkout'
		);

		add_settings_section(
			'ultimate_checkout_section_dni',
			__( 'Consulta DNI Perú', 'ultimate-checkout' ),
			array( __CLASS__, 'section_dni_callback' ),
			'ultimate-checkout'
		);

		// DNI Enable.
		register_setting( 'ultimate_checkout_settings', 'ultimate_checkout_dni_enabled', array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		) );
		add_settings_field(
			'ultimate_checkout_dni_enabled',
			__( 'Habilitar Consulta DNI', 'ultimate-checkout' ),
			array( __CLASS__, 'render_checkbox_field' ),
			'ultimate-checkout',
			'ultimate_checkout_section_dni',
			array(
				'label_for'   => 'ultimate_checkout_dni_enabled',
				'description' => __( 'Agrega un campo de DNI al checkout que autocompleta nombres, apellidos, fecha de nacimiento y género.', 'ultimate-checkout' ),
			)
		);

		// PeruDevs API Key.
		register_setting( 'ultimate_checkout_settings', 'ultimate_checkout_perudevs_api_key', 'sanitize_text_field' );
		add_settings_field(
			'ultimate_checkout_perudevs_api_key',
			__( 'PeruDevs API Key', 'ultimate-checkout' ),
			array( __CLASS__, 'render_input_field' ),
			'ultimate-checkout',
			'ultimate_checkout_section_dni',
			array(
				'label_for'   => 'ultimate_checkout_perudevs_api_key',
				'default'     => '',
				'description' => __( 'Clave API de PeruDevs para consultar datos del DNI. Regístrate en admin.perudevs.com', 'ultimate-checkout' ),
			)
		);

		add_settings_section(
			'ultimate_checkout_section_colors',
			__( 'Personalización Visual (Colores)', 'ultimate-checkout' ),
			array( __CLASS__, 'section_colors_callback' ),
			'ultimate-checkout'
		);

		// Google Maps API Key.
		register_setting( 'ultimate_checkout_settings', 'ultimate_checkout_gmaps_api_key', 'sanitize_text_field' );
		add_settings_field(
			'ultimate_checkout_gmaps_api_key',
			__( 'Google Maps API Key', 'ultimate-checkout' ),
			array( __CLASS__, 'render_input_field' ),
			'ultimate-checkout',
			'ultimate_checkout_section_general',
			array(
				'label_for'   => 'ultimate_checkout_gmaps_api_key',
				'default'     => $options['ultimate_checkout_gmaps_api_key'],
				'description' => __( 'Clave API requerida para el autocompletado de direcciones en el Checkout.', 'ultimate-checkout' ),
			)
		);

		// Colors.
		$color_fields = array(
			'ultimate_checkout_primary_color'       => array(
				'label' => __( 'Color Primario (Acento / Botón de Pago)', 'ultimate-checkout' ),
				'desc'  => __( 'Color principal para los botones de acción, encabezados y elementos activos.', 'ultimate-checkout' ),
			),
			'ultimate_checkout_primary_hover'       => array(
				'label' => __( 'Color Primario Hover', 'ultimate-checkout' ),
				'desc'  => __( 'Color al pasar el cursor sobre los botones principales.', 'ultimate-checkout' ),
			),
			'ultimate_checkout_error_color'         => array(
				'label' => __( 'Color de Notificaciones y Errores', 'ultimate-checkout' ),
				'desc'  => __( 'Color utilizado en textos de campos obligatorios y mensajes de error.', 'ultimate-checkout' ),
			),
			'ultimate_checkout_secondary_btn_bg'    => array(
				'label' => __( 'Fondo Botones Secundarios (Cupones/Login)', 'ultimate-checkout' ),
				'desc'  => __( 'Color de fondo para los botones secundarios.', 'ultimate-checkout' ),
			),
			'ultimate_checkout_secondary_btn_color' => array(
				'label' => __( 'Texto Botones Secundarios', 'ultimate-checkout' ),
				'desc'  => __( 'Color del texto para los botones secundarios.', 'ultimate-checkout' ),
			),
			'ultimate_checkout_secondary_btn_border'=> array(
				'label' => __( 'Borde Botones Secundarios', 'ultimate-checkout' ),
				'desc'  => __( 'Color del borde para los botones secundarios.', 'ultimate-checkout' ),
			),
		);

		foreach ( $color_fields as $key => $data ) {
			register_setting( 'ultimate_checkout_settings', $key, 'sanitize_hex_color' );
			add_settings_field(
				$key,
				$data['label'],
				array( __CLASS__, 'render_color_field' ),
				'ultimate-checkout',
				'ultimate_checkout_section_colors',
				array(
					'label_for'   => $key,
					'default'     => $options[ $key ],
					'description' => $data['desc'],
				)
			);
		}
	}

	/**
	 * Render general section text.
	 */
	public static function section_general_callback() {
		echo '<p>' . esc_html__( 'Configura los accesos y claves externas necesarias para el funcionamiento del checkout.', 'ultimate-checkout' ) . '</p>';
	}

	/**
	 * Render DNI section text.
	 */
	public static function section_dni_callback() {
		echo '<p>' . esc_html__( 'Habilita la consulta de DNI peruano para autocompletar nombres, apellidos, género y fecha de nacimiento del cliente.', 'ultimate-checkout' ) . '</p>';
	}

	/**
	 * Render colors section text.
	 */
	public static function section_colors_callback() {
		echo '<p>' . esc_html__( 'Personaliza la paleta de colores del checkout para adaptarla a la identidad visual de tu tienda.', 'ultimate-checkout' ) . '</p>';
	}

	/**
	 * Render text input field.
	 *
	 * @param array $args Field arguments.
	 */
	public static function render_input_field( $args ) {
		$option = get_option( $args['label_for'] );
		$val    = ( false !== $option ) ? $option : $args['default'];
		printf(
			'<input type="text" id="%1$s" name="%1$s" value="%2$s" class="regular-text" />',
			esc_attr( $args['label_for'] ),
			esc_attr( $val )
		);
		if ( ! empty( $args['description'] ) ) {
			echo '<p class="description">' . esc_html( $args['description'] ) . '</p>';
		}
	}

	/**
	 * Render color picker field.
	 *
	 * @param array $args Field arguments.
	 */
	public static function render_color_field( $args ) {
		$option = get_option( $args['label_for'] );
		$val    = ( false !== $option ) ? $option : $args['default'];
		printf(
			'<input type="color" id="%1$s" name="%1$s" value="%2$s" />',
			esc_attr( $args['label_for'] ),
			esc_attr( $val )
		);
		if ( ! empty( $args['description'] ) ) {
			echo '<p class="description">' . esc_html( $args['description'] ) . '</p>';
		}
	}

	/**
	 * Render checkbox field.
	 *
	 * @param array $args Field arguments.
	 */
	public static function render_checkbox_field( $args ) {
		$option = get_option( $args['label_for'] );
		$checked = ( '1' === $option ) ? 'checked' : '';
		printf(
			'<input type="checkbox" id="%1$s" name="%1$s" value="1" %2$s />',
			esc_attr( $args['label_for'] ),
			$checked
		);
		if ( ! empty( $args['description'] ) ) {
			echo '<p class="description">' . esc_html( $args['description'] ) . '</p>';
		}
	}

	/**
	 * Render admin options page.
	 */
	public static function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Ajustes de Ultimate Checkout', 'ultimate-checkout' ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'ultimate_checkout_settings' );
				do_settings_sections( 'ultimate-checkout' );
				submit_button( __( 'Guardar Cambios', 'ultimate-checkout' ) );
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Helper function to get option value with fallback.
	 *
	 * @param string $key Option key.
	 * @param string $default Default fallback.
	 * @return string
	 */
	public static function get_option( $key, $default = '' ) {
		$defaults = array(
			'ultimate_checkout_gmaps_api_key'       => '',
			'ultimate_checkout_primary_color'       => '#6e3d82',
			'ultimate_checkout_primary_hover'       => '#5c2a70',
			'ultimate_checkout_error_color'         => '#e2401c',
			'ultimate_checkout_secondary_btn_bg'    => '#ffffff',
			'ultimate_checkout_secondary_btn_color' => '#3e3e3e',
			'ultimate_checkout_secondary_btn_border'=> '#222222',
		);
		if ( empty( $default ) && isset( $defaults[ $key ] ) ) {
			$default = $defaults[ $key ];
		}
		$option = get_option( $key );
		return ( false !== $option && '' !== $option ) ? $option : $default;
	}
}
