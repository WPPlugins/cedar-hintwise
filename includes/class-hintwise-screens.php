<?php
/**
 * Admin screens that guides can be pinned to.
 *
 * Keys: "list:{post_type}" (a post list), "edit:{post_type}" (the editor for that type)
 * and "id:{screen_id}" (any other wp-admin screen).
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

/**
 * Screen keys.
 */
class Hintwise_Screens {

	/**
	 * Keys that describe a WP_Screen.
	 *
	 * @param WP_Screen|null $screen Screen (current screen by default).
	 * @return string[]
	 */
	public static function keys( $screen = null ) {
		$screen = $screen ? $screen : ( function_exists( 'get_current_screen' ) ? get_current_screen() : null );
		if ( ! $screen ) {
			return array();
		}
		$keys = array( 'id:' . $screen->id );
		if ( 'edit' === $screen->base && $screen->post_type ) {
			$keys[] = 'list:' . $screen->post_type;
		} elseif ( 'post' === $screen->base && $screen->post_type ) {
			$keys[] = 'edit:' . $screen->post_type;
		}
		// WooCommerce orders with HPOS live on one admin page for list and editor.
		if ( 'woocommerce_page_wc-orders' === $screen->id ) {
			$action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$keys[] = in_array( $action, array( 'edit', 'new' ), true ) ? 'edit:shop_order' : 'list:shop_order';
		}
		/**
		 * Filters the screen keys of a wp-admin screen.
		 *
		 * @param string[]  $keys   Keys.
		 * @param WP_Screen $screen Screen.
		 */
		return array_values( array_unique( (array) apply_filters( 'hintwise_screen_keys', $keys, $screen ) ) );
	}

	/**
	 * Screens offered in the "Show on these screens" picker, grouped.
	 *
	 * @return array Group label => [ key => label ].
	 */
	public static function choices() {
		$general = array(
			'id:dashboard'        => __( 'Dashboard', 'cedar-hintwise' ),
			'id:upload'           => __( 'Media Library', 'cedar-hintwise' ),
			'id:media'            => __( 'Media → Add New', 'cedar-hintwise' ),
			'id:edit-comments'    => __( 'Comments', 'cedar-hintwise' ),
			'id:users'            => __( 'Users', 'cedar-hintwise' ),
			'id:user-new'         => __( 'Users → Add New', 'cedar-hintwise' ),
			'id:profile'          => __( 'Your profile', 'cedar-hintwise' ),
			'id:plugins'          => __( 'Plugins', 'cedar-hintwise' ),
			'id:update-core'      => __( 'Updates', 'cedar-hintwise' ),
			'id:themes'           => __( 'Appearance → Themes', 'cedar-hintwise' ),
			'id:options-general'  => __( 'Settings → General', 'cedar-hintwise' ),
			'id:options-reading'  => __( 'Settings → Reading', 'cedar-hintwise' ),
			'id:tools'            => __( 'Tools', 'cedar-hintwise' ),
		);
		if ( wp_is_block_theme() ) {
			$general['id:site-editor'] = __( 'Appearance → Editor (Site Editor)', 'cedar-hintwise' );
		} else {
			$general['id:nav-menus'] = __( 'Appearance → Menus', 'cedar-hintwise' );
			$general['id:widgets']   = __( 'Appearance → Widgets', 'cedar-hintwise' );
		}

		$content = array();
		foreach ( get_post_types( array( 'show_ui' => true ), 'objects' ) as $pt ) {
			if ( in_array( $pt->name, array( Hintwise_Docs::TYPE, 'wp_block', 'wp_navigation', 'wp_template', 'wp_template_part', 'attachment' ), true ) ) {
				continue;
			}
			/* translators: %s: post type name, e.g. "Pages" */
			$content[ 'list:' . $pt->name ] = sprintf( __( '%s — list', 'cedar-hintwise' ), $pt->labels->name );
			/* translators: %s: post type singular name, e.g. "Page" */
			$content[ 'edit:' . $pt->name ] = sprintf( __( '%s — editor', 'cedar-hintwise' ), $pt->labels->singular_name );
		}

		$groups = array(
			__( 'Content', 'cedar-hintwise' ) => $content,
			__( 'WordPress', 'cedar-hintwise' ) => $general,
		);
		if ( class_exists( 'WooCommerce' ) ) {
			$groups[ __( 'WooCommerce', 'cedar-hintwise' ) ] = array(
				'id:woocommerce_page_wc-settings' => __( 'WooCommerce → Settings', 'cedar-hintwise' ),
				'id:woocommerce_page_wc-reports'  => __( 'WooCommerce → Reports', 'cedar-hintwise' ),
				'id:woocommerce_page_wc-admin'    => __( 'WooCommerce → Home / Analytics', 'cedar-hintwise' ),
			);
			// Orders (HPOS keeps them off the post type screens).
			$groups[ __( 'WooCommerce', 'cedar-hintwise' ) ] += array(
				'list:shop_order' => __( 'Orders — list', 'cedar-hintwise' ),
				'edit:shop_order' => __( 'Order — editor', 'cedar-hintwise' ),
			);
			unset( $groups[ __( 'Content', 'cedar-hintwise' ) ]['list:shop_order'], $groups[ __( 'Content', 'cedar-hintwise' ) ]['edit:shop_order'] );
		}
		/**
		 * Filters the screens offered in the guide screen picker.
		 *
		 * @param array $groups Group label => [ key => label ].
		 */
		return (array) apply_filters( 'hintwise_screen_choices', $groups );
	}

	/**
	 * Human label for a key.
	 *
	 * @param string $key Key.
	 * @return string
	 */
	public static function label( $key ) {
		foreach ( self::choices() as $items ) {
			if ( isset( $items[ $key ] ) ) {
				return $items[ $key ];
			}
		}
		return 0 === strpos( $key, 'id:' ) ? substr( $key, 3 ) : $key;
	}
}
