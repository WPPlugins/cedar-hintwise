<?php
/**
 * Settings model: defaults and sanitizing.
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings.
 */
class Hintwise_Settings {

	const OPTION = 'hintwise_settings';

	/**
	 * Request cache.
	 *
	 * @var array|null
	 */
	private static $cache = null;

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'menu_label'       => __( 'Site Guide', 'cedar-hintwise' ),
			'welcome_title'    => __( 'Welcome to your website', 'cedar-hintwise' ),
			'welcome_text'     => __( 'Everything you need to look after this site is in the Site Guide. Stuck? Get in touch — we are happy to help.', 'cedar-hintwise' ),
			'contact_name'     => '',
			'contact_email'    => '',
			'contact_phone'    => '',
			'contact_url'      => '',
			'contact_hours'    => '',
			'dashboard_widget' => true,
			'help_button'      => true,
			'help_position'    => 'right',
			'help_tabs'        => true,
			'delete_docs'      => false,
			// Pro.
			'brand_color'      => '#2f6b4f',
			'brand_logo'       => 0,
			'hide_credit'      => false,
			'menu_icon'        => 'dashicons-book-alt',
			'sync_url'         => '',
			'sync_key'         => '',
			'share_key'        => '',
			'sync_delete'      => true,
		);
	}

	/**
	 * Current settings merged with defaults.
	 *
	 * @return array
	 */
	public static function get() {
		if ( null === self::$cache ) {
			$saved       = get_option( self::OPTION, array() );
			self::$cache = array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );
		}
		return self::$cache;
	}

	/**
	 * Save settings (sanitized).
	 *
	 * @param array $input Raw values.
	 * @return array Saved settings.
	 */
	public static function save( $input ) {
		$clean = self::sanitize( array_merge( self::get(), $input ) );
		update_option( self::OPTION, $clean, false );
		self::$cache = null;
		return self::get();
	}

	/**
	 * Forget the request cache (after option changes made elsewhere).
	 */
	public static function flush() {
		self::$cache = null;
	}

	/**
	 * Sanitize a full settings array.
	 *
	 * @param array $in Raw.
	 * @return array
	 */
	public static function sanitize( $in ) {
		$d   = self::defaults();
		$out = array();

		$out['menu_label'] = sanitize_text_field( $in['menu_label'] ?? '' );
		if ( '' === $out['menu_label'] ) {
			$out['menu_label'] = $d['menu_label'];
		}
		$out['menu_label']    = Hintwise_Text::sub( $out['menu_label'], 0, 40 );
		$out['welcome_title'] = sanitize_text_field( $in['welcome_title'] ?? '' );
		$out['welcome_text']  = sanitize_textarea_field( $in['welcome_text'] ?? '' );
		$out['contact_name']  = sanitize_text_field( $in['contact_name'] ?? '' );
		$out['contact_email'] = sanitize_email( $in['contact_email'] ?? '' );
		$out['contact_phone'] = preg_replace( '/[^0-9+()\-.\s]/', '', sanitize_text_field( $in['contact_phone'] ?? '' ) );
		$out['contact_url']   = esc_url_raw( $in['contact_url'] ?? '' );
		$out['contact_hours'] = sanitize_text_field( $in['contact_hours'] ?? '' );

		foreach ( array( 'dashboard_widget', 'help_button', 'help_tabs', 'delete_docs', 'hide_credit', 'sync_delete' ) as $k ) {
			$out[ $k ] = ! empty( $in[ $k ] );
		}
		$out['help_position'] = in_array( $in['help_position'] ?? '', array( 'left', 'right' ), true ) ? $in['help_position'] : 'right';

		$color              = sanitize_hex_color( $in['brand_color'] ?? '' );
		$out['brand_color'] = $color ? $color : $d['brand_color'];
		$out['brand_logo']  = absint( $in['brand_logo'] ?? 0 );
		$icon               = sanitize_key( $in['menu_icon'] ?? '' );
		$out['menu_icon']   = 0 === strpos( $icon, 'dashicons-' ) ? $icon : $d['menu_icon'];
		$out['sync_url']    = esc_url_raw( $in['sync_url'] ?? '' );
		$out['sync_key']    = preg_replace( '/[^A-Za-z0-9]/', '', (string) ( $in['sync_key'] ?? '' ) );
		$out['share_key']   = preg_replace( '/[^A-Za-z0-9]/', '', (string) ( $in['share_key'] ?? '' ) );
		return $out;
	}

	/**
	 * Sanitize posted form input: each setting with its own rule (see sanitize()), plus any
	 * extra scalar flags (e.g. Pro's "create a sync key" checkbox) as plain text. Only the
	 * fields that were posted are returned.
	 *
	 * @param mixed $raw Posted values (unslashed).
	 * @return array
	 */
	public static function sanitize_input( $raw ) {
		if ( ! is_array( $raw ) ) {
			return array();
		}
		// Every Hintwise setting is a single value.
		$raw    = array_filter( $raw, 'is_scalar' );
		$fields = array_intersect_key( self::sanitize( $raw ), $raw );
		$extra  = array();
		foreach ( array_diff_key( $raw, self::defaults() ) as $k => $v ) {
			$extra[ sanitize_key( $k ) ] = sanitize_text_field( (string) $v );
		}
		return array_merge( $extra, $fields );
	}

	/**
	 * Capability needed to write guides and change settings.
	 *
	 * @return string
	 */
	public static function manage_cap() {
		/**
		 * Filters the capability required to manage Hintwise guides and settings.
		 *
		 * @param string $cap Default 'manage_options'.
		 */
		return (string) apply_filters( 'hintwise_manage_capability', 'manage_options' );
	}

	/**
	 * Whether the current user may manage guides.
	 *
	 * @return bool
	 */
	public static function can_manage() {
		return current_user_can( self::manage_cap() );
	}

	/**
	 * Contact details that are filled in.
	 *
	 * @return array
	 */
	public static function contact() {
		$s = self::get();
		return array_filter(
			array(
				'name'  => $s['contact_name'],
				'email' => $s['contact_email'],
				'phone' => $s['contact_phone'],
				'url'   => $s['contact_url'],
				'hours' => $s['contact_hours'],
			)
		);
	}
}
