<?php
/**
 * Starter library: ready-made guides that adapt to the site (theme type, active plugins).
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

/**
 * Starter library.
 */
class Hintwise_Library {

	/**
	 * Sections guides are filed under: id => [ title, intro, order ].
	 *
	 * @return array
	 */
	public static function sections() {
		return (array) apply_filters(
			'hintwise_library_sections',
			array(
				'start'   => array( __( 'Getting started', 'cedar-hintwise' ), __( 'The basics of logging in and finding your way around.', 'cedar-hintwise' ), 10 ),
				'content' => array( __( 'Pages & posts', 'cedar-hintwise' ), __( 'Editing the pages of the site and publishing news.', 'cedar-hintwise' ), 20 ),
				'media'   => array( __( 'Images & files', 'cedar-hintwise' ), __( 'Uploading and managing images, PDFs and other files.', 'cedar-hintwise' ), 30 ),
				'site'    => array( __( 'Menus & layout', 'cedar-hintwise' ), __( 'Navigation menus and site-wide parts of the design.', 'cedar-hintwise' ), 40 ),
				'shop'    => array( __( 'Your shop', 'cedar-hintwise' ), __( 'Orders, products, refunds and coupons.', 'cedar-hintwise' ), 50 ),
				'seo'     => array( __( 'Search engines', 'cedar-hintwise' ), __( 'How pages show up in Google and when shared.', 'cedar-hintwise' ), 60 ),
				'forms'   => array( __( 'Forms & enquiries', 'cedar-hintwise' ), __( 'Where form messages go and how to find them.', 'cedar-hintwise' ), 70 ),
				'builder' => array( __( 'Page builder', 'cedar-hintwise' ), __( 'Editing pages built with the page builder.', 'cedar-hintwise' ), 80 ),
				'users'   => array( __( 'Users & your account', 'cedar-hintwise' ), __( 'Your login, your team and their permissions.', 'cedar-hintwise' ), 90 ),
				'care'    => array( __( 'Looking after the site', 'cedar-hintwise' ), __( 'Updates, backups, security and who to call.', 'cedar-hintwise' ), 100 ),
			)
		);
	}

	/**
	 * All packs: id => [ title, description, pro, available, note, guides ].
	 *
	 * @return array
	 */
	public static function packs() {
		$packs = array(
			'core'        => array(
				'title'       => __( 'WordPress essentials', 'cedar-hintwise' ),
				'description' => __( 'Editing pages, writing posts, images, menus, revisions, users, your password and what not to touch. Adapts to block or classic themes.', 'cedar-hintwise' ),
				'pro'         => false,
				'available'   => true,
				'note'        => '',
				'file'        => HINTWISE_DIR . 'includes/library/core.php',
			),
			'woocommerce' => array(
				'title'       => __( 'WooCommerce store', 'cedar-hintwise' ),
				'description' => __( 'Processing orders, adding products, managing stock, refunds and coupons.', 'cedar-hintwise' ),
				'pro'         => false,
				'available'   => class_exists( 'WooCommerce' ),
				'note'        => __( 'Needs WooCommerce.', 'cedar-hintwise' ),
				'file'        => HINTWISE_DIR . 'includes/library/woocommerce.php',
			),
			'seo'         => array(
				'title'       => __( 'Search engines (SEO)', 'cedar-hintwise' ),
				'description' => __( 'Setting search titles and descriptions and social sharing images, written for the SEO plugin on this site (Yoast SEO, Rank Math, All in One SEO or SEOPress).', 'cedar-hintwise' ),
				'pro'         => true,
				'available'   => '' !== self::seo_plugin(),
				'note'        => __( 'Needs Yoast SEO, Rank Math, All in One SEO or SEOPress.', 'cedar-hintwise' ),
				'file'        => HINTWISE_DIR . 'pro/library/seo.php',
				'titles'      => array( __( 'Set how a page appears in Google', 'cedar-hintwise' ), __( 'Choose the image shown when a page is shared', 'cedar-hintwise' ), __( 'Keep a page out of search results', 'cedar-hintwise' ) ),
			),
			'forms'       => array(
				'title'       => __( 'Forms & enquiries', 'cedar-hintwise' ),
				'description' => __( 'Where form messages go, how to find past entries and how to change who is notified, for the form plugin on this site.', 'cedar-hintwise' ),
				'pro'         => true,
				'available'   => '' !== self::forms_plugin(),
				'note'        => __( 'Needs Contact Form 7, WPForms, Gravity Forms, Fluent Forms, Formidable Forms or Ninja Forms.', 'cedar-hintwise' ),
				'file'        => HINTWISE_DIR . 'pro/library/forms.php',
				'titles'      => array( __( 'Where form messages go', 'cedar-hintwise' ), __( 'Change who receives form emails', 'cedar-hintwise' ), __( 'Edit a form', 'cedar-hintwise' ) ),
			),
			'builder'     => array(
				'title'       => __( 'Elementor page builder', 'cedar-hintwise' ),
				'description' => __( 'Editing Elementor pages safely: text and images, the Navigator, history and revisions, and global parts you should leave alone.', 'cedar-hintwise' ),
				'pro'         => true,
				'available'   => defined( 'ELEMENTOR_VERSION' ),
				'note'        => __( 'Needs Elementor.', 'cedar-hintwise' ),
				'file'        => HINTWISE_DIR . 'pro/library/builder.php',
				'titles'      => array( __( 'Edit a page with Elementor', 'cedar-hintwise' ), __( 'Undo changes in Elementor', 'cedar-hintwise' ), __( 'Parts of the design that are shared', 'cedar-hintwise' ) ),
			),
			'care'        => array(
				'title'       => __( 'Site care handover', 'cedar-hintwise' ),
				'description' => __( 'For handing a finished site to its owner: who looks after updates and backups, domain and hosting renewals, what to do if the site is down, and staying secure.', 'cedar-hintwise' ),
				'pro'         => true,
				'available'   => true,
				'note'        => '',
				'file'        => HINTWISE_DIR . 'pro/library/care.php',
				'titles'      => array( __( 'Who looks after what', 'cedar-hintwise' ), __( 'Your domain, hosting and email', 'cedar-hintwise' ), __( 'If the site is down or looks wrong', 'cedar-hintwise' ), __( 'Staying secure', 'cedar-hintwise' ) ),
			),
		);
		/**
		 * Filters the starter library packs.
		 *
		 * @param array $packs Packs.
		 */
		return (array) apply_filters( 'hintwise_library_packs', $packs );
	}

	/**
	 * Active SEO plugin: yoast, rankmath, aioseo, seopress or ''.
	 *
	 * @return string
	 */
	public static function seo_plugin() {
		if ( defined( 'WPSEO_VERSION' ) ) {
			return 'yoast';
		}
		if ( class_exists( 'RankMath' ) ) {
			return 'rankmath';
		}
		if ( defined( 'AIOSEO_VERSION' ) ) {
			return 'aioseo';
		}
		if ( defined( 'SEOPRESS_VERSION' ) ) {
			return 'seopress';
		}
		return '';
	}

	/**
	 * Active form plugin: cf7, wpforms, gravity, fluent, formidable, ninja or ''.
	 *
	 * @return string
	 */
	public static function forms_plugin() {
		if ( class_exists( 'GFForms' ) ) {
			return 'gravity';
		}
		if ( defined( 'WPFORMS_VERSION' ) ) {
			return 'wpforms';
		}
		if ( defined( 'FLUENTFORM_VERSION' ) ) {
			return 'fluent';
		}
		if ( class_exists( 'FrmAppHelper' ) ) {
			return 'formidable';
		}
		if ( class_exists( 'Ninja_Forms' ) ) {
			return 'ninja';
		}
		if ( defined( 'WPCF7_VERSION' ) ) {
			return 'cf7';
		}
		return '';
	}

	/**
	 * Guides of a pack.
	 *
	 * @param string $pack Pack ID.
	 * @return array[] Each: id, section, title, screens, body.
	 */
	public static function guides( $pack ) {
		$packs = self::packs();
		if ( empty( $packs[ $pack ]['file'] ) || ! file_exists( $packs[ $pack ]['file'] ) ) {
			return array();
		}
		$guides = include $packs[ $pack ]['file'];
		return is_array( $guides ) ? array_values( array_filter( $guides ) ) : array();
	}

	/**
	 * Whether a pack may be installed right now.
	 *
	 * @param string $pack Pack ID.
	 * @return bool
	 */
	public static function can_install( $pack ) {
		$packs = self::packs();
		if ( empty( $packs[ $pack ] ) || ! $packs[ $pack ]['available'] ) {
			return false;
		}
		return ! $packs[ $pack ]['pro'] || hintwise_is_pro();
	}

	/**
	 * Find the guide created from a library source ID.
	 *
	 * @param string $source Source ID, e.g. "core/edit-page".
	 * @return int Post ID or 0.
	 */
	public static function find( $source ) {
		$ids = get_posts(
			array(
				'post_type'   => Hintwise_Docs::TYPE,
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_key'    => Hintwise_Docs::META_SOURCE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'  => $source, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		return $ids ? (int) $ids[0] : 0;
	}

	/**
	 * Library guides already on the site: source ID => post ID.
	 *
	 * @return array
	 */
	public static function installed() {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT pm.meta_value AS source, p.ID AS id FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = %s AND p.post_type = %s AND p.post_status <> 'trash'",
				Hintwise_Docs::META_SOURCE,
				Hintwise_Docs::TYPE
			)
		);
		$out = array();
		foreach ( $rows as $r ) {
			$out[ $r->source ] = (int) $r->id;
		}
		return $out;
	}

	/**
	 * Make sure a section guide exists.
	 *
	 * @param string $section Section ID.
	 * @return int Post ID.
	 */
	public static function section( $section ) {
		$source = 'section/' . $section;
		$id     = self::find( $source );
		if ( $id ) {
			if ( 'trash' === get_post_status( $id ) ) {
				wp_untrash_post( $id );
				wp_update_post(
					array(
						'ID'          => $id,
						'post_status' => 'publish',
					)
				);
			}
			return $id;
		}
		$sections = self::sections();
		$info     = $sections[ $section ] ?? array( ucfirst( $section ), '', 200 );
		$id       = wp_insert_post(
			array(
				'post_type'    => Hintwise_Docs::TYPE,
				'post_status'  => 'publish',
				'post_title'   => $info[0],
				'post_content' => Hintwise_Blocks::p( $info[1] ),
				'menu_order'   => (int) $info[2],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, Hintwise_Docs::META_SOURCE, $source );
			return (int) $id;
		}
		return 0;
	}

	/**
	 * Install the guides of a pack.
	 *
	 * @param string   $pack  Pack ID.
	 * @param string[] $only  Only these guide IDs (all by default).
	 * @param bool     $force Overwrite guides that already exist with the library version.
	 * @return array|WP_Error [ created, updated, skipped ].
	 */
	public static function install( $pack, $only = array(), $force = false ) {
		if ( ! self::can_install( $pack ) ) {
			return new WP_Error( 'hintwise_pack', __( 'This pack is not available on this site.', 'cedar-hintwise' ) );
		}
		$result = array(
			'created' => 0,
			'updated' => 0,
			'skipped' => 0,
		);
		$order  = 0;
		foreach ( self::guides( $pack ) as $g ) {
			$order += 10;
			if ( $only && ! in_array( $g['id'], $only, true ) ) {
				continue;
			}
			$existing = self::find( $g['id'] );
			if ( $existing && ! $force && 'trash' !== get_post_status( $existing ) ) {
				++$result['skipped'];
				continue;
			}
			$post = array(
				'post_type'    => Hintwise_Docs::TYPE,
				'post_status'  => 'publish',
				'post_title'   => $g['title'],
				'post_content' => $g['body'],
				'post_parent'  => self::section( $g['section'] ),
				'menu_order'   => $order,
			);
			if ( $existing ) {
				if ( 'trash' === get_post_status( $existing ) ) {
					wp_untrash_post( $existing );
				}
				$post['ID'] = $existing;
				wp_update_post( wp_slash( $post ) );
				$id = $existing;
				++$result['updated'];
			} else {
				$id = wp_insert_post( wp_slash( $post ) );
				if ( ! $id || is_wp_error( $id ) ) {
					continue;
				}
				++$result['created'];
			}
			update_post_meta( $id, Hintwise_Docs::META_SOURCE, $g['id'] );
			update_post_meta( $id, Hintwise_Docs::META_SCREENS, Hintwise_Docs::sanitize_list( $g['screens'] ?? array() ) );
			if ( ! empty( $g['roles'] ) ) {
				update_post_meta( $id, Hintwise_Docs::META_ROLES, Hintwise_Docs::sanitize_list( $g['roles'] ) );
			}
		}
		/**
		 * Fires after a library pack was installed.
		 *
		 * @param string $pack   Pack ID.
		 * @param array  $result Counts.
		 */
		do_action( 'hintwise_library_installed', $pack, $result );
		return $result;
	}
}

/**
 * Tiny block-markup builder for library guides.
 */
class Hintwise_Blocks {

	/**
	 * Paragraph.
	 *
	 * @param string $html Inline HTML.
	 * @return string
	 */
	public static function p( $html ) {
		return "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
	}

	/**
	 * Heading (h3 by default).
	 *
	 * @param string $text  Text.
	 * @param int    $level Level.
	 * @return string
	 */
	public static function h( $text, $level = 3 ) {
		$attr = 2 === $level ? '' : ' {"level":' . (int) $level . '}';
		return '<!-- wp:heading' . $attr . " -->\n<h" . $level . ' class="wp-block-heading">' . $text . '</h' . $level . ">\n<!-- /wp:heading -->\n\n";
	}

	/**
	 * Numbered steps.
	 *
	 * @param string[] $items Inline HTML items.
	 * @return string
	 */
	public static function steps( $items ) {
		return self::list_block( $items, true );
	}

	/**
	 * Bullet list.
	 *
	 * @param string[] $items Inline HTML items.
	 * @return string
	 */
	public static function bullets( $items ) {
		return self::list_block( $items, false );
	}

	/**
	 * Highlighted tip.
	 *
	 * @param string $html Inline HTML.
	 * @return string
	 */
	public static function tip( $html ) {
		return "<!-- wp:paragraph {\"className\":\"hintwise-tip\"} -->\n<p class=\"hintwise-tip\">" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
	}

	/**
	 * Warning.
	 *
	 * @param string $html Inline HTML.
	 * @return string
	 */
	public static function warn( $html ) {
		return "<!-- wp:paragraph {\"className\":\"hintwise-warn\"} -->\n<p class=\"hintwise-warn\">" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
	}

	/**
	 * Link to a wp-admin screen (expanded when the guide is shown).
	 *
	 * @param string $path  Admin path, e.g. "post-new.php".
	 * @param string $label Link text.
	 * @return string
	 */
	public static function admin( $path, $label ) {
		return '<a href="{{admin:' . $path . '}}">' . $label . '</a>';
	}

	/**
	 * List block.
	 *
	 * @param string[] $items   Items.
	 * @param bool     $ordered Ordered.
	 * @return string
	 */
	private static function list_block( $items, $ordered ) {
		$tag   = $ordered ? 'ol' : 'ul';
		$attr  = $ordered ? ' {"ordered":true}' : '';
		$inner = '';
		foreach ( $items as $item ) {
			$inner .= "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->\n";
		}
		return '<!-- wp:list' . $attr . " -->\n<" . $tag . ' class="wp-block-list">' . "\n" . $inner . '</' . $tag . ">\n<!-- /wp:list -->\n\n";
	}
}
