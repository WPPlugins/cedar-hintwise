<?php
/**
 * Export guides to JSON and import them (also used by Pro library sync).
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

/**
 * Import / export.
 */
class Hintwise_Transfer {

	const FORMAT = 'hintwise-guides';

	/**
	 * Export guides.
	 *
	 * @param array $args { status: string[] }.
	 * @return array
	 */
	public static function export( $args = array() ) {
		$status = $args['status'] ?? array( 'publish', 'draft', 'pending', 'private' );
		$posts  = get_posts(
			array(
				'post_type'   => Hintwise_Docs::TYPE,
				'post_status' => $status,
				'numberposts' => -1,
				'orderby'     => array(
					'menu_order' => 'ASC',
					'ID'         => 'ASC',
				),
			)
		);
		$docs   = array();
		foreach ( $posts as $p ) {
			$docs[] = array(
				'uid'      => (string) $p->ID,
				'parent'   => $p->post_parent ? (string) $p->post_parent : '',
				'title'    => $p->post_title,
				'content'  => $p->post_content,
				'status'   => $p->post_status,
				'order'    => (int) $p->menu_order,
				'roles'    => Hintwise_Docs::roles( $p->ID ),
				'screens'  => Hintwise_Docs::screens( $p->ID ),
				'source'   => (string) get_post_meta( $p->ID, Hintwise_Docs::META_SOURCE, true ),
				'required' => (bool) get_post_meta( $p->ID, Hintwise_Docs::META_REQUIRED, true ),
				'modified' => $p->post_modified_gmt,
			);
		}
		return array(
			'format'   => self::FORMAT,
			'version'  => 1,
			'site'     => home_url( '/' ),
			'exported' => gmdate( 'c' ),
			'docs'     => $docs,
		);
	}

	/**
	 * Validate an export payload.
	 *
	 * @param mixed $data Decoded JSON.
	 * @return true|WP_Error
	 */
	public static function validate( $data ) {
		if ( ! is_array( $data ) || ( $data['format'] ?? '' ) !== self::FORMAT || ! isset( $data['docs'] ) || ! is_array( $data['docs'] ) ) {
			return new WP_Error( 'hintwise_import', __( 'This is not a Hintwise guides file.', 'cedar-hintwise' ) );
		}
		return true;
	}

	/**
	 * Import guides.
	 *
	 * @param array $data Export payload.
	 * @param array $args {
	 *     @type string $remote         When set, guides are kept in sync with this source: existing copies
	 *                                  are updated instead of duplicated.
	 *     @type bool   $delete_missing With $remote: remove local copies that are gone from the source.
	 *     @type int    $parent         Put top-level guides under this local guide.
	 * }
	 * @return array|WP_Error [ created, updated, deleted ].
	 */
	public static function import( $data, $args = array() ) {
		$ok = self::validate( $data );
		if ( is_wp_error( $ok ) ) {
			return $ok;
		}
		$remote = isset( $args['remote'] ) ? (string) $args['remote'] : '';
		$result = array(
			'created' => 0,
			'updated' => 0,
			'deleted' => 0,
		);
		$map    = array();
		$seen   = array();
		$local  = $remote ? self::remote_copies( $remote ) : array();
		$status = array( 'publish', 'draft', 'pending', 'private' );

		foreach ( $data['docs'] as $doc ) {
			if ( ! is_array( $doc ) || ! isset( $doc['uid'], $doc['title'] ) ) {
				continue;
			}
			$uid  = sanitize_text_field( (string) $doc['uid'] );
			$post = array(
				'post_type'    => Hintwise_Docs::TYPE,
				'post_title'   => sanitize_text_field( (string) $doc['title'] ),
				'post_content' => wp_kses_post( (string) ( $doc['content'] ?? '' ) ),
				'post_status'  => in_array( $doc['status'] ?? '', $status, true ) ? $doc['status'] : 'draft',
				'menu_order'   => (int) ( $doc['order'] ?? 0 ),
			);
			$key  = $remote ? $remote . '#' . $uid : '';
			if ( $key && isset( $local[ $key ] ) ) {
				$post['ID'] = $local[ $key ];
				wp_update_post( wp_slash( $post ) );
				$id = $local[ $key ];
				++$result['updated'];
			} else {
				$id = wp_insert_post( wp_slash( $post ) );
				if ( ! $id || is_wp_error( $id ) ) {
					continue;
				}
				++$result['created'];
			}
			$map[ $uid ] = (int) $id;
			$seen[ $id ] = true;
			update_post_meta( $id, Hintwise_Docs::META_ROLES, Hintwise_Docs::sanitize_list( $doc['roles'] ?? array() ) );
			update_post_meta( $id, Hintwise_Docs::META_SCREENS, Hintwise_Docs::sanitize_list( $doc['screens'] ?? array() ) );
			if ( ! empty( $doc['required'] ) ) {
				update_post_meta( $id, Hintwise_Docs::META_REQUIRED, 1 );
			} else {
				delete_post_meta( $id, Hintwise_Docs::META_REQUIRED );
			}
			if ( $key ) {
				update_post_meta( $id, Hintwise_Docs::META_REMOTE, $key );
			} elseif ( ! empty( $doc['source'] ) && ! Hintwise_Library::find( (string) $doc['source'] ) ) {
				// Keep the library link so the starter library knows the guide is there.
				update_post_meta( $id, Hintwise_Docs::META_SOURCE, sanitize_text_field( (string) $doc['source'] ) );
			}
		}

		// Second pass: hierarchy.
		$top = (int) ( $args['parent'] ?? 0 );
		foreach ( $data['docs'] as $doc ) {
			if ( ! is_array( $doc ) || ! isset( $doc['uid'] ) ) {
				continue;
			}
			$uid = sanitize_text_field( (string) $doc['uid'] );
			if ( ! isset( $map[ $uid ] ) ) {
				continue;
			}
			$parent = (string) ( $doc['parent'] ?? '' );
			$want   = '' !== $parent && isset( $map[ $parent ] ) ? $map[ $parent ] : $top;
			if ( (int) get_post_field( 'post_parent', $map[ $uid ] ) !== $want ) {
				wp_update_post(
					array(
						'ID'          => $map[ $uid ],
						'post_parent' => $want,
					)
				);
			}
		}

		if ( $remote && ! empty( $args['delete_missing'] ) ) {
			foreach ( $local as $id ) {
				if ( empty( $seen[ $id ] ) ) {
					wp_delete_post( $id, true );
					++$result['deleted'];
				}
			}
		}
		return $result;
	}

	/**
	 * Local copies of guides from a sync source: remote key => post ID.
	 *
	 * @param string $remote Source key.
	 * @return array
	 */
	public static function remote_copies( $remote ) {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT pm.post_id AS id, pm.meta_value AS rkey FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = %s AND pm.meta_value LIKE %s AND p.post_type = %s",
				Hintwise_Docs::META_REMOTE,
				$wpdb->esc_like( $remote . '#' ) . '%',
				Hintwise_Docs::TYPE
			)
		);
		$out = array();
		foreach ( $rows as $r ) {
			$out[ $r->rkey ] = (int) $r->id;
		}
		return $out;
	}
}
